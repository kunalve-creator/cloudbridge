// Mail tools shared by the local (stdio) and hosted (HTTP) servers: read,
// search, reply to, send, move and delete email in iCloud Mail and Gmail (or
// any IMAP/SMTP mailbox).
//
// Accounts come from environment variables (see README.md):
//   ICLOUD_EMAIL + ICLOUD_APP_PASSWORD
//   GMAIL_EMAIL  + GMAIL_APP_PASSWORD
// Optional: MAIL_MCP_READ_ONLY=1 hides every tool that sends, moves or deletes.

import { McpServer } from "@modelcontextprotocol/sdk/server/mcp.js";
import { z } from "zod";
import { ImapFlow } from "imapflow";
import nodemailer from "nodemailer";
import MailComposer from "nodemailer/lib/mail-composer/index.js";
import { simpleParser } from "mailparser";

// ---------------------------------------------------------------- accounts

const PRESETS = {
  icloud: {
    imap: { host: "imap.mail.me.com", port: 993, secure: true },
    smtp: { host: "smtp.mail.me.com", port: 587, secure: false },
    // iCloud's SMTP server does not file sent mail in "Sent Messages" for us.
    appendSent: true,
  },
  gmail: {
    imap: { host: "imap.gmail.com", port: 993, secure: true },
    smtp: { host: "smtp.gmail.com", port: 465, secure: true },
    // Gmail files messages sent through its SMTP server in Sent automatically.
    appendSent: false,
  },
};

function loadAccounts(env = process.env) {
  const accounts = {};
  for (const [name, preset] of Object.entries(PRESETS)) {
    const user = env[`${name.toUpperCase()}_EMAIL`];
    const pass = env[`${name.toUpperCase()}_APP_PASSWORD`];
    if (!user || !pass) continue;
    // iCloud logs in with the address; an @icloud.com/@me.com address works,
    // and so does the Apple ID's primary iCloud address.
    accounts[name] = { name, user, pass, ...preset };
  }
  // A generic IMAP/SMTP account, for any other provider.
  if (env.IMAP_HOST && env.IMAP_USER && env.IMAP_PASSWORD) {
    accounts.other = {
      name: "other",
      user: env.IMAP_USER,
      pass: env.IMAP_PASSWORD,
      imap: { host: env.IMAP_HOST, port: Number(env.IMAP_PORT || 993), secure: env.IMAP_SECURE !== "false" },
      smtp: {
        host: env.SMTP_HOST || env.IMAP_HOST,
        port: Number(env.SMTP_PORT || 587),
        secure: env.SMTP_SECURE === "true",
      },
      appendSent: env.APPEND_SENT !== "false",
      from: env.MAIL_FROM,
    };
  }
  return accounts;
}

export const ACCOUNTS = loadAccounts();
export const READ_ONLY = ["1", "true", "yes"].includes(String(process.env.MAIL_MCP_READ_ONLY || "").toLowerCase());
export const WHATSAPP_ENABLED = ["1", "true", "yes"].includes(String(process.env.WHATSAPP_ENABLED || "").toLowerCase());

// One WhatsApp connection per process, shared by every MCP session.
let whatsapp = null;
let registerWhatsAppTools = null;
export async function initWhatsApp(defaultDir) {
  if (!WHATSAPP_ENABLED || whatsapp) return whatsapp;
  const mod = await import("./whatsapp.js");
  registerWhatsAppTools = mod.registerWhatsAppTools;
  whatsapp = new mod.WhatsApp(process.env.WHATSAPP_DATA_DIR || defaultDir);
  await whatsapp.start().catch((err) => (whatsapp.lastError = err.message));
  return whatsapp;
}

function getAccount(name) {
  const names = Object.keys(ACCOUNTS);
  if (!names.length) {
    throw new Error("No mail accounts are configured. Set ICLOUD_EMAIL and ICLOUD_APP_PASSWORD (and/or GMAIL_EMAIL and GMAIL_APP_PASSWORD).");
  }
  if (!name) {
    if (names.length === 1) return ACCOUNTS[names[0]];
    throw new Error(`Several accounts are configured (${names.join(", ")}): say which one with "account".`);
  }
  const acc = ACCOUNTS[name];
  if (!acc) throw new Error(`Unknown account "${name}". Configured: ${names.join(", ")}.`);
  return acc;
}

