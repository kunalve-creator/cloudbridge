#!/usr/bin/env node
// Hosted mail MCP server, for claude.ai, the Claude phone apps and the Gemini
// app. Serves the same mail tools as server.js over Streamable HTTP at /mcp,
// behind an OAuth 2.1 sign-in that only the owner can pass.
//
// Required environment:
//   PUBLIC_URL      https address the server is reached at, e.g. https://mail.example.com
//   OWNER_PASSWORD  your sign-in password for approving apps (16+ characters)
//   ICLOUD_EMAIL + ICLOUD_APP_PASSWORD and/or GMAIL_EMAIL + GMAIL_APP_PASSWORD
// Optional:
//   PORT (3000), DATA_DIR (./data), MAIL_MCP_READ_ONLY=1,
//   ALLOWED_REDIRECT_HOSTS (claude.ai,claude.com): apps allowed to sign in,
//   ALLOW_LOOPBACK_REDIRECTS (true): let desktop tools such as Claude Code sign in,
//   TRUST_PROXY (1): how many reverse proxies sit in front of the server.

import express from "express";
import { rateLimit } from "express-rate-limit";
import crypto from "node:crypto";
import fs from "node:fs";
import path from "node:path";
import { mcpAuthRouter, getOAuthProtectedResourceMetadataUrl } from "@modelcontextprotocol/sdk/server/auth/router.js";
import { requireBearerAuth } from "@modelcontextprotocol/sdk/server/auth/middleware/bearerAuth.js";
import { InvalidClientMetadataError, InvalidGrantError, InvalidRequestError, InvalidTargetError, InvalidTokenError } from "@modelcontextprotocol/sdk/server/auth/errors.js";
import { StreamableHTTPServerTransport } from "@modelcontextprotocol/sdk/server/streamableHttp.js";
import { createMailServer, initWhatsApp, ACCOUNTS, READ_ONLY, WHATSAPP_ENABLED } from "./tools.js";

// ------------------------------------------------------------------ config

function fatal(msg) {
  console.error(`mail-mcp: ${msg}`);
  process.exit(1);
}

const env = process.env;
// Some hosts pass a socket path rather than a port number.
const PORT = /^\d+$/.test(env.PORT || "") ? Number(env.PORT) : env.PORT || 3000;
if (!env.PUBLIC_URL) fatal("set PUBLIC_URL to the https address this server is reached at.");
const BASE = new URL(env.PUBLIC_URL.replace(/\/+$/, "") + "/");
const isLocalBase = ["localhost", "127.0.0.1"].includes(BASE.hostname);
if (BASE.protocol !== "https:" && !isLocalBase) fatal("PUBLIC_URL must start with https://");
const MCP_URL = new URL("mcp", BASE);

const OWNER_PASSWORD = env.OWNER_PASSWORD || "";
if (OWNER_PASSWORD.length < 16) fatal("set OWNER_PASSWORD to a password of at least 16 characters.");
if (!Object.keys(ACCOUNTS).length && !WHATSAPP_ENABLED) fatal("nothing to serve: configure a mail account (ICLOUD_EMAIL + ICLOUD_APP_PASSWORD, or GMAIL_EMAIL + GMAIL_APP_PASSWORD) and/or set WHATSAPP_ENABLED=1.");

const ALLOWED_REDIRECT_HOSTS = (env.ALLOWED_REDIRECT_HOSTS || "claude.ai,claude.com")
  .split(",")
  .map((h) => h.trim().toLowerCase())
  .filter(Boolean);
const ALLOW_LOOPBACK = env.ALLOW_LOOPBACK_REDIRECTS !== "false";

const ACCESS_TOKEN_SECONDS = 60 * 60; // 1 hour
const REFRESH_TOKEN_SECONDS = 30 * 24 * 60 * 60; // 30 days
const CODE_SECONDS = 5 * 60;
const PENDING_SECONDS = 10 * 60;
const MAX_CLIENTS = 200;

// ------------------------------------------------------------------- state
// Clients and hashed tokens are kept in DATA_DIR/state.json, so a restart
// doesn't sign every app out. Raw tokens are never written to disk.

const DATA_DIR = path.resolve(env.DATA_DIR || "data");
const STATE_FILE = path.join(DATA_DIR, "state.json");
fs.mkdirSync(DATA_DIR, { recursive: true, mode: 0o700 });
const whatsapp = await initWhatsApp(path.join(DATA_DIR, "whatsapp"));

