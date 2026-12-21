<?php
declare(strict_types=1);

/*
 * Flexi Educational Consult — private integration authorization UI.
 * This page intentionally emits noindex headers and is not part of public navigation.
 * OAuth code issuance/token exchange must be handled by the server-side OAuth API.
 */
header('X-Robots-Tag: noindex, nofollow, noarchive, nosnippet', true);
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');

$platform = 'External application';
if (isset($_GET['platform']) && is_string($_GET['platform'])) {
    $candidate = trim($_GET['platform']);
    if ($candidate !== '' && mb_strlen($candidate) <= 80) {
        $platform = $candidate;
    }
}
function flexi_escape(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
  <meta name="googlebot" content="noindex, nofollow, noarchive">
  <meta name="referrer" content="no-referrer">
  <meta name="theme-color" content="#003366">
  <link rel="icon" type="image/png" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
  <title>Secure Connection — Flexi Educational Consult</title>
  <style>
    :root {
      --blue: #003366;
      --green: #2E8B57;
      --yellow: #FFD700;
      --bg: #f4f7f6;
      --radius: 12px;
      --shadow: 0 4px 18px rgba(0,0,0,.06);
      --text: #333;
      --muted: #64748b;
      --line: #e5eaf0;
    }
    * { box-sizing: border-box; }
    html { min-height: 100%; background: var(--bg); }
    body {
      margin: 0; min-height: 100vh; color: var(--text);
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: var(--bg); display: flex; flex-direction: column;
    }
    header {
      background: var(--blue); color: #fff; min-height: 58px;
      display: flex; align-items: center; padding: 0 20px;
      border-bottom: 3px solid var(--green);
      box-shadow: 0 2px 10px rgba(0,0,0,.08);
    }
    .header-left { display:flex; align-items:center; gap:12px; }
    .logo-img { width:34px; height:34px; object-fit:contain; border-radius:4px; background:#fff; }
    .brand-name { font-size:15px; font-weight:700; letter-spacing:.2px; }
    main { width:min(100% - 32px, 620px); margin:38px auto 52px; flex:1; }
    .eyebrow { display:flex; align-items:center; justify-content:center; gap:8px; color:var(--green); font-size:11px; font-weight:800; letter-spacing:1.1px; text-transform:uppercase; margin-bottom:13px; }
    .eyebrow:before,.eyebrow:after { content:""; height:1px; width:32px; background:#b9d9c7; }
    h1 { margin:0; color:var(--blue); text-align:center; font-size:clamp(24px,5vw,32px); line-height:1.2; }
    .intro { max-width:470px; margin:12px auto 25px; color:#64748b; text-align:center; font-size:14px; line-height:1.65; }
    .panel { background:#fff; border:1px solid #e8edf1; border-radius:var(--radius); box-shadow:var(--shadow); overflow:hidden; }
    .request-head { padding:22px; display:flex; align-items:center; gap:15px; border-bottom:1px solid var(--line); }
    .app-mark { width:58px; height:58px; flex:0 0 58px; border-radius:12px; background:#f0f5fa; border:1px solid #e0e9f1; display:grid; place-items:center; color:var(--blue); }
    .app-mark svg { width:27px; height:27px; }
    .request-copy { min-width:0; flex:1; }
    .request-label { margin:0 0 5px; color:#718096; font-size:11px; font-weight:700; letter-spacing:.7px; text-transform:uppercase; }
    .request-name { margin:0; color:var(--blue); font-size:17px; font-weight:700; overflow-wrap:anywhere; }
    .secure-pill { display:inline-flex; align-items:center; gap:6px; margin-top:8px; padding:5px 9px; border-radius:30px; background:#eaf5ee; color:#246b42; font-size:11px; font-weight:700; }
    .secure-pill svg { width:13px; height:13px; }
    .section { padding:21px 22px; }
    .section + .section { border-top:1px solid var(--line); }
    .section-title { margin:0 0 5px; color:var(--blue); font-size:15px; font-weight:700; }
    .section-desc { margin:0 0 16px; color:var(--muted); font-size:12px; line-height:1.5; }
    .permission-list { list-style:none; padding:0; margin:0; display:grid; gap:13px; }
    .permission { display:flex; align-items:flex-start; gap:11px; }
    .check { width:21px; height:21px; flex:0 0 21px; display:grid; place-items:center; color:var(--green); background:#eaf5ee; border-radius:50%; }
    .check svg { width:13px; height:13px; }
    .permission strong { display:block; color:#263445; font-size:13px; margin:1px 0 3px; }
    .permission span { display:block; color:#718096; font-size:12px; line-height:1.45; }
    .access-note { margin-top:18px; padding:12px 13px; border-left:4px solid var(--green); border-radius:7px; background:#f0f7f2; color:#365b43; font-size:12px; line-height:1.55; }
    .account-row { display:flex; align-items:center; gap:11px; padding:12px; background:#f7f9fb; border:1px solid var(--line); border-radius:9px; }
    .avatar { width:36px; height:36px; border-radius:50%; display:grid; place-items:center; color:#fff; background:var(--blue); font-weight:700; }
    .account-meta { min-width:0; flex:1; }
    .account-meta strong { display:block; font-size:13px; color:#263445; }
    .account-meta span { display:block; font-size:12px; color:#718096; overflow-wrap:anywhere; margin-top:2px; }
    .account-status { color:var(--green); font-size:11px; font-weight:700; white-space:nowrap; }
    .actions { padding:20px 22px 22px; background:#fbfcfd; border-top:1px solid var(--line); }
    .btn { display:flex; align-items:center; justify-content:center; gap:9px; width:100%; min-height:48px; border:0; border-radius:8px; background:var(--blue); color:#fff; font-size:14px; font-weight:700; text-decoration:none; cursor:pointer; transition:background .2s,transform .2s; }
    .btn:hover { background:#06477f; transform:translateY(-1px); }
    .btn svg { width:17px; height:17px; }
    .secondary { display:block; text-align:center; margin-top:13px; color:var(--green); font-size:12px; font-weight:700; text-decoration:none; }
    .secondary:hover { text-decoration:underline; }
    .footnote { display:flex; align-items:flex-start; justify-content:center; gap:7px; max-width:470px; margin:18px auto 0; color:#778391; text-align:center; font-size:11px; line-height:1.55; }
    .footnote svg { width:14px; height:14px; flex:0 0 14px; margin-top:1px; }
    footer { padding:18px 20px; background:linear-gradient(135deg,#011627 0%,#032038 100%); border-top:4px solid var(--green); color:#e2e8f0; text-align:center; font-size:12px; }
    footer strong { color:#fff; }
    @media (max-width:520px) {
      header { min-height:54px; padding:0 14px; }
      .brand-name { font-size:13px; }
      main { margin:27px auto 38px; width:calc(100% - 24px); }
      .request-head { padding:17px; gap:12px; }
      .app-mark { width:50px; height:50px; flex-basis:50px; }
      .request-name { font-size:15px; }
      .section { padding:18px 17px; }
      .actions { padding:17px; }
      .account-status { display:none; }
    }
    @media (prefers-reduced-motion:reduce) { *,*::before,*::after { transition:none!important; animation:none!important; scroll-behavior:auto!important; } }
  </style>
</head>
<body>
  <header>
    <div class="header-left">
      <img src="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg" alt="Flexi Educational Consult Official Logo" class="logo-img">
      <span class="brand-name">Flexi Educational Consult</span>
    </div>
  </header>

  <main>
    <div class="eyebrow">Secure integration access</div>
    <h1>Connect your Flexi account</h1>
    <p class="intro">Review the information an external application is requesting before allowing it to connect to your Flexi Educational Consult account.</p>

    <section class="panel" aria-labelledby="request-title">
      <div class="request-head">
        <div class="app-mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 7V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v3"/><rect x="3" y="7" width="18" height="14" rx="3"/><path d="M8 12h.01M16 12h.01M9 16h6"/></svg>
        </div>
        <div class="request-copy">
          <p class="request-label">Application requesting access</p>
          <h2 class="request-name" id="request-title"><?= flexi_escape($platform) ?></h2>
          <span class="secure-pill">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>
            Flexi account authorization
          </span>
        </div>
      </div>

      <div class="section">
        <h3 class="section-title">Requested permissions</h3>
        <p class="section-desc">The integration is designed for read-only access to information associated with your own account.</p>
        <ul class="permission-list">
          <li class="permission"><span class="check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4L19 6"/></svg></span><div><strong>CBT examination history</strong><span>View your available past examination records.</span></div></li>
          <li class="permission"><span class="check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4L19 6"/></svg></span><div><strong>Personal test results</strong><span>View your scores, subject breakdowns and performance.</span></div></li>
          <li class="permission"><span class="check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4L19 6"/></svg></span><div><strong>Submitted answers</strong><span>Review your submitted responses where records are available.</span></div></li>
          <li class="permission"><span class="check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4L19 6"/></svg></span><div><strong>Examination dates</strong><span>View the dates and times attached to your available tests.</span></div></li>
        </ul>
        <div class="access-note"><strong>Read-only access.</strong> This integration must not change your profile, answers, scores or examination records, and must not access another student's account.</div>
      </div>

      <div class="section">
        <h3 class="section-title">Flexi account</h3>
        <p class="section-desc">You must be signed in to the Flexi account you want to connect.</p>
        <div class="account-row">
          <div class="avatar" aria-hidden="true">F</div>
          <div class="account-meta"><strong>Flexi account sign-in required</strong><span>Your signed-in account will be identified securely by Flexi.</span></div>
          <span class="account-status">Protected</span>
        </div>
      </div>

      <div class="actions">
        <a class="btn" href="/login">
          Continue to Flexi sign in
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a class="secondary" href="/">Return to Flexi Educational Consult</a>
      </div>
    </section>

    <p class="footnote">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
      Never share your Flexi password with an external application. You can disconnect an authorized integration when account-level connection management is enabled.
    </p>
  </main>

  <footer><strong>Flexi Educational Consult</strong> · Secure account connection</footer>
</body>
</html>