// ------------------------------------------------------------------- IMAP

async function withImap(acc, fn) {
  const client = new ImapFlow({
    ...acc.imap,
    auth: { user: acc.user, pass: acc.pass },
    logger: false,
  });
  await client.connect();
  try {
    return await fn(client);
  } finally {
    await client.logout().catch(() => client.close());
  }
}

// Finds a special folder (\Trash, \Sent, \Drafts, \Junk, \Archive) by its
// IMAP special-use flag, falling back to the usual names.
const FALLBACK_NAMES = {
  "\\Trash": ["Deleted Messages", "Trash", "[Gmail]/Trash", "[Gmail]/Bin"],
  "\\Sent": ["Sent Messages", "Sent", "[Gmail]/Sent Mail"],
  "\\Drafts": ["Drafts", "[Gmail]/Drafts"],
  "\\Junk": ["Junk", "Spam", "[Gmail]/Spam"],
  "\\Archive": ["Archive", "[Gmail]/All Mail"],
};
async function specialFolder(client, use) {
  const list = await client.list();
  const hit = list.find((m) => m.specialUse === use);
  if (hit) return hit.path;
  const byName = list.find((m) => FALLBACK_NAMES[use]?.includes(m.path));
  if (byName) return byName.path;
  throw new Error(`This account has no ${use.slice(1)} folder.`);
}

// Lets the caller say "trash", "sent", "drafts", "junk" or "archive" instead
// of the provider's real folder name.
const ALIASES = { trash: "\\Trash", deleted: "\\Trash", sent: "\\Sent", drafts: "\\Drafts", junk: "\\Junk", spam: "\\Junk", archive: "\\Archive" };
async function resolveFolder(client, folder) {
  if (!folder) return "INBOX";
  const use = ALIASES[folder.toLowerCase()];
  return use ? specialFolder(client, use) : folder;
}

function addrList(list) {
  return (list || []).map((a) => (a.name ? `${a.name} <${a.address}>` : a.address)).join(", ");
}

function summarize(msg) {
  const env = msg.envelope || {};
  return {
    uid: msg.uid,
    date: env.date ? new Date(env.date).toISOString() : null,
    from: addrList(env.from),
    to: addrList(env.to),
    subject: env.subject || "(no subject)",
    seen: msg.flags?.has("\\Seen") ?? false,
    flagged: msg.flags?.has("\\Flagged") ?? false,
    size: msg.size,
  };
}

function parseUids(uids) {
  const list = (Array.isArray(uids) ? uids : [uids]).map(Number);
  if (!list.length || list.some((n) => !Number.isInteger(n) || n <= 0)) {
    throw new Error("uids must be positive whole numbers from search_emails.");
  }
  return list;
}

