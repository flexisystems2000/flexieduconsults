<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Exam Results | Flexi CBT</title>
    <style>
        :root { 
            --blue: #003366; 
            --green: #2E8B57; 
            --gray: #f8f9fa; 
            --gold: #FFD700; 
        }
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: var(--gray); 
            margin: 0; 
            color: #333; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Branding Header */
        header { 
            background: var(--blue); color: white; padding: 12px 15px; 
            border-bottom: 10px solid var(--green); box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            position: sticky; top: 0; z-index: 1000;
        }
        .header-container { display: flex; align-items: center; justify-content: center; max-width: 600px; margin: 0 auto; gap: 10px; }
        .header-logo { width: 32px; height: 32px; object-fit: contain; }
        header h1 { margin: 0; font-size: 1.05rem; letter-spacing: 0.3px; text-transform: uppercase; font-weight: 700; }

        .container { width: 100%; max-width: 500px; margin: 20px auto; padding: 0 15px; flex: 1; }

        /* Main Result Card */
        .result-card { 
            background: white; padding: 25px; border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; margin-bottom: 25px;
        }
        
        .score-circle { 
            width: 120px; height: 120px; border-radius: 50%; 
            border: 8px solid var(--green); display: flex; flex-direction: column; 
            align-items: center; justify-content: center; margin: 0 auto 15px; 
            font-weight: bold; color: var(--blue); 
        }
        .score-circle span { font-size: 2rem; }
        .score-circle small { font-size: 0.7rem; text-transform: uppercase; }

        /* Score Table */
        .score-table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 0.9rem; }
        .score-table th { text-align: left; color: #666; font-weight: 600; padding: 8px; border-bottom: 2px solid #eee; }
        .score-table td { padding: 12px 8px; border-bottom: 1px solid #f5f5f5; text-align: left; }
        .score-table b { color: var(--green); }

        .btn-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px; }
        button { 
            padding: 14px; border: none; border-radius: 10px; 
            font-weight: bold; cursor: pointer; font-size: 0.85rem; transition: 0.2s; 
        }
        .btn-primary { background: var(--blue); color: white; }
        .btn-outline { background: #f0f0f0; color: #444; }

        /* Leaderboard Section */
        .leaderboard-section { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .leaderboard-header { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; color: var(--blue); }
        .rank-row { 
            display: flex; justify-content: space-between; align-items: center; 
            padding: 12px 0; border-bottom: 1px solid #eee; font-size: 0.9rem;
        }
        .rank-row:last-child { border-bottom: none; }
        .rank-info { display: flex; align-items: center; gap: 12px; }
        .rank-num { width: 24px; font-weight: bold; color: #999; }
        .top-rank { color: var(--green); }
        .rank-score { font-weight: 700; color: var(--blue); }

       /* FOOTER STYLES */
        .footer {
            background: linear-gradient(135deg, #011627 0%, #032038 100%);
            color: #e2e8f0;
            padding: 60px 20px 30px 20px;
            margin-top: 60px;
            border-top: 4px solid var(--green);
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
            left: 0;
            bottom: 0;
            width: 24px;
            height: 2px;
            background: var(--yellow);
            opacity: 0.7;
            border-radius: 2px;
        }

        .footer-about {
            line-height: 1.7;
            color: #94a3b8;
            margin: 0;
        }

        .footer-links-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links-list li {
            margin-bottom: 10px;
        }

        .footer a {
            color: #cbd5e0;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .footer-links-list a:hover {
            color: var(--yellow);
            transform: translateX(4px);
            display: inline-block;
        }

        .whatsapp-channel-link {
            color: #25D366 !important;
            font-weight: 600;
            display: inline-block;
            transition: transform 0.25s ease, opacity 0.25s ease;
        }

        .whatsapp-channel-link:hover {
            opacity: 0.85;
            transform: translateX(4px);
        }

        .contact-group {
            margin-bottom: 16px;
        }

        .contact-group h5 {
            color: #ffffff;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin: 0 0 6px 0;
            opacity: 0.9;
        }

        .contact-group a {
            display: block;
            color: #94a3b8;
            font-size: 0.88rem;
            margin-bottom: 4px;
        }

        .contact-group a:hover {
            color: #ffffff;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 40px auto 0 auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }

        @media (max-width: 900px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 30px;
            }
        }

        @media (max-width: 550px) {
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="header-container">
        <img src="https://via.placeholder.com/50x50?text=Logo" alt="Logo" class="header-logo">
        <h1>FLEXI EDUCATIONAL CONSULT</h1>
    </div>
</header>

<div class="container">
    <div class="result-card">
        <h2 id="exam-title" style="margin:0 0 5px; font-size: 1.2rem; color: var(--blue);">Performance Report</h2>
        <p id="user-display" style="margin: 0 0 20px; font-size: 0.85rem; color: #888;">Candidate Name</p>

        <div class="score-circle">
            <span id="final-percent">0%</span>
            <small>Exam score</small>
        </div>
        <div id="pending-review-notice" hidden style="margin:14px 0;padding:12px;border-radius:9px;background:#fff7ed;color:#92400e;font-size:.88rem;line-height:1.5;text-align:left;"></div>

        <table class="score-table">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th style="text-align: right;">Score</th>
                </tr>
            </thead>
            <tbody id="table-body">
            </tbody>
        </table>

        <div class="btn-grid">
            <button class="btn-primary" onclick="location.href='corrections.php'">VIEW CORRECTIONS</button>
            <button class="btn-outline" onclick="location.href='cbt.php'">NEW EXAM</button>
        </div>
    </div>

    <div class="leaderboard-section">
        <div class="leaderboard-header">
            <span style="font-size: 1.5rem;">🏆</span>
            <h3 style="margin: 0;">Global Leaderboard</h3>
        </div>
        <div id="leaderboard-list">
            <p style="text-align: center; color: #999; font-size: 0.8rem;">Fetching top candidates...</p>
        </div>
    </div>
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
<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
    import { getFirestore, collection, doc, setDoc, getDocs, query, orderBy, limit} from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";

    const firebaseConfig = { 
        apiKey: "AIzaSyA0bM6pk1T1peGSS7quvFPEMOMuplnNRNM", 
        authDomain: "waec2026jamb2027.firebaseapp.com", 
        projectId: "waec2026jamb2027" 
    };

    const app = initializeApp(firebaseConfig);
    const auth = getAuth(app);
    const db = getFirestore(app);

    onAuthStateChanged(auth, async (user) => {
    if (user) {
        const userName = user.displayName || "Candidate";
        document.getElementById("user-display").innerText = userName;

        const result = loadData();

if (result) {
    if (Number(result.pendingReview || 0) > 0) {
        const notice = document.getElementById("pending-review-notice");
        if (notice) {
            notice.hidden = false;
            notice.textContent = Number(result.pendingReview) + " question(s) are awaiting administrator review. Your displayed percentage is calculated using the database answer key. Any question you disagree with can be submitted for AI review from the Corrections page.";
        }
    } else {
        try {
            await saveLeaderboard(result, user);
            sessionStorage.removeItem("examResult");
        } catch (err) {
            console.error("Attempt save failed:", err);
            const notice = document.getElementById("pending-review-notice");
            if (notice) {
                notice.hidden = false;
                notice.textContent = "Your result is displayed, but the attempt has not yet synced to the database. Keep this page open and refresh when your connection is stable; it will retry without creating a duplicate.";
            }
        }
    }
}

loadLeaderboard();
    } else {
        window.location.href = "login.php";
    }
});

    function loadData() {

    const result = JSON.parse(sessionStorage.getItem("examResult"));

if (!result) {
    window.location.replace("cbt.php");
    return null;
}

    document.getElementById("exam-title").innerText =
        `${result.exam} Results`;

    document.getElementById("user-display").innerText =
        result.name;

    document.getElementById("final-percent").innerText =
        `${result.percentage}%`;

    const pendingNotice = document.getElementById("pending-review-notice");
    if (pendingNotice && Number(result.pendingReview || 0) > 0) {
        pendingNotice.hidden = false;
        pendingNotice.textContent = Number(result.pendingReview) + " question(s) are awaiting administrator review. Your displayed percentage is calculated only from questions independently marked by Jarvis AI. This result is provisional until the pending questions are reviewed.";
    }

    let rows = "";

    if (result.subjectScores) {
    Object.entries(result.subjectScores).forEach(([subject, data]) => {
        rows += `
        <tr>
            <td>${subject}</td>
            <td style="text-align:right;">
                <b>${data.score}</b> / ${data.total}
            </td>
        </tr>
        `;
    });
}

    document.getElementById("table-body").innerHTML = rows;

    return result;
}

        async function saveLeaderboard(result, user) {
    if (!user || !user.uid || result.uid !== user.uid) {
        throw new Error("Signed-in candidate does not match the submitted attempt.");
    }

    const attemptId = String(result.attemptId || "");
    if (!/^[A-Za-z0-9_-]{12,100}$/.test(attemptId)) {
        throw new Error("This attempt has no valid unique ID. Please resubmit from the CBT page.");
    }

    // One Firestore write per completed attempt. This document powers the
    // leaderboard and stores the candidate's detailed attempt.
    const attemptRecord = {
        attemptId,
        uid: user.uid,
        name: result.name || user.displayName || "Candidate",
        exam: result.exam || "JAMB",
        percentage: Number(result.percentage || 0),
        score: Number(result.percentage || 0),
        rawScore: Number(result.score || 0),
        totalQuestions: Number(result.total || 0),
        speedSec: Number(result.speedSec || 0),
        subjectScores: result.subjectScores || {},
        answers: result.answers || {},
        questions: result.questions || {},
        markingAuthority: result.markingAuthority || "Question database",
        markingStatus: result.markingStatus || "complete",
        timestamp: Number(result.timestamp || Date.now())
    };

    // Firestore documents have a 1 MiB maximum. Leave headroom for encoding.
    const payloadBytes = new TextEncoder().encode(JSON.stringify(attemptRecord)).length;
    if (payloadBytes > 850 * 1024) {
        throw new Error("This exam's saved question data is too large for one Firestore record.");
    }

    await setDoc(doc(db, "leaderboard", attemptId), attemptRecord, { merge: false });
}

    async function loadLeaderboard() {

    const listDiv = document.getElementById("leaderboard-list");

    try {

        const q = query(
            collection(db, "leaderboard"),
            orderBy("score", "desc"),
            limit(10)
        );

        const snap = await getDocs(q);

        if (snap.empty) {

            listDiv.innerHTML =
                "<p style='text-align:center;font-size:0.8rem;'>No data available.</p>";

            return;

        }

        let html = "";

        let rank = 1;

        snap.forEach(doc => {

            const entry = doc.data();

            html += `

            <div class="rank-row">

                <div class="rank-info">

                    <span class="rank-num ${rank <= 3 ? "top-rank" : ""}">
                        ${rank}
                    </span>

                    <span style="font-weight:500;">
                        ${entry.name}
                    </span>

                </div>

                <span class="rank-score">

                    ${entry.score}%

                </span>

            </div>

            `;

            rank++;

        });

        listDiv.innerHTML = html;

    } catch (err) {

        console.error(err);

        listDiv.innerHTML =
            "<p style='text-align:center;'>Connection error.</p>";

    }

}

    document.getElementById('current-year').textContent = new Date().getFullYear();
</script>
    <script src="/assets/js/disable-copy-paste.js" defer></script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
