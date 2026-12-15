#!/usr/bin/env node
// Local mail MCP server for Claude Desktop, Claude Code and Gemini CLI.
// Runs on your computer over stdio. For the web and phone apps, see http.js.
//
// Accounts come from environment variables (see README.md):
//   ICLOUD_EMAIL + ICLOUD_APP_PASSWORD
//   GMAIL_EMAIL  + GMAIL_APP_PASSWORD
// Optional: MAIL_MCP_READ_ONLY=1 hides every tool that sends, moves or deletes.
//           WHATSAPP_ENABLED=1 adds the WhatsApp tools (see whatsapp.js).

import { StdioServerTransport } from "@modelcontextprotocol/sdk/server/stdio.js";
import os from "node:os";
import path from "node:path";
import { createMailServer, initWhatsApp, ACCOUNTS, READ_ONLY } from "./tools.js";

const wa = await initWhatsApp(path.join(os.homedir(), ".mail-mcp", "whatsapp"));
await createMailServer().connect(new StdioServerTransport());
console.error(`mail-mcp running. Accounts: ${Object.keys(ACCOUNTS).join(", ") || "none configured"}${READ_ONLY ? " (read-only)" : ""}${wa ? `. WhatsApp: ${wa.state}` : ""}`);