function textFromHtml(html) {
  return html
    .replace(/<(script|style)[\s\S]*?<\/\1>/gi, "")
    .replace(/<br\s*\/?>/gi, "\n")
    .replace(/<\/(p|div|tr|li|h\d)>/gi, "\n")
    .replace(/<[^>]+>/g, "")
    .replace(/&nbsp;/g, " ")
    .replace(/&amp;/g, "&")
    .replace(/&lt;/g, "<")
    .replace(/&gt;/g, ">")
    .replace(/&quot;/g, '"')
    .replace(/&#39;/g, "'")
    .replace(/\n{3,}/g, "\n\n")
    .trim();
}

async function fetchParsed(client, uid) {
  const msg = await client.fetchOne(String(uid), { source: true, flags: true, uid: true }, { uid: true });
  if (!msg) throw new Error(`No message with uid ${uid} in this folder.`);
  return { parsed: await simpleParser(msg.source), flags: msg.flags, raw: msg.source };
}

// ------------------------------------------------------------------- SMTP

async function sendMail(acc, mail) {
  const transport = nodemailer.createTransport({
    ...acc.smtp,
    auth: { user: acc.user, pass: acc.pass },
  });
  const message = { from: acc.from || acc.user, ...mail };
  const info = await transport.sendMail(message);
  let savedToSent = !acc.appendSent; // the provider files it itself
  if (acc.appendSent) {
    try {
      const raw = await new MailComposer({ ...message, messageId: info.messageId }).compile().build();
      await withImap(acc, async (client) => {
        await client.append(await specialFolder(client, "\\Sent"), raw, ["\\Seen"]);
      });
      savedToSent = true;
    } catch {
      savedToSent = false;
    }
  }
  return { messageId: info.messageId, accepted: info.accepted, rejected: info.rejected, savedToSent };
}

function replySubject(subject = "") {
  return /^re:/i.test(subject.trim()) ? subject : `Re: ${subject}`;
}

function quoteOriginal(parsed) {
  const body = parsed.text || (parsed.html ? textFromHtml(parsed.html) : "");
  const when = parsed.date ? parsed.date.toUTCString() : "";
  const who = parsed.from?.text || "";
  return (
    `\n\nOn ${when}, ${who} wrote:\n` +
    body
      .split("\n")
      .map((l) => `> ${l}`)
      .join("\n")
  );
}

function sameAddress(a, b) {
  return a.trim().toLowerCase() === b.trim().toLowerCase();
}

// Builds the headers and recipients of a reply to a parsed message.
function buildReply(acc, parsed, { body, reply_all, include_quote }) {
  const self = acc.user;
  const replyTo = parsed.replyTo?.value?.length ? parsed.replyTo.value : parsed.from?.value || [];
  let to = replyTo.map((a) => a.address);
  let cc = [];
  if (reply_all) {
    const others = [...(parsed.to?.value || []), ...(parsed.cc?.value || [])].map((a) => a.address);
    cc = others.filter((a) => a && !sameAddress(a, self) && !to.some((t) => sameAddress(t, a)));
  }
  // Replying to a message we sent ourselves: answer the original recipients.
  if (to.length && to.every((a) => sameAddress(a, self))) {
    to = (parsed.to?.value || []).map((a) => a.address);
  }
  const refs = [].concat(parsed.references || []);
  if (parsed.messageId && !refs.includes(parsed.messageId)) refs.push(parsed.messageId);
  return {
    to,
    cc,
    subject: replySubject(parsed.subject),
    text: body + (include_quote ? quoteOriginal(parsed) : ""),
    inReplyTo: parsed.messageId,
    references: refs,
  };
}

// ----------------------------------------------------------------- server

export function createMailServer() {
  const server = new McpServer({ name: "mail-mcp", version: "1.1.0" });

  const ok = (data) => ({ content: [{ type: "text", text: typeof data === "string" ? data : JSON.stringify(data, null, 2) }] });
  const fail = (err) => ({ isError: true, content: [{ type: "text", text: `Error: ${err?.message || err}` }] });
  const safe = (fn) => async (args) => {
    try {
      return ok(await fn(args));
    } catch (err) {
      return fail(err);
    }
  };

  const accountArg = z.string().optional().describe('Account to use: "icloud", "gmail" or "other". Optional when only one is configured.');
  const folderArg = z
    .string()
    .optional()
    .describe('Folder (mailbox) path from list_folders. Also accepts "trash", "sent", "drafts", "junk", "archive". Default INBOX.');
  const uidsArg = z.array(z.number().int().positive()).min(1).describe("Message uids from search_emails, in the same folder.");

  server.registerTool(
    "list_accounts",
    {
      title: "List mail accounts",
      description: "List the configured mail accounts and whether sending and deleting are allowed.",
      inputSchema: {},
      annotations: { readOnlyHint: true },
    },
    safe(async () => ({
      accounts: Object.values(ACCOUNTS).map((a) => ({ account: a.name, address: a.from || a.user })),
      readOnly: READ_ONLY,
    })),
  );

  server.registerTool(
    "list_folders",
    {
      title: "List folders",
      description: "List an account's mail folders with message and unread counts.",
      inputSchema: { account: accountArg },
      annotations: { readOnlyHint: true },
    },
    safe(async ({ account }) =>
      withImap(getAccount(account), async (client) => {
        const list = await client.list({ statusQuery: { messages: true, unseen: true } });
        return list
          .filter((m) => !m.flags?.has("\\Noselect"))
          .map((m) => ({ path: m.path, specialUse: m.specialUse || null, messages: m.status?.messages, unread: m.status?.unseen }));
      }),
    ),
  );

  server.registerTool(
    "search_emails",
    {
      title: "Search emails",
      description:
        "Search a folder and list matching messages, newest first: uid, date, from, to, subject, read and flagged state. With no filters, lists the latest messages. Use get_email with a uid to read one.",
      inputSchema: {
        account: accountArg,
        folder: folderArg,
        from: z.string().optional().describe("Sender address or name contains this."),
        to: z.string().optional().describe("Recipient contains this."),
        subject: z.string().optional().describe("Subject contains this."),
        text: z.string().optional().describe("Headers or body contain this."),
        since: z.string().optional().describe("On or after this date, YYYY-MM-DD."),
        before: z.string().optional().describe("Before this date, YYYY-MM-DD."),
        unread_only: z.boolean().optional().describe("Only unread messages."),
        flagged_only: z.boolean().optional().describe("Only flagged messages."),
        limit: z.number().int().min(1).max(200).optional().describe("Most messages to return (default 25)."),
      },
      annotations: { readOnlyHint: true },
    },
    safe(async ({ account, folder, from, to, subject, text, since, before, unread_only, flagged_only, limit = 25 }) =>
      withImap(getAccount(account), async (client) => {
        const path = await resolveFolder(client, folder);
        const lock = await client.getMailboxLock(path, { readOnly: true });
        try {
          const query = {};
          if (from) query.from = from;
          if (to) query.to = to;
          if (subject) query.subject = subject;
          if (text) query.text = text;
          if (since) query.since = new Date(since);
          if (before) query.before = new Date(before);
          if (unread_only) query.seen = false;
          if (flagged_only) query.flagged = true;
          if (!Object.keys(query).length) query.all = true;
          const uids = (await client.search(query, { uid: true })) || [];
          const total = uids.length;
          const pick = uids.sort((a, b) => b - a).slice(0, limit);
          const messages = [];
          if (pick.length) {
            for await (const msg of client.fetch(pick.join(","), { envelope: true, flags: true, size: true, uid: true }, { uid: true })) {
              messages.push(summarize(msg));
            }
          }
          messages.sort((a, b) => b.uid - a.uid);
          return { folder: path, total, returned: messages.length, messages };
        } finally {
          lock.release();
        }
      }),
    ),
  );

  server.registerTool(
    "get_email",
    {
      title: "Read an email",
      description: "Read one message in full: headers, plain-text body and the list of attachments. Marks it as read unless mark_read is false.",
      inputSchema: {
        account: accountArg,
        folder: folderArg,
        uid: z.number().int().positive().describe("The message uid from search_emails."),
        mark_read: z.boolean().optional().describe("Mark the message as read (default true)."),
        max_chars: z.number().int().min(200).max(200000).optional().describe("Cut the body at this many characters (default 20000)."),
      },
      annotations: { readOnlyHint: false, idempotentHint: true },
    },
    safe(async ({ account, folder, uid, mark_read = true, max_chars = 20000 }) =>
      withImap(getAccount(account), async (client) => {
        const path = await resolveFolder(client, folder);
        const lock = await client.getMailboxLock(path, { readOnly: READ_ONLY || !mark_read });
        try {
          const { parsed, flags } = await fetchParsed(client, uid);
          if (mark_read && !READ_ONLY) await client.messageFlagsAdd(String(uid), ["\\Seen"], { uid: true });
          let body = parsed.text || (parsed.html ? textFromHtml(parsed.html) : "");
          const truncated = body.length > max_chars;
          if (truncated) body = body.slice(0, max_chars);
          return {
            folder: path,
            uid,
            messageId: parsed.messageId,
            date: parsed.date?.toISOString() ?? null,
            from: parsed.from?.text ?? "",
            replyTo: parsed.replyTo?.text,
            to: parsed.to?.text ?? "",
            cc: parsed.cc?.text,
            subject: parsed.subject ?? "(no subject)",
            flagged: flags?.has("\\Flagged") ?? false,
            attachments: (parsed.attachments || []).map((a) => ({ filename: a.filename, contentType: a.contentType, size: a.size })),
            body,
            truncated,
          };
        } finally {
          lock.release();
        }
      }),
    ),
  );

  if (!READ_ONLY) {
    server.registerTool(
      "send_email",
      {
        title: "Send an email",
        description: "Send a new email from an account. It goes out immediately; to let the person check it first, use save_draft instead.",
        inputSchema: {
          account: accountArg,
          to: z.array(z.string()).min(1).describe("Recipient addresses."),
          cc: z.array(z.string()).optional(),
          bcc: z.array(z.string()).optional(),
          subject: z.string(),
          body: z.string().describe("Plain-text body."),
          html: z.string().optional().describe("Optional HTML version of the body."),
        },
        annotations: { destructiveHint: true, openWorldHint: true },
      },
      safe(async ({ account, to, cc, bcc, subject, body, html }) => {
        const acc = getAccount(account);
        return sendMail(acc, { to, cc, bcc, subject, text: body, html });
      }),
    );

    server.registerTool(
      "reply_email",
      {
        title: "Reply to an email",
        description:
          "Reply to a message, in the same thread (Re: subject, In-Reply-To and References headers). Sends immediately unless as_draft is true, which saves it to Drafts instead.",
        inputSchema: {
          account: accountArg,
          folder: folderArg,
          uid: z.number().int().positive().describe("Uid of the message being answered."),
          body: z.string().describe("Your reply, plain text."),
          reply_all: z.boolean().optional().describe("Also reply to everyone in To and Cc (default false)."),
          include_quote: z.boolean().optional().describe("Quote the original message below the reply (default true)."),
          as_draft: z.boolean().optional().describe("Save the reply to Drafts instead of sending it (default false)."),
        },
        annotations: { destructiveHint: true, openWorldHint: true },
      },
      safe(async ({ account, folder, uid, body, reply_all = false, include_quote = true, as_draft = false }) => {
        const acc = getAccount(account);
        const parsed = await withImap(acc, async (client) => {
          const path = await resolveFolder(client, folder);
          const lock = await client.getMailboxLock(path);
          try {
            const { parsed } = await fetchParsed(client, uid);
            if (!as_draft) await client.messageFlagsAdd(String(uid), ["\\Seen", "\\Answered"], { uid: true });
            return parsed;
          } finally {
            lock.release();
          }
        });
        const reply = buildReply(acc, parsed, { body, reply_all, include_quote });
        if (!reply.to.length) throw new Error("The original message has no sender address to reply to.");
        if (as_draft) {
          const raw = await new MailComposer({ from: acc.from || acc.user, ...reply }).compile().build();
          const draftsFolder = await withImap(acc, async (client) => {
            const drafts = await specialFolder(client, "\\Drafts");
            await client.append(drafts, raw, ["\\Draft", "\\Seen"]);
            return drafts;
          });
          return { savedAsDraft: true, folder: draftsFolder, to: reply.to, cc: reply.cc, subject: reply.subject };
        }
        const result = await sendMail(acc, reply);
        return { sent: true, to: reply.to, cc: reply.cc, subject: reply.subject, ...result };
      }),
    );

    server.registerTool(
      "save_draft",
      {
        title: "Save a draft",
        description: "Save a new email to the Drafts folder without sending it, so the person can review and send it from Mail.",
        inputSchema: {
          account: accountArg,
          to: z.array(z.string()).optional(),
          cc: z.array(z.string()).optional(),
          subject: z.string(),
          body: z.string(),
        },
        annotations: { destructiveHint: false },
      },
      safe(async ({ account, to, cc, subject, body }) => {
        const acc = getAccount(account);
        const raw = await new MailComposer({ from: acc.from || acc.user, to, cc, subject, text: body }).compile().build();
        return withImap(acc, async (client) => {
          const drafts = await specialFolder(client, "\\Drafts");
          await client.append(drafts, raw, ["\\Draft", "\\Seen"]);
          return { savedAsDraft: true, folder: drafts };
        });
      }),
    );

    server.registerTool(
      "delete_emails",
      {
        title: "Delete emails",
        description:
          "Delete messages. By default they are moved to the account's Trash, where they can be recovered. permanent: true erases them for good and cannot be undone.",
        inputSchema: {
          account: accountArg,
          folder: folderArg,
          uids: uidsArg,
          permanent: z.boolean().optional().describe("Erase for good instead of moving to Trash (default false)."),
        },
        annotations: { destructiveHint: true },
      },
      safe(async ({ account, folder, uids, permanent = false }) =>
        withImap(getAccount(account), async (client) => {
          const list = parseUids(uids);
          const path = await resolveFolder(client, folder);
          const trash = await specialFolder(client, "\\Trash").catch(() => null);
          const lock = await client.getMailboxLock(path);
          try {
            if (permanent || !trash || trash === path) {
              if (!permanent) throw new Error("These messages are already in Trash. Pass permanent: true to erase them for good.");
              await client.messageDelete(list.join(","), { uid: true });
              return { deleted: list.length, permanent: true };
            }
            await client.messageMove(list.join(","), trash, { uid: true });
            return { movedToTrash: list.length, trash };
          } finally {
            lock.release();
          }
        }),
      ),
    );

    server.registerTool(
      "move_emails",
      {
        title: "Move emails",
        description: 'Move messages to another folder, for example "archive", "junk" or a folder path from list_folders.',
        inputSchema: {
          account: accountArg,
          folder: folderArg,
          uids: uidsArg,
          destination: z.string().describe('Target folder path, or "archive", "junk", "trash", "inbox".'),
        },
        annotations: { destructiveHint: false },
      },
      safe(async ({ account, folder, uids, destination }) =>
        withImap(getAccount(account), async (client) => {
          const list = parseUids(uids);
          const path = await resolveFolder(client, folder);
          const dest = destination.toLowerCase() === "inbox" ? "INBOX" : await resolveFolder(client, destination);
          const lock = await client.getMailboxLock(path);
          try {
            await client.messageMove(list.join(","), dest, { uid: true });
            return { moved: list.length, from: path, to: dest };
          } finally {
            lock.release();
          }
        }),
      ),
    );

    server.registerTool(
      "mark_emails",
      {
        title: "Mark emails",
        description: "Mark messages read or unread, flagged or unflagged.",
        inputSchema: {
          account: accountArg,
          folder: folderArg,
          uids: uidsArg,
          read: z.boolean().optional().describe("true = read, false = unread."),
          flagged: z.boolean().optional().describe("true = flag, false = unflag."),
        },
        annotations: { idempotentHint: true },
      },
      safe(async ({ account, folder, uids, read, flagged }) => {
        if (read === undefined && flagged === undefined) throw new Error("Say read and/or flagged.");
        return withImap(getAccount(account), async (client) => {
          const list = parseUids(uids).join(",");
          const path = await resolveFolder(client, folder);
          const lock = await client.getMailboxLock(path);
          try {
            if (read === true) await client.messageFlagsAdd(list, ["\\Seen"], { uid: true });
            if (read === false) await client.messageFlagsRemove(list, ["\\Seen"], { uid: true });
            if (flagged === true) await client.messageFlagsAdd(list, ["\\Flagged"], { uid: true });
            if (flagged === false) await client.messageFlagsRemove(list, ["\\Flagged"], { uid: true });
            return { updated: parseUids(uids).length, read, flagged };
          } finally {
            lock.release();
          }
        });
      }),
    );
  }

  if (whatsapp) registerWhatsAppTools(server, whatsapp, { readOnly: READ_ONLY, ok: safe });
  return server;
}

export { loadAccounts, buildReply, replySubject, textFromHtml };
