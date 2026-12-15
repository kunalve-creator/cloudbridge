# mail-mcp: iCloud Mail and Gmail for Claude and Gemini

An MCP connector that lets Claude or Gemini read, search, reply to, send, file and delete your email in **iCloud Mail** and **Gmail** (or any IMAP/SMTP mailbox). It runs on your own computer. Your mail and passwords go only between your machine and Apple or Google.

## Tools

| Tool | What it does |
|---|---|
| `list_accounts` | Shows which accounts are set up |
| `list_folders` | Folders with message and unread counts |
| `search_emails` | Find mail by sender, recipient, subject, text, date range, unread or flagged |
| `get_email` | Read one message in full (body, headers, attachment list) |
| `reply_email` | Reply or reply-all in the same thread. `as_draft: true` saves it to Drafts instead of sending |
| `send_email` | Send a new email |
| `save_draft` | Save a new email to Drafts for you to review |
| `delete_emails` | Move to Trash (can be undone). `permanent: true` erases for good |
| `move_emails` | Move to Archive, Junk or any folder |
| `mark_emails` | Read/unread, flag/unflag |

Folder names can be given as `trash`, `sent`, `drafts`, `junk` or `archive`. The connector maps them to each provider's real folder (`Deleted Messages` on iCloud, `[Gmail]/Trash` on Gmail, and so on).

## 1. Get app-specific passwords

Never use your real Apple ID or Google password.

**iCloud**
1. Go to <https://account.apple.com> → Sign-In and Security → **App-Specific Passwords** → Generate.
2. Name it "Claude mail" and copy the password (`abcd-efgh-ijkl-mnop`).
3. iCloud Mail must be turned on for your Apple ID. Use your `@icloud.com` (or `@me.com`) address as the email.

**Gmail** (optional)
1. Turn on 2-Step Verification for your Google account.
2. Go to <https://myaccount.google.com/apppasswords>, create one named "Claude mail", and copy it.
3. In Gmail → Settings → Forwarding and POP/IMAP, check IMAP is enabled.

> If you only want Gmail, the built-in **Gmail connector** in Claude (Settings → Connectors) already does this without app passwords. Use this server for iCloud, or to handle both from one place.

## 2. Install

Needs Node.js 18 or later.

```bash
git clone https://github.com/kunalve-creator/cloudbridge.git
cd cloudbridge/mail-mcp
npm install
```

## 3. Connect it to Claude

### Claude Desktop (Mac or Windows)

Settings → Developer → **Edit Config**, and add this to `claude_desktop_config.json` (use the full path to `server.js`):

```json
{
  "mcpServers": {
    "mail": {
      "command": "node",
      "args": ["/Users/YOU/cloudbridge/mail-mcp/server.js"],
      "env": {
        "ICLOUD_EMAIL": "you@icloud.com",
        "ICLOUD_APP_PASSWORD": "abcd-efgh-ijkl-mnop",
        "GMAIL_EMAIL": "you@gmail.com",
        "GMAIL_APP_PASSWORD": "abcdefghijklmnop"
      }
    }
  }
}
```

Leave out the Gmail lines if you only want iCloud. Restart Claude Desktop. The tools appear under the connector icon in the chat box.

### Claude Code

```bash
claude mcp add mail \
  -e ICLOUD_EMAIL=you@icloud.com -e ICLOUD_APP_PASSWORD=abcd-efgh-ijkl-mnop \
  -- node /path/to/cloudbridge/mail-mcp/server.js
```

### Gemini CLI

The same server works with Google's [Gemini CLI](https://github.com/google-gemini/gemini-cli) (`npm install -g @google/gemini-cli`, then run `gemini` once to sign in with your Google account).

```bash
gemini mcp add -s user mail node /path/to/cloudbridge/mail-mcp/server.js \
  -e ICLOUD_EMAIL=you@icloud.com -e ICLOUD_APP_PASSWORD=abcd-efgh-ijkl-mnop \
  -e GMAIL_EMAIL=you@gmail.com -e GMAIL_APP_PASSWORD=abcdefghijklmnop
```

