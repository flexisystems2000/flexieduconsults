<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="Connect AI assistants to Flexi Educational Consult using OAuth 2.0 and the Model Context Protocol.">
<title>AI Integration Documentation | Flexi Educational Consult</title>
<style>
:root{--navy:#003366;--blue:#1668b2;--ink:#243244;--muted:#64748b;--line:#e2e8f0;--bg:#f7f9fc}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.65 system-ui,-apple-system,Segoe UI,sans-serif}a{color:var(--blue);overflow-wrap:anywhere}header{background:var(--navy);color:white;padding:46px 22px}header>div,main{max-width:1000px;margin:auto}h1{font-size:clamp(30px,5vw,46px);line-height:1.15;margin:0 0 12px}header p{max-width:720px;margin:0;color:#e2edff}main{display:grid;grid-template-columns:220px 1fr;gap:24px;padding:26px 18px 50px}nav{position:sticky;top:18px;align-self:start;background:white;border:1px solid var(--line);border-radius:12px;padding:14px}nav a{display:block;padding:7px 4px;text-decoration:none;font-size:14px}article{min-width:0}section{background:white;border:1px solid var(--line);border-radius:12px;padding:24px;margin-bottom:18px}h2{color:var(--navy);font-size:23px;margin:0 0 12px;scroll-margin-top:20px}h3{color:var(--navy);font-size:17px;margin:22px 0 8px}p{margin:8px 0 14px}code,pre{font-family:ui-monospace,SFMono-Regular,Consolas,monospace;font-size:13px}code{background:#eef3f8;padding:2px 5px;border-radius:4px;overflow-wrap:anywhere}pre{background:#10243b;color:#f1f5f9;padding:15px;border-radius:8px;overflow:auto;line-height:1.5}pre code{background:none;padding:0;white-space:pre}table{width:100%;border-collapse:collapse;font-size:14px}th,td{text-align:left;padding:10px;border-bottom:1px solid var(--line);vertical-align:top}th{color:var(--navy)}.scroll{overflow-x:auto}.note{background:#eef6ff;border-left:4px solid var(--blue);padding:12px 15px;border-radius:5px}.tag{display:inline-block;background:#e7f1fc;color:var(--navy);padding:3px 9px;border-radius:20px;font-size:12px;font-weight:650}footer{text-align:center;color:var(--muted);padding:24px;font-size:13px}@media(max-width:720px){main{display:block}nav{position:static;margin-bottom:18px}section{padding:18px}header{padding:34px 18px}}
</style></head><body>
<header><div><span class="tag">Developer &amp; student guide</span><h1>Flexi AI Integration</h1><p>Connect AI assistants to Flexi Educational Consult securely using OAuth 2.0 and the Model Context Protocol (MCP).</p></div></header>
<main><nav aria-label="Documentation navigation"><strong>Documentation</strong><a href="#overview">Overview</a><a href="#connect">Connect your account</a><a href="#server">MCP server</a><a href="#oauth">OAuth configuration</a><a href="#tools">Available tools</a><a href="#example">Example requests</a><a href="#privacy">Privacy &amp; security</a><a href="#troubleshooting">Troubleshooting</a></nav>
<article>
<section id="overview"><h2>Overview</h2><p>Flexi AI Integration allows an authorised AI assistant to retrieve selected information from the signed-in student's Flexi Educational Consult account.</p><p>The integration uses <strong>OAuth 2.0 with PKCE</strong> for authorisation and <strong>MCP Streamable HTTP</strong> for communication with the AI platform. The integration is designed for platforms such as ChatGPT, Claude and Grok that support compatible MCP and OAuth connections.</p><p>Access is read-only. The assistant cannot edit your profile, submit examinations or change your results through the documented tools.</p></section>
<section id="connect"><h2>Connect your account</h2><ol><li>Open your AI platform's custom connector or MCP server settings.</li><li>Enter the Flexi MCP server URL shown below.</li><li>Start the connection process and sign in to your Flexi account if prompted.</li><li>Review the requested permissions on the Flexi Connect page.</li><li>Select <strong>Connect</strong> to authorise access and return to the AI platform.</li></ol><div class="note">Only authorise a platform you trust. You may be asked to reconnect if the access token expires or is revoked.</div></section>
<section id="server"><h2>MCP server</h2><p><strong>Server URL</strong></p><pre><code>https://www.flexieduconsult.com.ng/mcp</code></pre><p><strong>Transport:</strong> Streamable HTTP using JSON-RPC 2.0 over POST requests.</p><p><strong>Protocol version advertised by the server:</strong> <code>2025-03-26</code></p><p>The endpoint is intended for MCP clients, not normal browser navigation. An unauthorised request may receive an authentication error.</p><p><strong>Protected resource metadata:</strong> <a href="https://www.flexieduconsult.com.ng/.well-known/oauth-protected-resource/mcp">View metadata</a></p></section>
<section id="oauth"><h2>OAuth configuration</h2><div class="scroll"><table><tbody>
<tr><th>Issuer</th><td><code>https://www.flexieduconsult.com.ng</code></td></tr>
<tr><th>Authorisation endpoint</th><td><code>https://www.flexieduconsult.com.ng/oauth-authorize</code></td></tr>
<tr><th>Token endpoint</th><td><code>https://www.flexieduconsult.com.ng/oauth-token</code></td></tr>
<tr><th>Registration endpoint</th><td><code>https://www.flexieduconsult.com.ng/oauth-register</code></td></tr>
<tr><th>Grant type</th><td><code>authorization_code</code></td></tr>
<tr><th>Response type</th><td><code>code</code></td></tr>
<tr><th>PKCE method</th><td><code>S256</code></td></tr>
<tr><th>Token endpoint authentication</th><td><code>none</code> or <code>client_secret_post</code></td></tr>
</tbody></table></div><p>The server advertises support for client ID metadata documents. Clients should use the discovery metadata and follow the applicable registration and authorisation requirements.</p><p><a href="https://www.flexieduconsult.com.ng/.well-known/oauth-authorization-server">View OAuth authorisation server metadata</a></p><h3>Supported scopes</h3><ul><li><code>profile:read</code> — basic account profile.</li><li><code>results:read</code> — CBT result summaries.</li><li><code>attempts:read</code> — CBT attempt summaries and available question review.</li></ul></section>
<section id="tools"><h2>Available MCP tools</h2>
<h3><code>get_my_profile</code></h3><p>Returns the connected student's basic profile, including display name, email address and profile photo URL where available.</p><p>Required scope: <code>profile:read</code>. No arguments.</p>
<h3><code>get_my_results</code></h3><p>Returns the connected student's CBT result summaries, including exam, score, percentage, subject scores and date.</p><p>Required scope: <code>results:read</code>. No arguments.</p>
<h3><code>get_my_cbt_attempts</code></h3><p>Returns compact summaries of submitted CBT attempts, including attempt ID, date, exam, score, percentage, time taken and subject scores. It does not return questions or answers.</p><p>Required scope: <code>attempts:read</code>. Optional argument: <code>limit</code> (1–10, default 5).</p>
<h3><code>get_attempt_questions</code></h3><p>Returns a page of saved questions for one subject in a submitted attempt, including options, the student's answer and the correct answer where available.</p><p>Required scope: <code>attempts:read</code>.</p><div class="scroll"><table><thead><tr><th>Argument</th><th>Type</th><th>Requirement</th></tr></thead><tbody><tr><td><code>attempt_id</code></td><td>String</td><td>Required</td></tr><tr><td><code>subject</code></td><td>String</td><td>Required</td></tr><tr><td><code>page</code></td><td>Integer</td><td>Optional, default 1</td></tr><tr><td><code>limit</code></td><td>Integer</td><td>Optional, 1–10, default 10</td></tr></tbody></table></div><p>Question review is available only when question data was saved for the attempt. The server verifies that the attempt belongs to the connected student.</p></section>
<section id="example"><h2>Example requests</h2><p>These examples are for developers implementing a compatible MCP client. Replace the token placeholder with an OAuth access token obtained through the authorised flow.</p><h3>Initialise a connection</h3><pre><code>curl -X POST https://www.flexieduconsult.com.ng/mcp \
  -H "Authorization: Bearer ACCESS_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "jsonrpc": "2.0",
    "id": 1,
    "method": "initialize",
    "params": {
      "protocolVersion": "2025-03-26",
      "capabilities": {},
      "clientInfo": {"name": "Example Client", "version": "1.0"}
    }
  }'</code></pre><h3>Retrieve five CBT attempts</h3><pre><code>curl -X POST https://www.flexieduconsult.com.ng/mcp \
  -H "Authorization: Bearer ACCESS_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "jsonrpc": "2.0",
    "id": 2,
    "method": "tools/call",
    "params": {
      "name": "get_my_cbt_attempts",
      "arguments": {"limit": 5}
    }
  }'</code></pre><h3>Review saved questions</h3><pre><code>{
  "jsonrpc": "2.0",
  "id": 3,
  "method": "tools/call",
  "params": {
    "name": "get_attempt_questions",
    "arguments": {
      "attempt_id": "YOUR_ATTEMPT_ID",
      "subject": "Mathematics",
      "page": 1,
      "limit": 10
    }
  }
}</code></pre></section>
<section id="privacy"><h2>Privacy &amp; security</h2><ul><li>Students must authenticate and explicitly authorise requested permissions.</li><li>Access is bound to the Flexi account associated with the OAuth token.</li><li>The tools do not accept another student's UID to retrieve private records.</li><li>Access tokens must be kept confidential and transmitted through HTTPS.</li><li>Clients should request only the permissions necessary for their functionality.</li><li>AI platforms may process information they receive under their own privacy terms.</li></ul><div class="note">Do not share your access token, password or private account information in a chat or public document.</div></section>
<section id="troubleshooting"><h2>Troubleshooting</h2><h3>Connection fails</h3><p>Confirm that your platform supports Streamable HTTP MCP and OAuth, and that you entered the exact server URL. Restart the connection process if necessary.</p><h3>Authentication error</h3><p>Your token may be expired, invalid or revoked. Disconnect and reconnect your Flexi account through the AI platform.</p><h3>Permission error</h3><p>The connected application may not have the required scope. Review the permissions requested during authorisation and reconnect if necessary.</p><h3>No questions returned</h3><p>Some attempts contain result summaries without saved question data. Verify the attempt ID and subject name, and check whether questions were saved for that attempt.</p></section>
</article></main><footer>Flexi Educational Consult · AI Integration Documentation</footer></body></html>