let state = { passwordSalt: null, passwordHash: null, clients: {}, tokens: {} };
try {
  state = { ...state, ...JSON.parse(fs.readFileSync(STATE_FILE, "utf8")) };
} catch (err) {
  if (err.code !== "ENOENT") fatal(`can't read ${STATE_FILE}: ${err.message}`);
}

function save() {
  const tmp = `${STATE_FILE}.${process.pid}.tmp`;
  fs.writeFileSync(tmp, JSON.stringify(state), { mode: 0o600 });
  fs.renameSync(tmp, STATE_FILE);
}

const sha256 = (s) => crypto.createHash("sha256").update(s).digest("hex");
const randomToken = () => crypto.randomBytes(32).toString("base64url");
const now = () => Math.floor(Date.now() / 1000);
const scryptHex = (pw, salt) => crypto.scryptSync(pw, salt, 32).toString("hex");

// Changing OWNER_PASSWORD signs every connected app out.
if (!state.passwordSalt) state.passwordSalt = crypto.randomBytes(16).toString("hex");
const ownerHash = scryptHex(OWNER_PASSWORD, state.passwordSalt);
if (state.passwordHash !== ownerHash) {
  if (state.passwordHash) console.error("mail-mcp: OWNER_PASSWORD changed, so every connected app has been signed out.");
  state.passwordHash = ownerHash;
  state.clients = {};
  state.tokens = {};
}
for (const [hash, t] of Object.entries(state.tokens)) if (t.expiresAt < now()) delete state.tokens[hash];
save();

function passwordMatches(input) {
  const a = Buffer.from(scryptHex(String(input || ""), state.passwordSalt), "hex");
  const b = Buffer.from(state.passwordHash, "hex");
  return a.length === b.length && crypto.timingSafeEqual(a, b);
}

// --------------------------------------------------------------- redirects

function redirectProblem(uri) {
  let u;
  try {
    u = new URL(uri);
  } catch {
    return `"${uri}" is not a valid URL`;
  }
  const host = u.hostname.toLowerCase();
  if (["localhost", "127.0.0.1", "[::1]"].includes(host) && u.protocol === "http:") {
    return ALLOW_LOOPBACK ? null : "sign-in from desktop tools (loopback redirects) is turned off";
  }
  if (u.protocol !== "https:") return `redirect ${uri} must use https`;
  if (!ALLOWED_REDIRECT_HOSTS.includes(host)) return `apps at ${host} may not sign in; add ${host} to ALLOWED_REDIRECT_HOSTS to allow it`;
  return null;
}

function sameResource(resource) {
  if (!resource) return true;
  const strip = (u) => String(u).replace(/\/+$/, "");
  return [strip(MCP_URL), strip(BASE)].includes(strip(resource));
}

// ----------------------------------------------------------- OAuth provider

const pending = new Map(); // id -> { clientId, params, expiresAt }
const codes = new Map(); // code -> { clientId, params, expiresAt }

function purge(map) {
  for (const [k, v] of map) if (v.expiresAt < now()) map.delete(k);
}

function issueTokens(clientId, scopes, resource) {
  const grant = crypto.randomUUID();
  const access = randomToken();
  const refresh = randomToken();
  state.tokens[sha256(access)] = { type: "access", grant, clientId, scopes, resource, expiresAt: now() + ACCESS_TOKEN_SECONDS };
  state.tokens[sha256(refresh)] = { type: "refresh", grant, clientId, scopes, resource, expiresAt: now() + REFRESH_TOKEN_SECONDS };
  save();
  return { access_token: access, token_type: "bearer", expires_in: ACCESS_TOKEN_SECONDS, refresh_token: refresh, scope: scopes.join(" ") };
}

function revokeGrant(grant) {
  for (const [hash, t] of Object.entries(state.tokens)) if (t.grant === grant) delete state.tokens[hash];
  save();
}