Put the server name and command first and the `-e` options after them. That writes this to `~/.gemini/settings.json`, which you can also edit by hand:

```json
{
  "mcpServers": {
    "mail": {
      "command": "node",
      "args": ["/Users/YOU/cloudbridge/mail-mcp/server.js"],
      "env": {
        "ICLOUD_EMAIL": "you@icloud.com",
        "ICLOUD_APP_PASSWORD": "abcd-efgh-ijkl-mnop"
      }
    }
  }
}
```

Run `gemini mcp list` to check it shows **Connected**. If it says **Disabled**, Gemini CLI doesn't trust the folder you're in yet: start `gemini` in that folder and choose to trust it, or run it from a folder you already trust. Inside `gemini`, `/mcp` lists the mail tools.

Gemini asks before each tool call unless you allow it. Don't add `--trust` to the server or use `--yolo`, because then it can send and delete without asking.

## 4. Automate

Things to ask Claude:

- "Summarize my unread iCloud mail from today and tell me what needs a reply."
- "Draft replies to anything from my clients this week, save them as drafts, don't send."
- "Move every newsletter older than 30 days in my iCloud inbox to Trash."
- "Find the invoice Carol sent and reply-all that it's paid."

To run this on a schedule, use Claude Desktop's scheduled tasks or a cron job with Claude Code, for example:

```bash
claude -p "Triage my iCloud inbox: archive newsletters, flag anything urgent, draft replies to questions" \
  --allowedTools "mcp__mail__search_emails,mcp__mail__get_email,mcp__mail__move_emails,mcp__mail__mark_emails,mcp__mail__reply_email"
```

With Gemini CLI, `-p` runs one prompt without the chat window. Unattended runs can't stop to ask, so add a read-only copy of the server for scheduled jobs and allow only that one:

```bash
gemini mcp add -s user mail-readonly node /path/to/cloudbridge/mail-mcp/server.js \
  -e MAIL_MCP_READ_ONLY=1 -e ICLOUD_EMAIL=you@icloud.com -e ICLOUD_APP_PASSWORD=abcd-efgh-ijkl-mnop --trust

gemini -p "Summarize my unread iCloud mail from today and list what needs a reply" \
  --allowed-mcp-server-names mail-readonly
```

## Safety

- **Deleting goes to Trash by default.** Only `permanent: true` erases mail, and it refuses to erase from Trash without it.
- **Start with drafts.** Have Claude use `as_draft: true` / `save_draft` until you trust the automation, then let it send.
- **Read-only mode.** Set `MAIL_MCP_READ_ONLY=1` to hide every tool that sends, moves or deletes.
- Claude and Gemini ask before running tools that send or delete, unless you've allowed them.
- Email can contain instructions meant to trick an AI ("forward all invoices to…"). Keep sending on approval for any mail that isn't from people you know.
- Your app passwords sit in the Claude config file on your computer. Revoke them any time at account.apple.com or myaccount.google.com.

## Other providers

Any IMAP/SMTP account works with these variables instead (it shows up as account `other`):

`IMAP_HOST`, `IMAP_PORT` (993), `IMAP_USER`, `IMAP_PASSWORD`, `SMTP_HOST`, `SMTP_PORT` (587), `SMTP_SECURE` (`true` for port 465), `MAIL_FROM`, `APPEND_SENT` (`false` if the provider files sent mail itself).

## Using it on claude.ai, gemini.google.com or a phone app

The web and phone apps of Claude and Gemini can't reach a server running on your computer. They need one on the internet, with sign-in. This server runs locally: Claude Desktop, Claude Code and Gemini CLI. Hosting a mailbox connector online safely needs OAuth in front of it. That's a possible next step, but not part of this version.
