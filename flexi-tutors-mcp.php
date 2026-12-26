<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Flexi Tutors MCP | Flexi Educational Consult</title>
<meta name="description" content="Flexi Tutors by Flexi Educational Consult: a secure MCP server for AI assistants to access authorized student profiles, CBT attempts, results and examination questions.">
<link rel="canonical" href="https://www.flexieduconsult.com.ng/flexi-tutors-mcp.php">
<meta property="og:title" content="Flexi Tutors MCP – Flexi Educational Consult">
<meta property="og:description" content="Connect AI assistants to Flexi Tutors for authorized educational data access.">
<meta property="og:url" content="https://www.flexieduconsult.com.ng/flexi-tutors-mcp.php">
<meta property="og:type" content="website">
<style>
:root{color-scheme:light;--ink:#172033;--muted:#526079;--blue:#1756c9;--line:#dce5f2;--soft:#f2f7ff}
*{box-sizing:border-box}body{margin:0;background:#f8faff;color:var(--ink);font:16px/1.65 system-ui,sans-serif}a{color:var(--blue);overflow-wrap:anywhere}a:hover{text-decoration:none}.wrap{max-width:980px;margin:auto;padding:24px}.brand{display:flex;align-items:center;gap:12px;text-decoration:none;font-weight:700}.brand img{width:44px;height:44px;object-fit:contain}.hero{background:linear-gradient(135deg,#102d66,#205fc7);color:white;border-radius:24px;padding:clamp(24px,6vw,56px);margin:28px 0}.hero h1{font-size:clamp(32px,6vw,52px);line-height:1.1;letter-spacing:-.035em;margin:16px 0}.hero p{max-width:650px;color:#e0ebff}.eyebrow{font-size:13px;text-transform:uppercase;letter-spacing:.12em;font-weight:700}.pill{display:inline-block;border:1px solid #ffffff66;border-radius:99px;padding:5px 12px}.section{margin:40px 0}h2{font-size:26px;line-height:1.2}h3{margin:0 0 8px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px}.card{background:white;border:1px solid var(--line);border-radius:18px;padding:22px;box-shadow:0 6px 20px #142c5810}.card p{color:var(--muted);margin:0}.symbol{display:grid;place-items:center;width:42px;height:42px;background:var(--soft);border-radius:12px;font-size:22px;margin-bottom:16px}.endpoint{display:flex;gap:10px;align-items:center;flex-wrap:wrap;background:var(--soft);padding:12px;border-radius:12px}code{flex:1;overflow-wrap:anywhere;font-size:14px}button,.btn{border:0;border-radius:10px;padding:12px 18px;background:var(--blue);color:white;font:inherit;font-weight:600;cursor:pointer;text-decoration:none;display:inline-block}button:hover,.btn:hover{background:#1044a2}.notice{border-left:4px solid var(--blue);padding:12px 16px;background:var(--soft);color:var(--muted);margin:20px 0}.registry{display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap}.registry p{margin:0;color:var(--muted)}footer{text-align:center;color:var(--muted);font-size:14px;padding:20px}button:focus-visible,a:focus-visible{outline:3px solid #e8aa26;outline-offset:3px}@media(max-width:480px){.wrap{padding:16px}.hero{border-radius:18px}.registry .btn{width:100%;text-align:center}}
</style></head><body><div class="wrap">
<header><a class="brand" href="https://www.flexieduconsult.com.ng/"><img src="/favicon.ico" alt=""><span>Flexi Educational Consult</span></a></header>
<main>
<section class="hero"><span class="eyebrow pill">Official MCP server</span><h1>Flexi Tutors – Flexi Educational Consult</h1><p>Connect your AI assistant to authorized student profiles, CBT attempts, results and examination questions through the Model Context Protocol.</p><a class="btn" style="background:white;color:#174da7" href="https://registry.modelcontextprotocol.io/v0.1/servers/ng.com.flexieduconsult%2Fflexi-tutors/versions/latest">View official registry entry</a></section>
<section class="section"><h2>What can Flexi Tutors do?</h2><div class="grid">
<article class="card"><span class="symbol" aria-hidden="true">👤</span><h3>Student profiles</h3><p>Retrieve your connected student profile securely.</p></article>
<article class="card"><span class="symbol" aria-hidden="true">📊</span><h3>CBT attempts and results</h3><p>Access your authorized examination attempts and results.</p></article>
<article class="card"><span class="symbol" aria-hidden="true">📚</span><h3>Examination questions</h3><p>Review questions from your authorized attempts.</p></article>
</div></section>
<section class="section card"><h2>Connect your AI assistant</h2><p>Use this endpoint in a compatible assistant supporting remote MCP and OAuth authorization:</p><div class="endpoint"><code id="endpoint">https://www.flexieduconsult.com.ng/mcp</code><button id="copy" type="button">Copy endpoint</button></div><p id="copy-status" role="status"></p><p class="notice">Students must authorize access. Never share passwords or private signing keys.</p></section>
<section class="section card registry"><div><h2>Official MCP Registry listing</h2><p>Flexi Tutors by Flexi Educational Consult (FEC), version 1.0.2.</p></div><a class="btn" href="https://registry.modelcontextprotocol.io/v0.1/servers/ng.com.flexieduconsult%2Fflexi-tutors/versions/latest">View listing</a></section>
</main><footer>Flexi Tutors · Flexi Educational Consult (FEC) · Educational AI and CBT resources</footer></div>
<script>document.getElementById('copy').addEventListener('click',async function(){try{await navigator.clipboard.writeText(document.getElementById('endpoint').textContent);document.getElementById('copy-status').textContent='Endpoint copied.'}catch(e){document.getElementById('copy-status').textContent='Select the endpoint above to copy it.'}});</script>
</body></html>