const provider = {
  clientsStore: {
    getClient: (id) => state.clients[id],
    registerClient(client) {
      for (const uri of client.redirect_uris || []) {
        const problem = redirectProblem(uri);
        if (problem) {
          console.error(`mail-mcp: refused app registration: ${problem}`);
          throw new InvalidClientMetadataError(problem);
        }
      }
      if (Object.keys(state.clients).length >= MAX_CLIENTS) {
        // Drop the oldest client that has no live tokens, to make room.
        const inUse = new Set(Object.values(state.tokens).map((t) => t.clientId));
        const oldest = Object.values(state.clients)
          .filter((c) => !inUse.has(c.client_id))
          .sort((a, b) => a.client_id_issued_at - b.client_id_issued_at)[0];
        if (!oldest) throw new InvalidClientMetadataError("too many registered apps");
        delete state.clients[oldest.client_id];
      }
      state.clients[client.client_id] = client;
      save();
      return client;
    },
  },

  // Shows the owner's sign-in page instead of approving straight away.
  async authorize(client, params, res) {
    if (!sameResource(params.resource)) throw new InvalidTargetError("this server only issues tokens for its own /mcp endpoint");
    const problem = redirectProblem(params.redirectUri);
    if (problem) throw new InvalidRequestError(problem);
    purge(pending);
    if (pending.size > 500) throw new InvalidRequestError("too many sign-ins in progress; try again in a few minutes");
    const id = randomToken();
    pending.set(id, { clientId: client.client_id, params, expiresAt: now() + PENDING_SECONDS });
    sendLoginPage(res, { id, client, redirectUri: params.redirectUri });
  },

  async challengeForAuthorizationCode(client, code) {
    const c = codes.get(code);
    if (!c || c.clientId !== client.client_id || c.expiresAt < now()) throw new InvalidGrantError("invalid or expired authorization code");
    return c.params.codeChallenge;
  },

  async exchangeAuthorizationCode(client, code, _verifier, redirectUri, resource) {
    const c = codes.get(code);
    codes.delete(code); // single use
    if (!c || c.clientId !== client.client_id || c.expiresAt < now()) throw new InvalidGrantError("invalid or expired authorization code");
    if (redirectUri && redirectUri !== c.params.redirectUri) throw new InvalidGrantError("redirect_uri does not match");
    if (resource && !sameResource(resource)) throw new InvalidTargetError("wrong resource");
    return issueTokens(client.client_id, c.params.scopes?.length ? c.params.scopes : ["mail"], String(c.params.resource || MCP_URL));
  },

  async exchangeRefreshToken(client, refreshToken, scopes, resource) {
    const t = state.tokens[sha256(refreshToken)];
    if (!t || t.type !== "refresh" || t.clientId !== client.client_id || t.expiresAt < now()) throw new InvalidGrantError("invalid or expired refresh token");
    if (resource && !sameResource(resource)) throw new InvalidTargetError("wrong resource");
    revokeGrant(t.grant); // rotate: the old refresh token stops working
    const granted = scopes?.length ? scopes.filter((s) => t.scopes.includes(s)) : t.scopes;
    return issueTokens(client.client_id, granted, t.resource);
  },

  async verifyAccessToken(token) {
    const t = state.tokens[sha256(token)];
    if (!t || t.type !== "access") throw new InvalidTokenError("invalid or expired access token");
    return { token, clientId: t.clientId, scopes: t.scopes, expiresAt: t.expiresAt, resource: new URL(t.resource) };
  },

  async revokeToken(client, { token }) {
    const t = state.tokens[sha256(token)];
    if (t && t.clientId === client.client_id) revokeGrant(t.grant);
  },
};

// -------------------------------------------------------------- login page

const esc = (s) => String(s ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[c]);

function sendLoginPage(res, { id, client, redirectUri, error, status = 200 }) {
  const host = new URL(redirectUri).host;
  const name = client.client_name || "An app";
  const accounts = [...Object.values(ACCOUNTS).map((a) => esc(a.from || a.user)), ...(whatsapp ? ["your WhatsApp"] : [])].join(", ");
  res
    .status(status)
    .set({
      "Content-Type": "text/html; charset=utf-8",
      "Cache-Control": "no-store",
      "Content-Security-Policy": "default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; frame-ancestors 'none'",
      "X-Frame-Options": "DENY",
      "Referrer-Policy": "no-referrer",
    })
    .send(`<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Allow mail access?</title>
<style>
body{font:16px/1.5 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;max-width:420px;margin:48px auto;padding:0 20px;color:#1d1d1f}
h1{font-size:22px}.box{background:#f5f5f7;border-radius:12px;padding:12px 16px;margin:16px 0}
input{width:100%;box-sizing:border-box;font-size:16px;padding:10px;border:1px solid #c7c7cc;border-radius:8px}
button{margin-top:12px;width:100%;font-size:16px;padding:10px;border:0;border-radius:8px;background:#0071e3;color:#fff}
.err{color:#d70015}.small{color:#6e6e73;font-size:14px}
@media (prefers-color-scheme:dark){body{background:#000;color:#f5f5f7}.box{background:#1c1c1e}}
</style></head><body>
<h1>Allow access to your messages?</h1>
<div class="box"><strong>${esc(name)}</strong> at <strong>${esc(host)}</strong> wants to
${READ_ONLY ? "read" : "read, send and organize"} messages in: ${accounts}.</div>
<p class="small">Only continue if you just tried to connect this mail connector yourself, from ${esc(host)}.</p>
${error ? `<p class="err">${esc(error)}</p>` : ""}
<form method="post" action="${esc(new URL("login", BASE).pathname)}">
<input type="hidden" name="request" value="${esc(id)}">
<label>Owner password<br><input type="password" name="password" autocomplete="current-password" autofocus required></label>
<button type="submit">Allow</button>
</form></body></html>`);
}

