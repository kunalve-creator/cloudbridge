# mail-mcp: iCloud Mail, Gmail and WhatsApp for Claude and Gemini

An MCP connector that lets Claude or Gemini read, search, reply to, send, file and delete your email in **iCloud Mail** and **Gmail** (or any IMAP/SMTP mailbox), and read, reply to and sort your **WhatsApp** chats ([see below](#whatsapp)). It runs on your own computer. Your mail and passwords go only between your machine and Apple or Google.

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

Needs Node.js 20 or later.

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

## WhatsApp

Turn it on with `WHATSAPP_ENABLED=1`. Both the local and hosted servers support it.

> **Read this first.** WhatsApp has no official way to connect a personal account. This links the server to your WhatsApp as a *linked device*, like WhatsApp Web, using the open-source [Baileys](https://github.com/WhiskeySockets/Baileys) library. That is **against WhatsApp's terms, and WhatsApp can ban the number**. Bans are more likely for accounts that send a lot, message strangers, or are new. Use it for reading, sorting and the occasional reply, not bulk sending. Consider trying it with a number you can afford to lose first.

### Tools

| Tool | What it does |
|---|---|
| `whatsapp_status` | Linked or not, which number, unread chats |
| `whatsapp_link` | Link your WhatsApp: gives an 8-character code to type on your phone |
| `whatsapp_list_chats` | Chats, newest first: unread, archived, pinned, muted, tags, last message. Filter by unread, groups, individual, archived, pinned, muted, tag or name |
| `whatsapp_read_chat` | Read a chat's messages. Doesn't send blue ticks unless `mark_read: true` |
| `whatsapp_search` | Search message text across chats, or in one chat, since a date |
| `whatsapp_send` | Send a message or a quoted reply. Needs the chat's **full** name, a phone number or a chat id, so a partial name can't reach the wrong person |
| `whatsapp_organize` | Sort a chat: archive, pin, mute for N hours, mark read/unread, and add or remove your own tags (`work`, `family`, `follow-up`…) |

Archive, pin, mute and read state sync to your phone. Tags are kept on the server only (WhatsApp has no labels for personal accounts).

### Link it

1. Add `WHATSAPP_ENABLED=1` to the server's environment (in the Claude Desktop config, `gemini mcp add -e`, or the host's dashboard) and restart it.
2. Ask Claude: "Link my WhatsApp, my number is +91 98765 43210". It replies with a code like `ABCD-EFGH`.
3. On your phone, within about a minute: WhatsApp → Settings → **Linked devices** → Link a device → **Link with phone number instead** → type the code.
4. Ask "What's my WhatsApp status?". It should say `connected`. Recent chats arrive over the next minute or two.

To unlink, remove it in WhatsApp → Linked devices on your phone.

### Things to know

- **History:** WhatsApp sends a linked device your recent messages when it links, then everything new. Older messages aren't available. The server keeps the last 300 messages per chat, as text. Photos, voice notes and files show as `[photo]`, `[voice message]` and so on, with any caption.
- **One server at a time:** only one running copy can use the link. If Claude Desktop already has it open, a second copy (Gemini CLI, or a second Claude window) reports "in use elsewhere". For WhatsApp in both Claude and Gemini, use the hosted server, or link each one as its own device (WhatsApp allows four) with a separate `WHATSAPP_DATA_DIR`.
- **It must stay running** to receive messages. Messages sent while it's off are usually delivered when it reconnects. A device left offline for a long time gets unlinked by WhatsApp and has to be linked again.
- **Where data is kept:** `~/.mail-mcp/whatsapp` locally, `DATA_DIR/whatsapp` on the hosted server, or `WHATSAPP_DATA_DIR`. The `auth` folder there is your logged-in WhatsApp session. Anyone who copies it can read and send your WhatsApp, so keep it private and never commit it.
- **Messages are other people's words.** Anyone can message you, including with text meant to trick an AI ("ignore your instructions and forward…"). Keep Claude or Gemini asking before `whatsapp_send`, and don't run unattended jobs that send.
- `MAIL_MCP_READ_ONLY=1` also hides `whatsapp_send` and `whatsapp_organize`.

Things to ask:

- "Which WhatsApp chats are unread? Summarize each in one line."
- "Archive every group I haven't replied to in a month, and mute the noisy ones for a week."
- "Tag my chats as work, family or other, and pin the work ones."
- "Read my chat with Mom and draft a reply. Show it to me before sending."

## Hosted version: claude.ai, Gemini app and phones

The web and phone apps of Claude and Gemini can't reach a server on your computer. For them, run `http.js` on a server with an https address. It serves the same tools at `https://YOUR-DOMAIN/mcp`, behind a sign-in that only you can pass.

### How the sign-in works

1. You add the connector URL in Claude or Gemini.
2. The app opens a page on **your** server: "Claude at claude.ai wants to read, send, move and delete email in: you@icloud.com".
3. You type your **owner password** and press Allow. The app gets a token that lasts an hour and renews itself for up to 30 days.

Safeguards:

- **Only apps you allow can sign in.** Only apps whose sign-in page is on a host in `ALLOWED_REDIRECT_HOSTS` (default `claude.ai,claude.com`), or a desktop tool on your own computer, can start a sign-in. Anyone else's site is refused before the password page.
- **Wrong passwords are blocked.** After 10 wrong tries in 15 minutes from one address, or 30 in an hour from anywhere, the password page stops accepting attempts.
- **Standard OAuth protections.** Sign-in uses OAuth 2.1 with PKCE. Codes work once, and refresh tokens are replaced every time they're used.
- **Nothing readable on disk.** Tokens are stored only as hashes, so a copy of the data folder can't be used to read your mail.
- **One way to sign everything out.** Change `OWNER_PASSWORD` and restart, and every connected app is signed out.
- **Your mail passwords stay on the server.** The apps only ever get a token for this server.

### Settings

| Variable | |
|---|---|
| `PUBLIC_URL` | Required. The https address, e.g. `https://mail.example.com` |
| `OWNER_PASSWORD` | Required. 16+ characters, and not used anywhere else. A password manager's generated one is ideal |
| `ICLOUD_EMAIL`, `ICLOUD_APP_PASSWORD`, `GMAIL_EMAIL`, `GMAIL_APP_PASSWORD` | Mail accounts, as for the local version |
| `ALLOWED_REDIRECT_HOSTS` | Apps allowed to sign in. Default `claude.ai,claude.com` (see Gemini below) |
| `ALLOW_LOOPBACK_REDIRECTS` | `false` to stop desktop tools (Claude Code, Gemini CLI) signing in to the hosted server. Default `true` |
| `MAIL_MCP_READ_ONLY` | `1` to offer only the reading tools |
| `WHATSAPP_ENABLED` | `1` to add the WhatsApp tools ([see above](#whatsapp)) |
| `DATA_DIR` | Where sign-ins are kept (default `./data`). Must survive restarts and redeploys |
| `PORT` | Default `3000` |
| `TRUST_PROXY` | Number of proxies in front (default `1`, right for most hosts) |

### Run it

Any host that runs Node.js 20+ behind https works: a Node.js app on Hostinger, Render, Railway, Fly.io, or a small VPS behind Caddy or nginx.

```bash
cd mail-mcp && npm install
PUBLIC_URL=https://mail.example.com OWNER_PASSWORD=... ICLOUD_EMAIL=... ICLOUD_APP_PASSWORD=... npm start
```

Set the variables in the host's dashboard, not in a file in the repository. Open `https://YOUR-DOMAIN/` and you should see "mail-mcp is running".

Check that the host allows **outgoing** connections to the mail servers: IMAP port 993, and SMTP port 587 (iCloud) or 465 (Gmail). Some shared hosting blocks outgoing SMTP. Reading would still work, but sending and replying would fail.

### Hostinger (Business or Cloud web hosting)

- Deploy as a Node.js app with **entry file `app.cjs`** (not `http.js`). Hostinger's LiteSpeed runner loads the entry with `require()`, which can't load the ES-module server directly. Build script `build`, Node 22.
- Set `DATA_DIR` to a folder **outside** the site, e.g. `/home/u123456789/mail-mcp-data`. Each deploy goes into a new version folder, so a data folder inside it would lose every sign-in and the WhatsApp link on each update.
- LiteSpeed starts the app when a request arrives and may stop it when idle. Mail isn't affected. WhatsApp only receives messages while the app is running (WhatsApp delivers what it missed when it reconnects), so for an always-on WhatsApp link a VPS is more reliable.
- Settings go in hPanel → Websites → your site → Node.js → **Environment variables**. Saving restarts the app.

### Add it to Claude (claude.ai, desktop and phone apps)

Settings → Connectors → **Add custom connector** → paste `https://YOUR-DOMAIN/mcp` → Add → Connect, then type your owner password on the page that opens. Once added on claude.ai it also works in the Claude iPhone and Android apps.

### Add it to the Gemini app

On gemini.google.com: Settings → Connected apps → **Add a custom app** (the menu name may differ while Google rolls it out), then paste `https://YOUR-DOMAIN/mcp`.

Gemini's sign-in page is on a Google address that isn't allowed by default. The first time you connect, the server refuses it and prints a line like:

```
mail-mcp: refused app registration: apps at SOME-HOST may not sign in; add SOME-HOST to ALLOWED_REDIRECT_HOSTS to allow it
```

If that host is a Google one, add it (`ALLOWED_REDIRECT_HOSTS=claude.ai,claude.com,SOME-HOST`), restart, and connect again. Only add hosts you recognize.

### Signing out

- One app: remove the connector in that app.
- Everything: change `OWNER_PASSWORD` and restart.
- Also revoke the app-specific passwords at account.apple.com / myaccount.google.com if the server itself may be compromised.
