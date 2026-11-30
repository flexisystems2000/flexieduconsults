<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/firestore-server.php';

function video_e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function video_youtube_id(string $url): string {
    if (!preg_match('~(?:youtube\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $url, $match)) {
        return '';
    }
    return $match[1];
}

$serverVideos = [];
$serverVideoError = false;
try {
    $videoDb = new FlexiFirestore();
    $serverVideos = $videoDb->listCollection('videos', 100);
    $serverVideos = array_values(array_filter($serverVideos, static function (array $video): bool {
        return video_youtube_id((string)($video['fields']['link'] ?? '')) !== '';
    }));
    usort($serverVideos, static function (array $a, array $b): int {
        return strcmp((string)($b['fields']['createdAt'] ?? ''), (string)($a['fields']['createdAt'] ?? ''));
    });
} catch (Throwable $exception) {
    $serverVideoError = true;
    error_log('[Flexi videos SSR] ' . $exception->getMessage());
}
$requestedVideoId = trim((string)($_GET['video'] ?? ''));
$requestPath = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'), '/');
if ($requestPath === 'videos' && $requestedVideoId !== '' && preg_match('/^[A-Za-z0-9_-]+$/', $requestedVideoId)) {
    header('Location: /videos/' . rawurlencode($requestedVideoId), true, 301);
    exit;
}
$serverCurrentVideo = $serverVideos[0] ?? null;
if ($requestedVideoId !== '') {
    foreach ($serverVideos as $candidateVideo) {
        if (hash_equals((string)$candidateVideo['id'], $requestedVideoId)) {
            $serverCurrentVideo = $candidateVideo;
            break;
        }
    }
}
$serverCurrentFields = $serverCurrentVideo['fields'] ?? [];
$serverCurrentYoutubeId = video_youtube_id((string)($serverCurrentFields['link'] ?? ''));
$videoCanonical = 'https://www.flexieduconsult.com.ng/videos';
if ($requestedVideoId !== '' && $serverCurrentVideo !== null && hash_equals((string)$serverCurrentVideo['id'], $requestedVideoId)) {
    $videoCanonical .= '/' . rawurlencode($requestedVideoId);
}
$serverVideoPayload = array_map(static function (array $video): array {
    return ['id' => (string)$video['id'], 'data' => $video['fields']];
}, $serverVideos);
$videoDescription = trim((string)($serverCurrentFields['desc'] ?? ''));
if ($videoDescription === '') {
    $videoDescription = 'Watch educational video lessons for JAMB, WAEC and other examinations with Flexi Educational Consult.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link rel="icon" type="image/png" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
<link rel="apple-touch-icon" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
<meta name="theme-color" content="#003366">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= video_e(substr($videoDescription, 0, 155)) ?>">
  <link rel="canonical" href="<?= video_e($videoCanonical) ?>">
  <meta property="og:url" content="<?= video_e($videoCanonical) ?>">
  <meta property="og:description" content="<?= video_e(substr($videoDescription, 0, 200)) ?>">
  <meta name="keywords" content="WAEC preparation, JAMB study materials, educational consultancy, Nigeria students, exam tutorials, Flexi Edu Consult">
  <meta name="author" content="Flexi Edu Consult">

  <meta property="og:title" content="<?= video_e(($serverCurrentFields['title'] ?? 'Video Lessons') . ' | Flexi Educational Consult') ?>">
  
  <meta property="og:image" content="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
  <meta property="og:type" content="website">
  <title><?= video_e(($serverCurrentFields['title'] ?? 'Video Lessons') . ' | Flexi Educational Consult') ?></title>
  <style>
    :root {
      --brand-blue: #003366;
      --brand-green: #2E8B57;
      --yellow: #FFD700;
    }
    * { 
      box-sizing: border-box; 
      /* Keep text selectable for accessibility, reading and assistive technology. */
    }
    body { font-family: 'Segoe UI', system-ui, sans-serif; margin: 0; background: #f4f7f6; }

    header {
      background: var(--brand-blue);
      color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 16px;
      height: 52px;
      border-bottom: 3px solid var(--brand-green);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .back-btn {
      color: white;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255,255,255,0.1);
    }
    .header-title {
      font-weight: bold;
      font-size: 0.8rem;
      white-space: nowrap;
      padding: 0 8px;
      letter-spacing: 0.3px;
    }

    .card {
      background: white;
      max-width: 720px;
      margin: 20px auto;
      padding: 16px 18px 24px;
      border-radius: 12px;
      box-shadow: 0 4px 18px rgba(0,0,0,0.06);
      width: 94%;
    }
    .card iframe {
      border: none;
      border-radius: 8px;
      background: #001f3f;
    }
    .card h3 {
      color: var(--brand-blue);
      margin: 14px 0 8px;
      font-size: 1.15rem;
      line-height: 1.35;
    }
    .card > p { color: #555; font-size: 0.95rem; line-height: 1.5; }

    .actions {
      display: flex;
      gap: 20px;
      padding: 14px 0;
      border-bottom: 1px solid #eee;
      flex-wrap: wrap;
    }
    .btn-icon {
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 6px;
      font-weight: bold;
      font-size: 0.9rem;
      padding: 6px 10px;
      border-radius: 6px;
      background: rgba(0,0,0,0.02);
      transition: background 0.2s;
    }
    .btn-icon:active {
      background: rgba(0,0,0,0.08);
    }

    .comment-box { display: flex; gap: 10px; margin-top: 15px; }
    .comment-input {
      flex: 1;
      padding: 10px 14px;
      border: 1px solid #ddd;
      border-radius: 20px;
      font-family: inherit;
      -webkit-user-select: text;
      user-select: text; /* Allow typing/selecting inside input fields */
    }
    .post-btn {
      background: var(--brand-blue);
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 20px;
      cursor: pointer;
      font-weight: 600;
    }

    .separator { border-top: 2px solid #eee; margin: 20px 0; }

    svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2; pointer-events: none; }

    .footer {
      background: linear-gradient(135deg, #011627 0%, #032038 100%);
      color: #e2e8f0;
      padding: 60px 20px 30px;
      margin-top: 60px;
      border-top: 4px solid var(--brand-green);
      font-size: 14px;
    }
    .footer-grid {
      display: grid;
      grid-template-columns: 1.8fr 1.2fr 1.3fr 1fr;
      gap: 35px;
      max-width: 1200px;
      margin: 0 auto;
    }
    .footer h4 {
      color: var(--yellow);
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 1.2px;
      margin: 0 0 16px 0;
      position: relative;
      padding-bottom: 6px;
    }
    .footer h4::after {
      content: '';
      position: absolute;
      left: 0; bottom: 0;
      width: 24px; height: 2px;
      background: var(--yellow);
      opacity: 0.7;
      border-radius: 2px;
    }
    .footer-about { line-height: 1.7; color: #94a3b8; margin: 0; }
    .footer-links-list { list-style: none; padding: 0; margin: 0; }
    .footer-links-list li { margin-bottom: 10px; }
    .footer a { color: #cbd5e0; text-decoration: none; transition: all 0.25s ease; }
    .footer-links-list a:hover { color: var(--yellow); transform: translateX(4px); display: inline-block; }
    .whatsapp-channel-link { color: #25D366 !important; font-weight: 600; display: inline-block; }
    .whatsapp-channel-link:hover { opacity: 0.85; transform: translateX(4px); }
    .contact-group { margin-bottom: 16px; }
    .contact-group h5 {
      color: #ffffff; font-size: 0.82rem; text-transform: uppercase;
      letter-spacing: 0.8px; margin: 0 0 6px 0; opacity: 0.9;
    }
    .contact-group a { display: block; color: #94a3b8; font-size: 0.88rem; margin-bottom: 4px; }
    .contact-group a:hover { color: #ffffff; }
    .footer-bottom {
      max-width: 1200px; margin: 40px auto 0; padding-top: 20px;
      border-top: 1px solid rgba(255,255,255,0.08);
      text-align: center; font-size: 13px; color: #64748b;
    }

    @media (min-width: 768px) {
      .card { max-width: 820px; margin: 28px auto; padding: 22px 28px 32px; }
      .card iframe { height: 420px; }
      .header-title { font-size: 0.9rem; }
      header { height: 56px; padding: 0 24px; }
    }

    @media (min-width: 1100px) {
      .card { max-width: 900px; }
      .card iframe { height: 480px; }
    }

    @media (max-width: 900px) {
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 30px; }
    }
    @media (max-width: 550px) {
      .footer-grid { grid-template-columns: 1fr; gap: 28px; }
      .card iframe { height: 220px; }
    }
  </style>
</head>
<body>

<header>
    <a href="index.php" class="back-btn" aria-label="Back to home">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
    </a>
   <div class="header-title">FLEXI EDUCATIONAL CONSULT | VIDEOS</div>
    <div style="width: 36px;"></div>
</header>

<div id="mainVideoContainer" data-video-id="">
<?php if ($serverCurrentVideo && $serverCurrentYoutubeId !== ''): ?>
  <article class="card">
    <iframe src="https://www.youtube.com/embed/<?= video_e($serverCurrentYoutubeId) ?>" width="100%" height="315" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen title="<?= video_e($serverCurrentFields['title'] ?? 'Educational video lesson') ?>"></iframe>
    <h1><?= video_e($serverCurrentFields['title'] ?? 'Educational video lesson') ?></h1>
    <p><?= nl2br(video_e($serverCurrentFields['desc'] ?? '')) ?></p>
    <p class="muted">This lesson was loaded by Flexi Educational Consult. Sign in to use the available discussion and reaction features.</p>
    <div id="comments-list" style="margin-top:20px;"></div>
    <p><a href="/login?redirect=%2Fvideos">Sign in to comment or react</a></p>
    <div class="separator"></div>
    <h2>More Video Lessons</h2>
    <?php foreach (array_slice($serverVideos, 1) as $video): $vf = $video['fields']; $vid = video_youtube_id((string)($vf['link'] ?? '')); if ($vid === '') continue; ?>
      <a href="/videos/<?= rawurlencode((string)$video['id']) ?>" style="display:flex;gap:12px;align-items:center;margin:12px 0;color:#1e293b;text-decoration:none;">
        <img src="https://img.youtube.com/vi/<?= video_e($vid) ?>/mqdefault.jpg" alt="" width="120" height="80" loading="lazy" style="object-fit:cover;border-radius:6px">
        <strong><?= video_e($vf['title'] ?? 'Video lesson') ?></strong>
      </a>
    <?php endforeach; ?>
  </article>
<?php elseif ($serverVideoError): ?>
  <div class="card"><h1>Video lessons</h1><p>Video lessons are temporarily unavailable. Please refresh the page later.</p></div>
<?php else: ?>
  <div class="card"><h1>Video lessons</h1><p>There are no published video lessons at the moment. Please check back soon.</p></div>
<?php endif; ?>
</div>

<footer class="footer">
    <div class="footer-grid">
        <div class="footer-col">
            <p class="footer-about">
               We empower Nigerian students with admission updates, CBT preparation, tutorials, past questions in PDF, and premium educational support.
            </p>
        </div>

        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul class="footer-links-list">
                <li><a href="index.php">Home</a></li>
                <li><a href="/about-us.php">About Us</a></li>
                <li><a href="https://elearning.flexieduconsult.com.ng" target="_blank" rel="noopener">WhatsApp Masterclass (E-Learning)</a></li>
                <li><a href="syllabus.php">Access the JAMB/WAEC syllabus</a></li>
                <li><a href="brochure.php">Access JAMB Brochure</a></li>
                <li><a href="videos.php">Video Lessons</a></li>
                <li><a href="pdf.php">Past Questions & PDFs</a></li>
                <li><a href="cbt.php">CBT Simulator</a></li>
                <li><a href="groups.php">Classroom</a></li>
                <li><a href="/terms.php"> Terms and Conditions</a></li>
                <li><a href="/policy.php"> Privacy Policy</a></li>   
                <li><a href="location.php">Tutorial Centres</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Support & Community</h4>
            <div class="contact-group">
                <a href="https://whatsapp.com/channel/0029Vb6Lhoc3rZZW8SRooE3u"
                   target="_blank"
                   class="whatsapp-channel-link">
                   Join our WhatsApp Channel
                </a>
            </div>
            <div class="contact-group">
                <h5>Contact Us</h5>
                <a href="tel:+2349034159839">(+234) 903 415 9839</a>
                <a href="tel:+2347033855206">(+234) 703 385 5206</a>
            </div>
            <div class="contact-group">
                <h5>Email Us</h5>
                <a href="mailto:support@flexieduconsult.com.ng">support@flexieduconsult.com.ng</a>
                <a href="mailto:info@flexieduconsult.com.ng">info@flexieduconsult.com.ng</a>
            </div>
        </div>

        <div class="footer-col social-links">
            <h4>Follow Us</h4>
            <ul class="footer-links-list">
                <li><a href="https://www.facebook.com/profile.php?id=61589793118693" target="_blank">Facebook @flexieduconsult</a></li>
                <li><a href="https://instagram.com/flexieduconsult2000" target="_blank">Instagram @flexieduconsult2000</a></li>
                <li><a href="https://www.tiktok.com/@flexieduconsult" target="_blank">TikTok @flexieduconsult</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        &copy; <span id="current-year"></span> Flexi Educational Consult. All Rights Reserved.
    </div>
</footer>

<div id="comments-modal" style="display:none; position:fixed; bottom:0; left:0; width:100%; height:80vh; background:white; z-index:1000; border-top-left-radius:20px; border-top-right-radius:20px; box-shadow:0 -5px 15px rgba(0,0,0,0.2); flex-direction:column;">
    <div style="text-align:center; padding:15px; cursor:pointer;" onclick="closeModal()">
        <div style="width:40px; height:5px; background:#ccc; margin:auto; border-radius:5px;"></div>
    </div>
    <div id="modal-comments-list" style="padding: 20px; flex-grow:1; overflow-y:auto;"></div>
    <div id="modal-input-container" style="padding: 15px; border-top: 1px solid #eee; background: white;">
        <div class="comment-box" style="display:flex; gap:10px;">
            <input type="text" class="comment-input" id="input-modal" placeholder="Write a comment...">
            <button type="button" class="post-btn" onclick="postModalComment()">Post</button>
        </div>
    </div>
</div>

<script>
window.__FLEXI_SERVER_VIDEOS = <?= json_encode($serverVideoPayload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script type="module">
  import { initializeApp } from "https://www.gstatic.com/firebasejs/9.22.0/firebase-app.js";
  import { getFirestore, collection, onSnapshot, query, orderBy, where, doc, increment, updateDoc, addDoc, serverTimestamp, getDoc, setDoc, deleteDoc } from "https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore.js";
  import { getAuth } from "https://www.gstatic.com/firebasejs/9.22.0/firebase-auth.js";

  const firebaseConfig = {
    apiKey: "AIzaSyA0bM6pk1T1peGSS7quvFPEMOMuplnNRNM",
    authDomain: "auth.flexieduconsult.com.ng",
    projectId: "waec2026jamb2027"
  };

  const app = initializeApp(firebaseConfig);
  const db = getFirestore(app);
  const auth = getAuth(app);

  const serverVideoRows = Array.isArray(window.__FLEXI_SERVER_VIDEOS) ? window.__FLEXI_SERVER_VIDEOS : [];
  let allVideos = serverVideoRows.map(row => ({
    id: String(row.id),
    data: () => row.data || {}
  }));
  const requestedServerVideoId = new URLSearchParams(window.location.search).get('video');
  let selectedVideo = allVideos.find(video => video.id === requestedServerVideoId) || allVideos[0] || null;
  let userInteractions = {};
  let activeVideoUnsub = null;

  const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
  })[char]);

  window.postComment = async (id) => {
    if (!auth.currentUser) {
        alert("Sign in to comment!");
        window.location.href = `login.php?redirect=${encodeURIComponent(window.location.href)}`;
        return;
    }

    const commentInput = document.getElementById(`input-${id}`);
    const commentText = commentInput.value;

    if (commentText.trim() === "") return;

    try {
        await addDoc(collection(db, "videos", id, "comments"), {
            text: commentText,
            userId: auth.currentUser.uid,
            userName: auth.currentUser.displayName || "Anonymous",
            createdAt: serverTimestamp()
        });

        commentInput.value = "";
        alert("Comment posted!");
    } catch (e) {
        console.error("Error adding comment: ", e);
        alert("Failed to post comment. Please try again.");
    }
  };

  window.toggleInteraction = async (type) => {
    if (!auth.currentUser) {
        alert("Sign in to react!");
        window.location.href = `login.php?redirect=${encodeURIComponent(window.location.href)}`;
        return;
    }
    const userId = auth.currentUser.uid;
    const videoId = selectedVideo.id;
    const interactionRef = doc(db, "interactions", `${videoId}_${userId}`);
    const videoRef = doc(db, "videos", videoId);
    const docSnap = await getDoc(interactionRef);

    if (docSnap.exists() && docSnap.data().type === type) {
        await deleteDoc(interactionRef);
        await updateDoc(videoRef, { [type]: increment(-1) });
    } else {
        if (docSnap.exists()) await updateDoc(videoRef, { [docSnap.data().type]: increment(-1) });
        await setDoc(interactionRef, { userId, videoId, type });
        await updateDoc(videoRef, { [type]: increment(1) });
    }
  };

  window.reactToComment = async (commentId, type) => {
    if (!auth.currentUser) {
        alert("Sign in to react!");
        return;
    }

    const videoId = selectedVideo.id;
    const commentRef = doc(db, "videos", videoId, "comments", commentId);
    const interactionRef = doc(db, "videos", videoId, "comments", commentId, "interactions", auth.currentUser.uid);

    try {
        const snap = await getDoc(interactionRef);

        if (snap.exists()) {
            if (snap.data().type === type) {
                await deleteDoc(interactionRef);
                await updateDoc(commentRef, { [type]: increment(-1) });
            } else {
                const oldType = snap.data().type;
                await updateDoc(commentRef, { [oldType]: increment(-1) });
                await setDoc(interactionRef, { type: type });
                await updateDoc(commentRef, { [type]: increment(1) });
            }
        } else {
            await setDoc(interactionRef, { type: type });
            await updateDoc(commentRef, { [type]: increment(1) });
        }
    } catch (e) {
        console.error("Error reacting: ", e);
    }
  };

  window.showReplyBox = (idWithSuffix) => {
    const targetBox = document.getElementById(`reply-box-${idWithSuffix}`);
    if (targetBox) {
        const isHidden = targetBox.style.display === "none";
        targetBox.style.display = isHidden ? "flex" : "none";
    }
  };

  window.postReply = async (commentId, suffix = "") => {
    if (!auth.currentUser) {
        alert("Sign in to reply!");
        window.location.href = `login.php?redirect=${encodeURIComponent(window.location.href)}`;
        return;
    }
    const input = document.getElementById(`reply-input-${commentId}${suffix}`);
    const text = input.value;
    if (!text.trim()) return;

    try {
        const videoId = selectedVideo.id;
        await addDoc(collection(db, "videos", videoId, "comments", commentId, "replies"), {
            text: text,
            userName: auth.currentUser.displayName || "Anonymous",
            createdAt: serverTimestamp()
        });

        await updateDoc(doc(db, "videos", videoId, "comments", commentId), {
            replyCount: increment(1)
        });

        input.value = "";
        document.getElementById(`reply-box-${commentId}${suffix}`).style.display = "none";
        alert("Reply posted!");
    } catch (e) {
        console.error("Error posting reply: ", e);
    }
  };

  window.toggleReplies = (commentId, suffix = "") => {
    const list = document.getElementById(`replies-list-${commentId}${suffix}`);
    if (list.style.display === "none") {
        list.style.display = "block";
        const videoId = selectedVideo.id;
        onSnapshot(query(collection(db, "videos", videoId, "comments", commentId, "replies"), orderBy("createdAt", "asc")), (snap) => {
            list.innerHTML = "";
            snap.forEach(r => {
                const rData = r.data();
                list.innerHTML += `<div style="margin-bottom:5px;"><strong style="font-size:11px;">${escapeHtml(rData.userName || 'Anonymous')}:</strong> <span style="font-size:12px;">${escapeHtml(rData.text || '')}</span></div>`;
            });
        });
    } else {
        list.style.display = "none";
    }
  };

  window.openCommentsModal = (videoId) => {
    const modal = document.getElementById('comments-modal');
    modal.style.setProperty('display', 'flex', 'important');
    const list = document.getElementById('modal-comments-list');
    list.innerHTML = "<h4>All Comments</h4>";

    onSnapshot(query(collection(db, "videos", videoId, "comments"), orderBy("createdAt", "desc")), (snap) => {
        list.innerHTML = "<h4>All Comments</h4>";
        snap.forEach(docSnap => {
            renderComment(docSnap, list);
        });
    });
  };

  window.postModalComment = async () => {
    const input = document.getElementById('input-modal');
    if (!input || !input.value.trim()) return;

    if (selectedVideo) {
        const mainInput = document.getElementById(`input-${selectedVideo.id}`);
        if (mainInput) {
            mainInput.value = input.value;
            await postComment(selectedVideo.id);
            input.value = "";
        }
    }
  };

  window.closeModal = () => {
    document.getElementById('comments-modal').style.display = 'none';
  };

  const renderComment = (docSnap, container) => {
    const data = docSnap.data();
    const div = document.createElement('div');
    div.style = "background: #f1f5f9; padding: 12px; border-radius: 12px; margin-top: 10px;";

    const isModal = container.id === 'modal-comments-list';
    const suffix = isModal ? '-modal' : '';

    div.innerHTML = `
        <div style="font-weight: bold; font-size: 13px;">${escapeHtml(data.userName || "Anonymous")}</div>
        <div style="font-size: 14px; margin: 4px 0;">${escapeHtml(data.text || '')}</div>
        <div style="font-size: 12px; display: flex; gap: 15px; color: #475569; font-weight: 600; flex-wrap: wrap;">
            <span style="cursor:pointer;" onclick="reactToComment('${docSnap.id}', 'likes')">Like (${data.likes || 0})</span>
            <span style="cursor:pointer;" onclick="reactToComment('${docSnap.id}', 'dislikes')">Dislike (${data.dislikes || 0})</span>
            <span style="cursor:pointer; color:#1e3a8a;" onclick="showReplyBox('${docSnap.id}${suffix}')">Reply</span>
            <span style="cursor:pointer; color:#475569;" onclick="toggleReplies('${docSnap.id}', '${suffix}')">View Replies (${data.replyCount || 0})</span>
        </div>
        <div id="reply-box-${docSnap.id}${suffix}" style="display:none; margin-top:10px; background:white; padding:5px; border-radius:20px; border:1px solid #d1d5db; align-items:center; width: 100%; box-sizing: border-box;">
            <input type="text" id="reply-input-${docSnap.id}${suffix}" placeholder="Reply..." style="flex-grow:1; border:none; padding:8px 12px; outline:none; background:transparent; font-size:13px; width: 60%;">
            <button onclick="postReply('${docSnap.id}', '${suffix}')" style="background:#003366; color:white; border:none; padding:6px 15px; border-radius:20px; cursor:pointer; font-size:11px; font-weight:bold;">Send</button>
        </div>
        <div id="replies-list-${docSnap.id}${suffix}" style="display:none; margin-top:10px; margin-left:20px; border-left:2px solid #cbd5e1; padding-left:10px;"></div>
    `;
    container.appendChild(div);
  };

  window.loadComments = (videoId) => {
    const list = document.getElementById('comments-list');
    if (!list) return;

    onSnapshot(query(collection(db, "videos", videoId, "comments"), orderBy("createdAt", "desc")), (snap) => {
        list.innerHTML = "<h4>Comments</h4>";
        const docs = snap.docs;

        docs.slice(0, 3).forEach(docSnap => {
            renderComment(docSnap, list);
        });

        if (docs.length > 3) {
            list.innerHTML += `
                <div style="cursor:pointer; color:#1e3a8a; font-weight:bold; margin-top:10px; font-size:14px;"
                     onclick="openCommentsModal('${videoId}')">
                     View more comments (${docs.length})
                </div>`;
        }
    });
  };

  const updateCounts = (vData, userChoice) => {
    const likesEl = document.getElementById('likes-count');
    const dislikesEl = document.getElementById('dislikes-count');
    const subsEl = document.getElementById('subs-count');

    if (likesEl) {
        likesEl.innerText = vData.likes || 0;
        likesEl.parentElement.style.color = userChoice === 'likes' ? '#1e3a8a' : 'inherit';
    }
    if (dislikesEl) {
        dislikesEl.innerText = vData.dislikes || 0;
        dislikesEl.parentElement.style.color = userChoice === 'dislikes' ? '#e11d48' : 'inherit';
    }
    if (subsEl) {
        subsEl.innerText = vData.subs || 0;
        subsEl.parentElement.style.color = userChoice === 'subs' ? '#22c55e' : 'inherit';
    }
  };

  const listenToVideoUpdates = (videoId) => {
    return onSnapshot(doc(db, "videos", videoId), (docSnap) => {
        if (docSnap.exists()) {
            const data = docSnap.data();
            const index = allVideos.findIndex(v => v.id === videoId);
            if (index !== -1) {
                allVideos[index] = { id: videoId, data: () => data };
            }
            updateCounts(data, userInteractions[videoId]);
        }
    });
  };

  const render = () => {
    const container = document.getElementById('mainVideoContainer');
    if (!selectedVideo) return;

    const isSameVideo = container.dataset.videoId === selectedVideo.id;
    if (isSameVideo) {
        updateCounts(selectedVideo.data(), userInteractions[selectedVideo.id]);
        return;
    }

    if (activeVideoUnsub) activeVideoUnsub();
    activeVideoUnsub = listenToVideoUpdates(selectedVideo.id);

    const v = selectedVideo.data();
    const videoMatch = String(v.link || '').match(/(?:youtu\.be\/|youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=))([^"&?\/\s]{11})/);
    const id = videoMatch ? videoMatch[1] : '';
    if (!id) return;
    const safeTitle = escapeHtml(v.title || 'Video lesson');
    const safeDescription = escapeHtml(v.desc || '');
    const others = allVideos.filter(d => d.id !== selectedVideo.id);
    const userChoice = userInteractions[selectedVideo.id];

    container.dataset.videoId = selectedVideo.id;

    container.innerHTML = `
      <div class="card">
        <iframe src="https://www.youtube.com/embed/${id}" width="100%" height="315" allowfullscreen title="${safeTitle}"></iframe>
        <h3>${safeTitle}</h3>
        <p>${safeDescription}</p>

        <div class="actions">
          <div class="btn-icon" style="color: ${userChoice === 'likes' ? '#1e3a8a' : 'inherit'};" onclick="toggleInteraction('likes')">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 9H4v12h3M7 9V5"></path></svg>
            <span id="likes-count">${v.likes || 0}</span>
          </div>

          <div class="btn-icon" style="color: ${userChoice === 'dislikes' ? '#e11d48' : 'inherit'};" onclick="toggleInteraction('dislikes')">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 15v4a3 3 0 003 3l4-9V2H5.72a2 2 0 00-2 1.7l-1.38 9a2 2 0 002 2.3zm7-6h3V3h-3M7 9V5"></path></svg>
            <span id="dislikes-count">${v.dislikes || 0}</span>
          </div>

          <div class="btn-icon" style="color: ${userChoice === 'subs' ? '#22c55e' : 'inherit'};" onclick="toggleInteraction('subs')">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            <span id="subs-count">${v.subs || 0}</span>
          </div>
        </div>

        <div id="comments-list" style="margin-top:20px;"></div>
        <div class="comment-box">
            <input type="text" class="comment-input" id="input-${selectedVideo.id}" placeholder="Comment...">
            <button type="button" class="post-btn" onclick="postComment('${selectedVideo.id}')">Post</button>
        </div>
        <div class="separator"></div>
        <h4>More Videos to Watch</h4>
        <div id="othersList"></div>
      </div>
    `;

    loadComments(selectedVideo.id);

    const list = document.getElementById('othersList');
    others.forEach(docSnap => {
        const ov = docSnap.data();
        const match = ov.link.match(/(?:youtu\.be\/|youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=))([^"&?\/\s]{11})/);
        const videoId = match ? match[1] : null;
        const item = document.createElement('div');
        item.style = "display:flex; gap:12px; margin-bottom:15px; cursor:pointer; align-items:center;";
        item.innerHTML = videoId ? `
          <div style="position:relative; width:120px; height:80px; flex-shrink:0;">
            <img src="https://img.youtube.com/vi/${videoId}/mqdefault.jpg" alt="" style="width:100%; height:100%; object-fit:cover; border-radius:6px; background:#e2e8f0;">
          </div>
          <strong style="font-size: 0.95rem; color: #1e293b; line-height: 1.3;">${escapeHtml(ov.title || 'Video lesson')}</strong>
        ` : `
          <div style="width:120px; height:80px; background:#e2e8f0; display:flex; align-items:center; justify-content:center; border-radius:6px;">
            <small style="color:#94a3b8;">No Image</small>
          </div>
          <strong style="font-size: 0.95rem; color: #1e293b; line-height: 1.3;">${escapeHtml(ov.title || 'Video lesson')}</strong>
        `;

        item.onclick = () => { selectedVideo = docSnap; container.dataset.videoId = ''; render(); window.scrollTo({ top: 0, behavior: 'smooth' }); };
        list.appendChild(item);
    });
  };

  let activeInteractionUnsub = null;

  render();

  auth.onAuthStateChanged((user) => {
    if (activeInteractionUnsub) activeInteractionUnsub();
    userInteractions = {};

    if (user) {
        activeInteractionUnsub = onSnapshot(
            query(collection(db, "interactions"), where("userId", "==", user.uid)),
            (snap) => {
                userInteractions = {};
                snap.docs.forEach(docSnap => {
                    const data = docSnap.data();
                    userInteractions[data.videoId] = data.type;
                });

                if (selectedVideo) {
                    const videoData = allVideos.find(v => v.id === selectedVideo.id)?.data();
                    if (videoData) updateCounts(videoData, userInteractions[selectedVideo.id]);
                }
            }
        );
    } else if (selectedVideo) {
        updateCounts(selectedVideo.data(), undefined);
    }
  });

  document.getElementById('current-year').textContent = new Date().getFullYear();
</script>
    <script src="/assets/js/disable-copy-paste.js" defer></script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