// Owner password brute-force protection: per address, and across all
// addresses, so a spread-out attack is slowed down too.
const loginLimiter = rateLimit({ windowMs: 15 * 60 * 1000, limit: 10, standardHeaders: "draft-7", legacyHeaders: false });
let failures = [];
const GLOBAL_FAILURE_LIMIT = 30; // per hour

function login(req, res) {
  purge(pending);
  const id = String(req.body?.request || "");
  const p = pending.get(id);
  if (!p) return res.status(400).type("text").send("This sign-in request has expired. Go back to the app and connect again.");
  const client = state.clients[p.clientId];
  if (!client) return res.status(400).type("text").send("This app is no longer registered. Go back to the app and connect again.");

  failures = failures.filter((t) => t > Date.now() - 60 * 60 * 1000);
  if (failures.length >= GLOBAL_FAILURE_LIMIT) {
    return sendLoginPage(res, { id, client, redirectUri: p.params.redirectUri, status: 429, error: "Too many wrong passwords. Sign-in is paused for up to an hour." });
  }
  if (!passwordMatches(req.body?.password)) {
    failures.push(Date.now());
    return sendLoginPage(res, { id, client, redirectUri: p.params.redirectUri, status: 401, error: "Wrong password." });
  }

  pending.delete(id);
  purge(codes);
  const code = randomToken();
  codes.set(code, { clientId: p.clientId, params: p.params, expiresAt: now() + CODE_SECONDS });
  const target = new URL(p.params.redirectUri);
  target.searchParams.set("code", code);
  if (p.params.state !== undefined) target.searchParams.set("state", p.params.state);
  res.redirect(302, target.href);
}

// --------------------------------------------------------------------- app

const app = express();
app.disable("x-powered-by");
app.set("trust proxy", Number(env.TRUST_PROXY ?? 1));

app.get("/", (_req, res) => res.type("text").send("mail-mcp is running. Add " + MCP_URL.href + " as a custom connector."));

app.use(
  mcpAuthRouter({
    provider,
    issuerUrl: BASE,
    resourceServerUrl: MCP_URL,
    scopesSupported: ["mail"],
    resourceName: "Mail",
  }),
);

app.post(new URL("login", BASE).pathname, loginLimiter, express.urlencoded({ extended: false, limit: "4kb" }), login);

const mcpLimiter = rateLimit({ windowMs: 60 * 1000, limit: 120, standardHeaders: "draft-7", legacyHeaders: false });
const bearer = requireBearerAuth({ verifier: provider, resourceMetadataUrl: getOAuthProtectedResourceMetadataUrl(MCP_URL) });

app.post(MCP_URL.pathname, mcpLimiter, bearer, express.json({ limit: "1mb" }), async (req, res) => {
  // Stateless: a fresh server and transport for every request.
  const server = createMailServer();
  const transport = new StreamableHTTPServerTransport({ sessionIdGenerator: undefined, enableJsonResponse: true });
  res.on("close", () => {
    transport.close();
    server.close();
  });
  try {
    await server.connect(transport);
    await transport.handleRequest(req, res, req.body);
  } catch (err) {
    console.error("mail-mcp: request failed:", err);
    if (!res.headersSent) res.status(500).json({ jsonrpc: "2.0", error: { code: -32603, message: "Internal server error" }, id: null });
  }
});

const notAllowed = (_req, res) => res.status(405).set("Allow", "POST").json({ jsonrpc: "2.0", error: { code: -32000, message: "Method not allowed." }, id: null });
app.get(MCP_URL.pathname, notAllowed);
app.delete(MCP_URL.pathname, notAllowed);

app.listen(PORT, () => {
  console.error(`mail-mcp (hosted) listening on port ${PORT}. Connector URL: ${MCP_URL.href}`);
  console.error(`Accounts: ${Object.keys(ACCOUNTS).join(", ") || "none"}${whatsapp ? `, WhatsApp (${whatsapp.state})` : ""}${READ_ONLY ? " (read-only)" : ""}. Apps allowed to sign in: ${ALLOWED_REDIRECT_HOSTS.join(", ")}${ALLOW_LOOPBACK ? ", local desktop tools" : ""}.`);
});
