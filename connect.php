<?php
declare(strict_types=1);
header('X-Robots-Tag: noindex, nofollow, noarchive, nosnippet', true);
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');

$platform = 'Platform';
if (isset($_GET['platform']) && is_string($_GET['platform'])) {
    $candidate = trim($_GET['platform']);
    if ($candidate !== '' && strlen($candidate) <= 100) $platform = $candidate;
}
function flexi_escape(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$platformLabel = flexi_escape($platform);
$currentUrl = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'www.flexieduconsult.com.ng') . ($_SERVER['REQUEST_URI'] ?? '/connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
<meta name="googlebot" content="noindex, nofollow, noarchive">
<meta name="referrer" content="no-referrer">
<meta name="theme-color" content="#f4f7f6">
<link rel="icon" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
<title>Connect <?= $platformLabel ?> — Flexi Educational Consult</title>
<style>
:root{--blue:#003366;--green:#2E8B57;--ink:#243244;--muted:#64748b;--line:#e5eaf0}
*{box-sizing:border-box}
html,body{margin:0;min-height:100%;font-family:'Segoe UI',system-ui,-apple-system,sans-serif;background:#f4f7f6;color:var(--ink)}
body{min-height:100vh;display:grid;place-items:center;padding:28px 16px}
main{width:min(100%,520px);text-align:center}
.brand-row{display:flex;align-items:center;justify-content:center;gap:22px;margin:0 auto 28px}
.logo-wrap{width:100px;height:100px;border-radius:20px;background:#fff;border:1px solid var(--line);display:grid;place-items:center;overflow:hidden}
.logo-wrap img{width:100%;height:100%;object-fit:contain}
.exchange{font-size:30px;color:#81909e;font-weight:400}
h1{font-size:clamp(25px,5vw,32px);line-height:1.2;color:var(--blue);margin:0 0 25px;font-weight:750}
.permissions{background:#fff;border:1px solid var(--line);border-radius:15px;padding:24px 26px;text-align:left}
.permissions h2{font-size:15px;letter-spacing:.5px;text-transform:uppercase;color:var(--blue);margin:0 0 17px}
ul{padding-left:21px;margin:0;display:grid;gap:13px}
li{font-size:15px;line-height:1.55}
.account{margin:15px 2px 0;color:var(--muted);font-size:13px;min-height:20px}
button{width:100%;margin-top:24px;border:0;border-radius:10px;background:var(--blue);color:#fff;min-height:58px;padding:14px 18px;font:700 17px 'Segoe UI',system-ui,sans-serif;cursor:pointer}
button:disabled{opacity:.65;cursor:wait}
#notice{display:none;margin-top:14px;padding:12px;border-radius:9px;background:#fff4df;color:#765116;font-size:13px;line-height:1.5}
@media(max-width:480px){.logo-wrap{width:84px;height:84px;border-radius:17px}.brand-row{gap:17px;margin-bottom:25px}.permissions{padding:21px 19px}li{font-size:14px}}
</style>
</head>
<body>
<main>
  <div class="brand-row" aria-label="Social platform connects to Flexi Educational Consult">
    <div class="logo-wrap" aria-hidden="true"><span style="font-size:18px;font-weight:800;color:var(--blue)"><?= flexi_escape(strtoupper(substr($platform, 0, 2))) ?></span></div>
    <span class="exchange" aria-hidden="true">⇄</span>
    <div class="logo-wrap"><img src="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg" alt="Flexi Educational Consult official logo"></div>
  </div>
  <h1>Connect <?= $platformLabel ?></h1>
  <section class="permissions">
    <h2>What this connection can access</h2>
    <ul>
      <li>Your Flexi Educational Consult CBT history (read-only).</li>
      <li>Your test results and final scores.</li>
      <li>The date and time when each test was taken.</li>
      <li>Your submitted questions and answers for review.</li>
    </ul>
  </section>
  <p class="account" id="account-status">Checking your Flexi account…</p>
  <button type="button" id="connect-button" disabled>Connect <?= $platformLabel ?></button>
  <div id="notice" role="status"></div>
</main>
<script type="module">
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

const firebaseConfig = {
  apiKey: "AIzaSyA0bM6pk1T1peGSS7quvFPEMOMuplnNRNM",
  authDomain: "auth.flexieduconsult.com.ng",
  projectId: "waec2026jamb2027"
};
const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
const loginUrl = new URL("/login.php", window.location.origin);
loginUrl.searchParams.set("redirect", window.location.href);
const status = document.getElementById("account-status");
const button = document.getElementById("connect-button");
const notice = document.getElementById("notice");

onAuthStateChanged(auth, user => {
  if (!user) {
    window.location.replace(loginUrl.toString());
    return;
  }
  status.textContent = "Signed in as " + (user.email || "your Flexi account");
  button.disabled = false;
});
button.addEventListener("click", () => {
  notice.textContent = "Your account is signed in. The secure OAuth authorization service still needs to be enabled before " + <?= json_encode($platform) ?> + " can receive an access grant.";
  notice.style.display = "block";
});
</script>
</body>
</html>
