<?php
/** Flexi Educational Consult — public MCP introduction and advertisement. */
$pageTitle = 'Connect Flexi to AI | Flexi Educational Consult MCP';
$pageDescription = 'Connect your Flexi Educational Consult account with ChatGPT, Claude and Grok using MCP. Explore your authorised Flexi learning information from your AI assistant.';
$pageKeywords = 'Flexi Educational Consult MCP, ChatGPT connector, Claude connector, Grok connector, Model Context Protocol, CBT results';
$pageCanonical = 'https://www.flexieduconsult.com.ng/mcp-advertisement.php';
$currentPage = 'mcp';
include __DIR__ . '/includes/head.php';
?>
<style>
:root{--ma-navy:#062b50;--ma-green:#21865a;--ma-gold:#ffd76a;--ma-ink:#152338;--ma-muted:#64748b;--ma-line:#e4ebf2;--ma-soft:#f4f8fb}
*{box-sizing:border-box}body{margin:0;background:#fff;color:var(--ma-ink);font-family:Inter,"Segoe UI",Arial,sans-serif;line-height:1.65}.ma-page{overflow:hidden}
.ma-hero{position:relative;isolation:isolate;min-height:570px;display:grid;place-items:center;padding:82px 22px;color:#fff;text-align:center;background:radial-gradient(ellipse at 15% 15%,rgba(33,134,90,.36),transparent 34%),radial-gradient(ellipse at 90% 80%,rgba(255,215,106,.15),transparent 30%),linear-gradient(125deg,#041d38,#063b68 54%,#075342)}
.ma-hero:before,.ma-hero:after{content:"";position:absolute;z-index:-1;border:1px solid rgba(255,255,255,.12);border-radius:50%;width:430px;height:430px;animation:ma-orbit 24s linear infinite}.ma-hero:before{top:-230px;right:-100px;box-shadow:0 0 0 38px rgba(255,255,255,.025),0 0 0 78px rgba(255,255,255,.02)}.ma-hero:after{bottom:-310px;left:-130px;width:520px;height:520px;animation-direction:reverse}
.ma-hero-inner{width:min(900px,100%);position:relative}.ma-eyebrow{display:inline-flex;align-items:center;gap:9px;padding:8px 15px;border:1px solid rgba(255,255,255,.24);border-radius:999px;background:rgba(255,255,255,.07);color:#dff5e9;font-size:.76rem;font-weight:850;letter-spacing:1.4px;text-transform:uppercase;animation:ma-rise .7s both}.ma-dot{width:8px;height:8px;border-radius:50%;background:#7de0a6;box-shadow:0 0 0 5px rgba(125,224,166,.14);animation:ma-pulse 1.8s infinite}
.ma-hero h1{max-width:850px;margin:25px auto 18px;font-size:clamp(2.55rem,7vw,5.1rem);line-height:1.04;letter-spacing:-2.5px;animation:ma-rise .8s .08s both}.ma-hero h1 span{color:var(--ma-gold)}.ma-hero-copy{max-width:720px;margin:0 auto;color:#d9e8f4;font-size:clamp(1rem,2.2vw,1.2rem);animation:ma-rise .8s .16s both}
.ma-actions{display:flex;justify-content:center;flex-wrap:wrap;gap:13px;margin-top:30px;animation:ma-rise .8s .24s both}.ma-btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:50px;padding:13px 22px;border:1px solid transparent;border-radius:9px;background:var(--ma-green);color:#fff;text-decoration:none;font-weight:800;transition:transform .2s,box-shadow .2s;cursor:pointer;font:inherit;font-weight:800}.ma-btn:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(0,0,0,.2)}.ma-primary{background:var(--ma-gold);color:#132b40}.ma-ghost{border-color:rgba(255,255,255,.55);background:rgba(255,255,255,.06)}
.ma-platforms{display:flex;justify-content:center;align-items:center;flex-wrap:wrap;gap:12px;margin-top:40px;animation:ma-rise .8s .32s both}.ma-platform{display:inline-flex;align-items:center;gap:11px;padding:10px 16px;border:1px solid rgba(255,255,255,.2);border-radius:12px;background:rgba(255,255,255,.1);font-size:.9rem;font-weight:750}.ma-platform-logo{display:block;width:30px;height:30px;object-fit:contain;border-radius:6px;background:#fff;padding:4px}.ma-platform:nth-child(2) .ma-platform-logo{padding:3px}
.ma-container{width:min(1120px,calc(100% - 40px));margin:0 auto}.ma-section{padding:76px 0}.ma-soft{background:var(--ma-soft)}.ma-heading{max-width:760px;margin:0 auto 38px;text-align:center}.ma-kicker{display:block;margin-bottom:9px;color:var(--ma-green);font-size:.76rem;font-weight:900;letter-spacing:1.5px;text-transform:uppercase}.ma-heading h2{margin:0 0 13px;color:var(--ma-navy);font-size:clamp(1.85rem,4vw,2.8rem);line-height:1.16}.ma-heading p{margin:0;color:var(--ma-muted)}
.ma-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.ma-card{padding:26px;border:1px solid var(--ma-line);border-radius:16px;background:#fff;box-shadow:0 12px 34px rgba(14,47,75,.045);transition:transform .22s,box-shadow .22s}.ma-card:hover{transform:translateY(-5px);box-shadow:0 18px 42px rgba(14,47,75,.1)}.ma-icon{display:grid;place-items:center;width:48px;height:48px;margin-bottom:17px;border-radius:14px;background:#e7f4ed;color:var(--ma-green);font-size:1.25rem;font-weight:900}.ma-card h3,.ma-step h3{margin:0 0 8px;color:var(--ma-navy);font-size:1.08rem}.ma-card p,.ma-step p{margin:0;color:var(--ma-muted);font-size:.94rem}
.ma-flow{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.ma-step{padding:27px 24px;border:1px solid var(--ma-line);border-radius:15px;background:#fff}.ma-number{display:grid;place-items:center;width:38px;height:38px;margin-bottom:15px;border-radius:50%;background:var(--ma-navy);color:#fff;font-weight:900}
.ma-endpoint{display:grid;grid-template-columns:1fr auto;align-items:center;gap:18px;margin-top:32px;padding:22px 24px;border:1px solid #cfe2d7;border-radius:15px;background:linear-gradient(110deg,#f0faf4,#f7fbff)}.ma-label{display:block;margin-bottom:5px;color:var(--ma-green);font-size:.74rem;font-weight:900;letter-spacing:1px;text-transform:uppercase}.ma-endpoint code{display:block;overflow-wrap:anywhere;color:#163a5b;font-size:clamp(.88rem,2vw,1.05rem);font-weight:750}.ma-copy{min-width:125px;border:0}.ma-note{margin-top:18px;color:var(--ma-muted);font-size:.86rem}
.ma-faq{max-width:850px;margin:0 auto}.ma-faq details{padding:19px 0;border-bottom:1px solid var(--ma-line)}.ma-faq summary{color:var(--ma-navy);font-weight:800;cursor:pointer}.ma-faq details p{margin:10px 0 0;color:var(--ma-muted)}
.ma-cta{padding:68px 20px;text-align:center;color:#fff;background:linear-gradient(120deg,#062b50,#075342)}.ma-cta h2{margin:0 0 12px;font-size:clamp(1.9rem,4vw,2.8rem);line-height:1.15}.ma-cta p{max-width:680px;margin:0 auto;color:#dcebe8}.ma-reveal{opacity:0;transform:translateY(22px);transition:opacity .7s ease,transform .7s ease}.ma-reveal.visible{opacity:1;transform:none}
@keyframes ma-rise{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)}}@keyframes ma-orbit{to{transform:rotate(360deg)}}@keyframes ma-pulse{50%{box-shadow:0 0 0 9px rgba(125,224,166,0)}}
@media(max-width:800px){.ma-grid,.ma-flow{grid-template-columns:1fr 1fr}.ma-hero{min-height:530px}.ma-hero h1{letter-spacing:-1.5px}}@media(max-width:560px){.ma-hero{min-height:0;padding:68px 18px 62px}.ma-hero h1{font-size:clamp(2.35rem,12vw,3.7rem)}.ma-container{width:calc(100% - 30px)}.ma-section{padding:56px 0}.ma-grid,.ma-flow{grid-template-columns:1fr}.ma-endpoint{grid-template-columns:1fr}.ma-copy{width:100%}.ma-platforms{gap:8px}.ma-platform{padding:8px 11px;font-size:.82rem}}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}.ma-reveal{opacity:1;transform:none}}
</style>
<?php include __DIR__ . '/includes/header.php'; ?>
<main class="ma-page">
<section class="ma-hero"><div class="ma-hero-inner">
<span class="ma-eyebrow"><span class="ma-dot"></span> Flexi MCP Connectors</span>
<h1>Your Flexi learning world.<br><span>Inside your AI assistant.</span></h1>
<p class="ma-hero-copy">Bring your authorised Flexi Educational Consult information closer to the AI tools you already use. Connect once, then ask questions and explore your learning information in natural language.</p>
<div class="ma-actions"><a class="ma-btn ma-primary" href="#connect">Explore the connection <span aria-hidden="true">→</span></a><a class="ma-btn ma-ghost" href="#how-it-works">See how it works</a></div>
<div class="ma-platforms" aria-label="Supported AI platforms"><span class="ma-platform"><img class="ma-platform-logo" src="https://chatgpt.com/unauth-mweb/images/chatgpt-icon-180x180.png" alt="ChatGPT logo" loading="eager" decoding="async" onerror="this.onerror=null;this.src=&quot;https://chatgpt.com/unauth-mweb/images/favicon-48x48.png&quot;"> ChatGPT</span><span class="ma-platform"><img class="ma-platform-logo" src="https://cdn.simpleicons.org/claude/D97757" alt="Claude logo" loading="lazy"> Claude</span><span class="ma-platform"><img class="ma-platform-logo" src="https://grok.com/images/favicon.svg" alt="Grok logo" loading="lazy"> Grok</span></div>
</div></section>
<section class="ma-section"><div class="ma-container">
<div class="ma-heading ma-reveal"><span class="ma-kicker">A smarter way to access your account</span><h2>Less switching. More useful conversations.</h2><p>The Flexi MCP connection lets compatible AI assistants request information from your Flexi account when you authorise them. Your assistant becomes a convenient place to explore the information Flexi makes available.</p></div>
<div class="ma-grid">
<article class="ma-card ma-reveal"><div class="ma-icon" aria-hidden="true">◎</div><h3>Your account context</h3><p>Let an authorised assistant retrieve supported profile information from your own Flexi account, instead of repeatedly copying details into a chat.</p></article>
<article class="ma-card ma-reveal"><div class="ma-icon" aria-hidden="true">↗</div><h3>Learning progress at hand</h3><p>Review result summaries and learning information that your approved permissions make available.</p></article>
<article class="ma-card ma-reveal"><div class="ma-icon" aria-hidden="true">⌘</div><h3>One familiar chat experience</h3><p>Use natural-language questions in supported AI platforms and keep the conversation flowing without constantly moving between tabs.</p></article>
</div></div></section>
<section class="ma-section ma-soft" id="how-it-works"><div class="ma-container">
<div class="ma-heading ma-reveal"><span class="ma-kicker">Simple. Permission-based. Secure by design.</span><h2>How the connection works</h2><p>You stay in control. The connection uses an explicit sign-in and consent process before an AI platform can access the Flexi information covered by the permissions you approve.</p></div>
<div class="ma-flow">
<article class="ma-step ma-reveal"><div class="ma-number">01</div><h3>Choose your AI assistant</h3><p>Open the connector or custom MCP settings in a supported platform and add the Flexi MCP server.</p></article>
<article class="ma-step ma-reveal"><div class="ma-number">02</div><h3>Sign in to Flexi</h3><p>Complete the Flexi sign-in flow and review the requested access permissions before approving the connection.</p></article>
<article class="ma-step ma-reveal"><div class="ma-number">03</div><h3>Start asking questions</h3><p>Use your assistant to request supported information from your connected Flexi account. Access remains subject to the permissions granted.</p></article>
</div></div></section>
<section class="ma-section" id="connect"><div class="ma-container">
<div class="ma-heading ma-reveal"><span class="ma-kicker">Ready when you are</span><h2>Connect to Flexi MCP</h2><p>Use the official Flexi MCP server address when adding a custom connector in a compatible AI platform.</p></div>
<div class="ma-endpoint ma-reveal"><div><span class="ma-label">Official MCP server address</span><code id="ma-server-url">https://www.flexieduconsult.com.ng/mcp</code></div><button class="ma-btn ma-primary ma-copy" id="ma-copy" type="button">Copy address</button></div>
<p class="ma-note ma-reveal">Availability and setup steps can vary by AI platform, subscription and workspace settings. After adding the server, follow the platform's sign-in prompt and review the Flexi consent screen carefully. Never approve a connection you do not recognise.</p>
</div></section>
<section class="ma-section ma-soft"><div class="ma-container"><div class="ma-heading ma-reveal"><span class="ma-kicker">Good to know</span><h2>Questions, answered.</h2></div>
<div class="ma-faq ma-reveal">
<details><summary>What is MCP?</summary><p>Model Context Protocol (MCP) is an open standard that allows compatible AI applications to connect to external tools and information sources through a defined interface.</p></details>
<details><summary>Does connecting give an AI assistant access to everything?</summary><p>No. Access is governed by the permissions requested and approved during the Flexi consent process. Only approve permissions you understand and want to grant.</p></details>
<details><summary>Can I use ChatGPT, Claude and Grok?</summary><p>Flexi's connector experience is designed for supported MCP-capable integrations, including ChatGPT, Claude and Grok. Exact availability and setup requirements depend on each platform's current features and account settings.</p></details>
<details><summary>Do I need to share my Flexi password with the AI platform?</summary><p>No. Complete authentication through the official Flexi sign-in and authorisation flow. Do not paste your password into a chat or share it with anyone.</p></details>
</div></div></section>
<section class="ma-cta"><h2>Bring your Flexi account into the conversation.</h2><p>Connect your account through a supported AI assistant and make your learning information easier to reach.</p><div class="ma-actions"><a class="ma-btn ma-primary" href="#connect">Get the MCP address <span aria-hidden="true">→</span></a><a class="ma-btn ma-ghost" href="/about-us.php">About Flexi Educational Consult</a></div></section>
</main>
<script>
(function(){
 const button=document.getElementById('ma-copy'),url=document.getElementById('ma-server-url');
 if(button&&url){button.addEventListener('click',async function(){try{await navigator.clipboard.writeText(url.textContent.trim());button.textContent='Copied!';setTimeout(()=>button.textContent='Copy address',1800)}catch(e){const range=document.createRange();range.selectNodeContents(url);const selection=window.getSelection();selection.removeAllRanges();selection.addRange(range);button.textContent='Select and copy'}})}
 const items=document.querySelectorAll('.ma-reveal');
 if('IntersectionObserver'in window&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('visible');observer.unobserve(entry.target)}}),{threshold:.12});items.forEach(item=>observer.observe(item))}else{items.forEach(item=>item.classList.add('visible'))}
})();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
