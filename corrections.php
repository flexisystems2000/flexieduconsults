<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" sizes="32x32" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
    <link rel="icon" type="image/png" sizes="16x16" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
    <link rel="apple-touch-icon" sizes="180x180" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Flexi CBT | Corrections & Review</title>
    
    <!-- MATHJAX LOGIC -->
    <script>
        window.MathJax = {
            tex: {
                inlineMath: [['$', '$'], ['\\(', '\\)']],
                displayMath: [['$$', '$$'], ['\\[', '\\]']]
            },
            svg: {
                fontCache: 'global'
            }
        };
    </script>
   <script id="MathJax-script" async src="./tex-mml-chtml.js"></script>
    
    <style>
        :root { 
            --blue: #003366;
            --green: #2E8B57;
            --j-green: #228B22; 
            --j-red: #cc0000; 
            --ui-dark: #1a1a1a; 
            --yellow: #fbbf24;

            /* Corrections Specific Colors */
            --correct-bg: #e6f4ea;
            --correct-border: #137333;
            --wrong-bg: #fce8e6;
            --wrong-border: #c5221f;
            --omitted-bg: #fef7e0;
            --omitted-border: #b06000;
        }

        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; font-family: Arial, Helvetica, sans-serif; }
        body { margin: 0; display: block; background: #ffffff; overflow-x: hidden; }

        /* MAIN PAGE HEADER (BLUE & GREEN) */
        .site-header {
            background: var(--blue);
            color: white;
            padding: 12px 10px;
            border-bottom: 8px solid var(--green);
            text-align: center;
        }

        .header-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .header-logo {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }

        .site-header h1 {
            margin: 0;
            font-size: 0.95rem;
            text-transform: uppercase;
        }

        /* CONTAINER WRAPPER FOR CENTERING CONTENT */
        .container {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            padding: 15px;
        }

        /* AD BANNER */
        .ad-banner {
            width: 100%;
            height: 85px;
            display: block;
            overflow: hidden;
            border-radius: 6px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            background: #f5f5f5;
        }

        .ad-banner img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        /* CBT EXAM TOP BAR */
        .exam-header { 
            background: var(--blue); 
            color: white; 
            padding: 12px 15px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            position: sticky; 
            top: 0; 
            z-index: 100; 
            border-radius: 8px 8px 0 0;
        }
        .h-left { font-weight: bold; font-size: 0.8rem; line-height: 1.2; }
        .h-right { display: flex; align-items: center; gap: 12px; }
        .mode-badge {
            background: var(--yellow);
            color: #000;
            font-size: 0.75rem;
            font-weight: bold;
            padding: 4px 8px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .calc-icon { width: 26px; height: 26px; cursor: pointer; filter: invert(1); }

        /* SUBJECT TABS */
        .subject-nav { 
            display: flex; 
            overflow-x: auto; 
            padding: 10px; 
            gap: 8px; 
            border-bottom: 1px solid #eee; 
            background: #fff; 
            position: sticky; 
            top: 50px; 
            z-index: 90; 
            scrollbar-width: none; 
            border-left: 1px solid #ddd;
            border-right: 1px solid #ddd;
        }
        .subject-tab { padding: 6px 16px; font-size: 0.85rem; border-radius: 20px; border: 1px solid #ccc; white-space: nowrap; transition: 0.2s; cursor: pointer; }
        .subject-tab.active { color: var(--blue); border-color: var(--blue); font-weight: bold; background: #eef4fa; }

        /* MAIN SCROLL AREA */
        .main-scroll { 
            padding: 20px; 
            background: #fff;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 8px 8px;
        }
        
        .q-header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .q-status-tag {
            font-size: 0.75rem;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 12px;
            text-transform: uppercase;
        }
        .q-status-tag.correct { background: var(--correct-bg); color: var(--correct-border); border: 1px solid var(--correct-border); }
        .q-status-tag.wrong { background: var(--wrong-bg); color: var(--wrong-border); border: 1px solid var(--wrong-border); }
        .q-status-tag.omitted { background: var(--omitted-bg); color: var(--omitted-border); border: 1px solid var(--omitted-border); }

        .correction-explanation { white-space: pre-wrap; line-height: 1.6; color: #334155; background: #f8fafc; border-left: 4px solid var(--green); border-radius: 8px; padding: 14px; margin-top: 18px; }
        .ai-review-submit { width:100%; margin:8px 0 2px; padding:12px 14px; border:0; border-radius:9px; background:#075985; color:#fff; font-weight:700; font-size:.9rem; cursor:pointer; }\n        .ai-review-submit:disabled { opacity:.6; cursor:wait; }\n        .ai-review-panel { margin-top: 14px; padding: 15px; border: 1px solid #cbd5e1; border-radius: 14px; background: linear-gradient(145deg,#f8fbff,#eef5ff); }
        .ai-review-heading { display:flex; align-items:center; gap:10px; margin-bottom:10px; }
        .jarvis-mark { width:34px; height:34px; flex:0 0 34px; display:grid; place-items:center; border-radius:11px; color:#fff; background:linear-gradient(145deg,#073b70,#1686bd); box-shadow:0 3px 12px #0b5b9333; }
        .jarvis-mark svg { width:22px; height:22px; }
        .ai-review-title { margin:0; color:var(--blue); font-size:.98rem; }
        .ai-review-subtitle { margin:2px 0 0; color:#64748b; font-size:.75rem; }
        .ai-review-status { display:flex; align-items:center; gap:9px; margin:12px 0 0; color:#475569; font-size:.9rem; line-height:1.5; }
        .jarvis-spinner { width:17px; height:17px; flex:0 0 17px; border:2px solid #bfdbfe; border-top-color:#0878b9; border-radius:50%; animation:jarvisSpin .8s linear infinite; }
        @keyframes jarvisSpin { to { transform:rotate(360deg); } }
        .ai-review-result { margin-top:12px; padding-top:12px; border-top:1px solid #dbe3ec; }
        .ai-review-answer { font-weight:700; color:var(--blue); margin-bottom:8px; font-size:1rem; }
        .ai-review-explanation { white-space:pre-wrap; line-height:1.65; color:#263445; margin:8px 0; }
        .ai-option-details { margin-top:12px; padding:10px 12px; background:#fff; border:1px solid #e2e8f0; border-radius:9px; color:#334155; }
        .ai-option-details summary { cursor:pointer; color:var(--blue); font-weight:700; }
        .ai-option-explanation { margin-top:8px; padding-top:8px; border-top:1px solid #edf2f7; font-size:.88rem; line-height:1.5; }
        .ai-review-warning { margin-top:10px; padding:10px; border-radius:7px; background:#fff7ed; color:#9a3412; font-size:.85rem; line-height:1.5; }

        .correction-image-wrap { margin: 0 0 20px; text-align: center; }
        .correction-question-image { display: block; max-width: 100%; max-height: 420px; width: auto; height: auto; margin: 0 auto; object-fit: contain; border: 1px solid #e5e7eb; border-radius: 8px; background: #f8fafc; }
        .q-text { font-size: 1.1rem; line-height: 1.5; margin-bottom: 20px; font-weight: 500; min-height: 60px; color: #333; }
        
        /* CORRECTIONS OPTIONS */
        .opt-row { 
            display: flex; 
            align-items: flex-start; 
            padding: 12px 14px; 
            border: 1px solid #eee; 
            border-radius: 8px;
            margin-bottom: 10px;
            background: #fafafa;
            font-size: 0.95rem;
            line-height: 1.4;
        }

        .opt-row.is-correct {
            background: var(--correct-bg);
            border-color: var(--correct-border);
            color: var(--correct-border);
            font-weight: 600;
        }

        .opt-row.is-wrong-pick {
            background: var(--wrong-bg);
            border-color: var(--wrong-border);
            color: var(--wrong-border);
            font-weight: 600;
        }

        .opt-badge {
            font-size: 0.75rem;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 8px;
            display: inline-block;
        }
        .is-correct .opt-badge { background: var(--correct-border); color: white; }
        .is-wrong-pick .opt-badge { background: var(--wrong-border); color: white; }

        /* NAVIGATION BUTTONS */
        .action-area { margin-top: 30px; display: flex; flex-direction: column; gap: 10px; }
        .nav-pills { display: flex; justify-content: space-between; gap: 10px; }
        .btn-pill { flex: 1; padding: 14px; border-radius: 8px; border: none; color: #fff; font-weight: bold; font-size: 0.9rem; cursor: pointer; text-align: center; text-decoration: none; }
        .btn-prev { background: #666; }
        .btn-next { background: var(--green); }
        .btn-back { background: var(--blue); width: 100%; margin-top: 5px; }

        /* GRID MAP */
        .grid-container { margin-top: 30px; padding-top: 20px; border-top: 2px solid #eee; }
        .num-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; }
        .num-box { aspect-ratio: 1; display: flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 1rem; font-weight: bold; color: #fff; cursor: pointer; transition: 0.2s; }
        
        .num-box.grid-correct { background: var(--correct-border); }
        .num-box.grid-wrong { background: var(--wrong-border); }
        .num-box.grid-omitted { background: var(--yellow); color: #000; }
        .num-box.current { border: 3px solid #000; box-shadow: 0 0 5px rgba(0,0,0,0.3); }

        .legend-bar {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-size: 0.75rem;
            font-weight: bold;
            color: #666;
        }
        .legend-item { display: flex; align-items: center; gap: 5px; }
        .legend-box { width: 12px; height: 12px; border-radius: 3px; }

        /* CALCULATOR OVERLAY */
        #calc-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 1000; align-items: center; justify-content: center; }
        .calc-card { background: #000; width: 90%; max-width: 340px; border-radius: 25px; overflow: hidden; padding-bottom: 10px; }
        #cD { color: #fff; padding: 20px; text-align: right; font-size: 2.2rem; min-height: 70px; }
        .calc-utility-bar { background: #1e5d2d; display: grid; grid-template-columns: repeat(5, 1fr); }
        .calc-utility-bar button { background: none; border: none; color: #fff; font-size: 1.2rem; padding: 15px 0; font-weight: bold; }
        .calc-grid { display: grid; grid-template-columns: repeat(5, 1fr); padding: 10px; }
        .calc-grid button { background: none; border: none; color: #fff; font-size: 1.6rem; padding: 18px 0; }
        .close-btn { width: 100%; background: #222; border: none; color: #999; padding: 15px; font-size: 0.8rem; letter-spacing: 1px; }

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

<header class="site-header">
    <div class="header-container">
        <img src="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg" alt="Logo" class="header-logo">
        <h1>FLEXI EDUCATIONAL CONSULT</h1>
    </div>
</header>

<div class="container">

    <a href="#" class="ad-banner">
        <img src="https://i.postimg.cc/XvkqQc3F/20260418-185555-2.jpg" alt="Advertisement">
    </a>

    <header class="exam-header">
        <div class="h-left">Flexi CBT Review<br><span id="display-name">Candidate</span></div>
        <div class="h-right">
            <span class="mode-badge">Corrections</span>
            <img src="https://i.postimg.cc/3rk3rtb6/Background-Eraser-20260213-084152616.png" class="calc-icon" onclick="toggleCalc()">
        </div>
    </header>

    <div id="subject-tabs-container" class="subject-nav"></div>

    <main class="main-scroll">
        <div id="question-area">
            <div class="q-header-bar">
                <span style="font-weight: bold; color: var(--blue);" id="q-idx">Question 1</span>
                <span id="q-status-tag" class="q-status-tag">STATUS</span>
            </div>
            <div class="q-text" id="q-text">Loading question review...</div>
            <div id="correction-image-wrap" class="correction-image-wrap" hidden><img id="correction-question-image" class="correction-question-image" alt="Question illustration"></div>
            <div id="options-list"></div>
        </div>

        <div class="action-area">
            <div class="nav-pills">
                <button class="btn-pill btn-prev" onclick="prevQuestion()">PREVIOUS</button>
                <button class="btn-pill btn-next" onclick="nextQuestion()">NEXT</button>
            </div>
            <button class="btn-pill btn-back" onclick="location.href='results.php'">BACK TO RESULTS</button>
        </div>

        <div class="grid-container">
            <p style="font-weight: bold; font-size: 0.7rem; color: #999; margin-bottom: 12px; text-transform: uppercase;">Question Map</p>
            <div id="num-grid" class="num-grid"></div>

            <div class="legend-bar">
                <div class="legend-item"><div class="legend-box" style="background:var(--correct-border);"></div> Correct</div>
                <div class="legend-item"><div class="legend-box" style="background:var(--wrong-border);"></div> Wrong</div>
                <div class="legend-item"><div class="legend-box" style="background:var(--yellow);"></div> Omitted</div>
            </div>
        </div>
    </main>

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
                <li><a href="/terms.php"> Terms and Conditions</a></li>
                <li><a href="/policy.php"> Privacy Policy</a></li>   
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

<div id="calc-overlay">
    <div class="calc-card">
        <div id="cD">0</div>
        <div class="calc-utility-bar">
            <button onclick="pC('1')">1</button><button onclick="pC('2')">2</button><button onclick="pC('3')">3</button>
            <button onclick="dC()">DEL</button><button onclick="cC()">AC</button>
        </div>
        <div class="calc-grid">
            <button onclick="pC('4')">4</button><button onclick="pC('5')">5</button><button onclick="pC('6')">6</button><button onclick="pC('+')">+</button><button onclick="pC('-')">-</button>
            <button onclick="pC('7')">7</button><button onclick="pC('8')">8</button><button onclick="pC('9')">9</button><button onclick="pC('*')">×</button><button onclick="pC('/')">÷</button>
            <button style="grid-column: span 1"></button><button onclick="pC('0')">0</button><button onclick="pC('.')">.</button>
            <button style="grid-column: span 1"></button><button onclick="sC()" style="font-size: 2rem; color: #2E8B57;">=</button>
        </div>
        <button class="close-btn" onclick="toggleCalc()">CLOSE CALCULATOR</button>
    </div>
</div>

<script>
let examData = {}, userAnswers = {}, aiMarkedAnswers = {}, aiResolvedDetails = {};
let hasStoredAIMarking = false;
let currentSubject = "", currentQIndex = 0;
const optionKeys = ['A', 'B', 'C', 'D', 'E'];

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('current-year').textContent = new Date().getFullYear();
    loadReviewData();
});

function loadReviewData() {
    try {
        // Read from sessionStorage (or fall back to the main examResult bundle)
        examData = JSON.parse(sessionStorage.getItem("examQuestions") || "{}");
        userAnswers = JSON.parse(sessionStorage.getItem("finalAnswers") || "{}");
        hasStoredAIMarking = sessionStorage.getItem("aiMarkedAnswers") !== null;
        aiMarkedAnswers = JSON.parse(sessionStorage.getItem("aiMarkedAnswers") || "{}");
        aiResolvedDetails = JSON.parse(sessionStorage.getItem("aiResolvedDetails") || "{}");

        // Fallback check: if direct keys are missing, extract from examResult
        if (Object.keys(examData).length === 0) {
            const savedResult = JSON.parse(sessionStorage.getItem("examResult") || "{}");
            if (savedResult.questions && savedResult.answers) {
                examData = savedResult.questions;
                userAnswers = savedResult.answers;
                aiMarkedAnswers = savedResult.aiMarkedAnswers || {};
                aiResolvedDetails = savedResult.aiResolvedDetails || {};
                hasStoredAIMarking = Boolean(savedResult.aiMarkedAnswers);
            }
        }

        const subjects = Object.keys(examData);
        if (subjects.length === 0) {
            alert("No stored exam questions found to review.");
            window.location.href = "results.php"; // Graceful redirect back to results
            return;
        }

        // Normalize both the exam's prepared records and raw database-shaped
        // records. StarHub stores options as {A,B,C,D} and the key as
        // correctAnswer; the review UI needs an array and a normalized answer.
        const normalizeReviewQuestion = q => {
            if (!q || typeof q !== "object") return null;
            const rawOptions = q.options ?? q.option ?? q.choices ?? q.answer_options ?? q.answerOptions ?? [];
            let options = [];
            if (Array.isArray(rawOptions)) {
                options = rawOptions;
            } else if (typeof rawOptions === "string") {
                try {
                    const parsed = JSON.parse(rawOptions);
                    options = Array.isArray(parsed)
                        ? parsed
                        : ["A", "B", "C", "D"].map(letter => parsed?.[letter] ?? parsed?.[letter.toLowerCase()] ?? "");
                } catch (_) {
                    options = [];
                }
            } else if (rawOptions && typeof rawOptions === "object") {
                options = ["A", "B", "C", "D"].map(letter =>
                    rawOptions[letter] ?? rawOptions[letter.toLowerCase()] ??
                    rawOptions["option" + letter] ?? rawOptions["option_" + letter.toLowerCase()] ?? ""
                );
            }

            let answer = String(
                q.answer ?? q.correctAnswer ?? q.correct_answer ??
                q.correctOption ?? q.correct_option ?? q.answerKey ?? q.answer_key ?? ""
            ).trim().toUpperCase();
            if (answer.length > 1) answer = answer.charAt(0);

            return {
                ...q,
                question: q.question ?? q.text ?? q.q_text ?? q.question_text ?? "",
                options,
                answer,
                explanation: q.explanation ?? q.solution_text ?? q.solution ?? ""
            };
        };

        Object.keys(examData).forEach(subject => {
            const rows = Array.isArray(examData[subject]) ? examData[subject] : [];
            examData[subject] = rows.map(normalizeReviewQuestion).filter(Boolean);
        });

        currentSubject = subjects[0];
        renderSubjectTabs(subjects);
        updateUI();
    } catch (e) {
        console.error("Error loading corrections data:", e);
    }
}


function renderSubjectTabs(subjects) {
    const container = document.getElementById('subject-tabs-container');
    container.innerHTML = subjects.map(sub => `
        <div class="subject-tab ${sub === currentSubject ? 'active' : ''}" onclick="switchSubject('${sub}')">${sub}</div>
    `).join('');
}

function updateUI() {
    renderQuestion();
    renderGrid();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function formatMathText(text) {
    if (!text) return "";
    if (text.includes('$') || text.includes('\\(')) return text;

    text = text.replace(/([a-zA-Z0-9\)]+)([\^_])\(([^)]+)\)/g, (match, base, op, inner) => {
        return `$${base}${op}{${inner.trim()}}$`;
    });
    text = text.replace(/([a-zA-Z0-9\)]+)([\^_])([a-zA-Z0-9\+\-]+)/g, (match, base, op, val) => {
        return `$${base}${op}{${val}}$`;
    });

    return text;
}

function normalizeCorrectionLetter(value) {
    if (value && typeof value === "object") {
        value = value.option ?? value.answer ?? value.correctAnswer ??
            value.correct_answer ?? value.value ?? "";
    }
    const match = String(value ?? "").trim().match(/^(?:option\s*)?([A-E])(?:[\s.):\-]|$)/i);
    return match ? match[1].toUpperCase() : "";
}

function getCorrectionAnswer(question) {
    return normalizeCorrectionLetter(
        question.answer ?? question.correctAnswer ?? question.correct_answer ??
        question.correctOption ?? question.correct_option ??
        question.answerKey ?? question.answer_key ?? question.solution
    );
}

function getCorrectionOptions(question) {
    let source = question.options ?? question.option ?? question.choices ??
        question.answer_options ?? question.answerOptions ?? [];
    if (typeof source === "string") {
        try { source = JSON.parse(source); } catch (_) { source = []; }
    }
    if (Array.isArray(source)) return source.slice(0, 5);
    if (source && typeof source === "object") {
        const nested = source.options ?? source.option ?? source.choices;
        if (Array.isArray(nested)) return nested.slice(0, 5);
        return optionKeys.map(letter =>
            source[letter] ?? source[letter.toLowerCase()] ??
            source["option" + letter] ?? source["option_" + letter.toLowerCase()] ?? ""
        ).slice(0, 5);
    }
    return optionKeys.map((letter, index) =>
        question["option" + (index + 1)] ?? question["option_" + letter.toLowerCase()] ??
        question["choice_" + letter.toLowerCase()] ?? ""
    ).filter(value => value !== "");
}

function renderQuestion() {
    const qList = examData[currentSubject] || [];
    if (qList.length === 0) return;

    const q = qList[currentQIndex];
    if (!q) return;
    const userPick = normalizeCorrectionLetter((userAnswers[currentSubject] || {})[currentQIndex]);
    const aiReviewKey = currentSubject + ":" + currentQIndex;
    const correctPick = getCorrectionAnswer(q);
    const options = getCorrectionOptions(q);

    document.getElementById('q-idx').innerText = "Question " + (currentQIndex + 1) + " of " + qList.length;
    document.getElementById('q-text').innerText =
        q.question || q.text || q.q_text || q.question_text || "Question text unavailable.";

    const imageWrap = document.getElementById('correction-image-wrap');
    const questionImage = document.getElementById('correction-question-image');
    const imageUrl = q.imageUrl || q.image_url || q.image || q.questionImage || q.question_image || null;
    if (imageUrl && /^https?:\/\//i.test(imageUrl)) {
        questionImage.src = imageUrl;
        imageWrap.hidden = false;
        questionImage.onerror = () => { imageWrap.hidden = true; questionImage.removeAttribute('src'); };
    } else {
        imageWrap.hidden = true;
        questionImage.removeAttribute('src');
    }

    const tag = document.getElementById('q-status-tag');
    if (!correctPick) {
        tag.innerText = "Database answer unavailable";
        tag.className = "q-status-tag omitted";
    } else if (!userPick) {
        tag.innerText = "Omitted";
        tag.className = "q-status-tag omitted";
    } else if (userPick === correctPick) {
        tag.innerText = "Correct";
        tag.className = "q-status-tag correct";
    } else {
        tag.innerText = "Incorrect";
        tag.className = "q-status-tag wrong";
    }

    const optionsContainer = document.getElementById('options-list');
    optionsContainer.innerHTML = options.map((optText, i) => {
        const letter = optionKeys[i];
        const isCorrect = letter === correctPick;
        const isUserWrong = Boolean(correctPick && letter === userPick && userPick !== correctPick);
        const rowClass = isCorrect ? "is-correct" : (isUserWrong ? "is-wrong-pick" : "");
        const badgeHTML = isCorrect
            ? '<span class="opt-badge">Correct Answer</span>'
            : (isUserWrong ? '<span class="opt-badge">Your Answer</span>' : "");

        return '<div class="opt-row ' + rowClass + '">' +
            '<div style="flex-grow: 1;"><strong>' + letter + '.</strong> ' +
            formatMathText(String(optText ?? "")) + ' ' + badgeHTML + '</div></div>';
    }).join('');

    if (!correctPick && !options.length) {
        optionsContainer.innerHTML = '<p class="review-data-warning">The saved question does not contain an answer key or answer options.</p>';
    } else if (!options.length) {
        optionsContainer.innerHTML = '<p class="review-data-warning">Correct answer: <strong>' + correctPick + '</strong>. Answer options were not included in the saved question.</p>';
    } else if (!correctPick) {
        optionsContainer.insertAdjacentHTML('beforeend', '<p class="review-data-warning">The correct answer is not available in this saved record.</p>');
    }

    const explanation = q.explanation || q.solution_text || q.solution_explanation ||
        q.answerExplanation || q.answer_explanation || "";
    let explanationBox = document.getElementById("correction-explanation");
    if (!explanationBox) {
        explanationBox = document.createElement("div");
        explanationBox.id = "correction-explanation";
        explanationBox.className = "correction-explanation";
        optionsContainer.insertAdjacentElement("afterend", explanationBox);
    }
    explanationBox.textContent = explanation ? String(explanation) : "";
    explanationBox.hidden = !explanation;

    let aiPanel = document.getElementById("ai-review-panel");
    if (!aiPanel) {
        aiPanel = document.createElement("section");
        aiPanel.id = "ai-review-panel";
        aiPanel.className = "ai-review-panel";
        explanationBox.insertAdjacentElement("afterend", aiPanel);
    }
    aiPanel.innerHTML = '<div class="ai-review-heading"><div class="jarvis-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8l1.7 5.5 5.5 1.7-5.5 1.7-1.7-5.5-1.7-5.5-5.5-1.7 5.5-1.7L12 2.8z"/><path d="M19 15.5l.8 2.2 2.2.8-2.2.8.8-2.2z"/></svg></div><div><h3 class="ai-review-title">Jarvis AI</h3><p class="ai-review-subtitle">Independent question analysis</p></div></div>' +
        '<button type="button" class="ai-review-submit" id="submit-question-review" onclick="submitCurrentQuestionForReview()">Submit question for review</button>' +
        '<p class="ai-review-status" id="ai-review-status">Ask Jarvis AI to independently analyse this question and explain its answer.</p>' +
        '<div class="ai-review-result" id="ai-review-result" hidden></div>';

    if (aiReviewCache.has(aiReviewKey)) {
        displayAIReview(aiReviewCache.get(aiReviewKey), aiReviewKey);
    }

    if (window.MathJax && window.MathJax.typesetPromise) {
        window.MathJax.typesetPromise([
            document.getElementById('q-text'),
            document.getElementById('options-list'),
            explanationBox
        ]).catch(err => console.error("MathJax error:", err));
    }
}

const AI_EXPLAIN_API = "https://jamb-questions-server.onrender.com/api/ai/explain";
const aiReviewCache = new Map();
const aiReviewPending = new Set();

function getReviewPassage(q) {
    const value = q.passage ?? q.comprehension ?? q.comprehensionPassage ?? q.comprehension_passage ?? "";
    if (typeof value === "string") return value;
    if (value && typeof value === "object") {
        return String(value.text ?? value.content ?? value.passage ?? "");
    }
    return "";
}

function displayAIReview(data, reviewKey) {
    if (reviewKey !== currentSubject + ":" + currentQIndex) return;
    const status = document.getElementById("ai-review-status");
    const resultBox = document.getElementById("ai-review-result");
    if (!status || !resultBox) return;

    const aiAnswer = normalizeCorrectionLetter(data.answer);
    status.innerHTML = '<span aria-hidden="true">✓</span><span>Jarvis AI has finished analysing this question.</span>';
    resultBox.hidden = false;
    resultBox.replaceChildren();

    const answerLine = document.createElement("div");
    answerLine.className = "ai-review-answer";
    answerLine.textContent = "Jarvis AI's independently selected answer: " + (aiAnswer || "Not returned");
    resultBox.appendChild(answerLine);

    const explanation = document.createElement("p");
    explanation.className = "ai-review-explanation";
    explanation.textContent = String(data.explanation || "No explanation was returned.");
    resultBox.appendChild(explanation);

    const optionExplanations = data.optionExplanations && typeof data.optionExplanations === "object"
        ? data.optionExplanations : {};
    if (Object.keys(optionExplanations).length) {
        const details = document.createElement("details");
        details.className = "ai-option-details";
        const summary = document.createElement("summary");
        summary.textContent = "Why the other options are right or wrong";
        details.appendChild(summary);
        Object.keys(optionExplanations).forEach(letter => {
            const item = document.createElement("div");
            item.className = "ai-option-explanation";
            item.textContent = String(letter).toUpperCase() + ": " + String(optionExplanations[letter] || "");
            details.appendChild(item);
        });
        resultBox.appendChild(details);
    }

    const scoreNote = document.createElement("p");
    scoreNote.className = "ai-review-explanation";
    scoreNote.textContent = "This review is for guidance only. It does not change your database-marked score.";
    resultBox.appendChild(scoreNote);

    if (window.MathJax && window.MathJax.typesetPromise) {
        window.MathJax.typesetPromise([resultBox]).catch(err => console.error("MathJax error:", err));
    }
}

async function requestAIReview(q, subject, questionIndex, queueKey) {
    const reviewKey = subject + ":" + questionIndex;
    const status = document.getElementById("ai-review-status");
    if (aiReviewCache.has(reviewKey)) {
        displayAIReview(aiReviewCache.get(reviewKey), reviewKey);
        return;
    }
    if (aiReviewPending.has(reviewKey)) return;

    const questionText = q.question || q.text || q.q_text || q.question_text || "";
    const options = getCorrectionOptions(q).map((text, index) => ({
        label: optionKeys[index],
        text: String(text ?? "")
    })).filter(option => option.text.trim());

    if (!String(questionText).trim()) {
        if (status) status.textContent = "This saved record has no question text to send for AI review.";
        return;
    }

    aiReviewPending.add(reviewKey);
    if (status) status.textContent = "Connecting to the AI explanation service. This may take a little while if the server is waking up.";

    try {
        const response = await fetch(AI_EXPLAIN_API, {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify({
                question: String(questionText),
                options,
                passage: getReviewPassage(q),
                instruction: String(q.instruction || q.sectionInstruction || ""),
                subject: String(q.subject || subject || ""),
                candidateAnswer: normalizeCorrectionLetter((userAnswers[subject] || {})[questionIndex]) || null,
                databaseAnswer: getCorrectionAnswer(q) || null,
                year: q.year || null,
                source: q.source || q.provider || null,
                topic: q.topic || q.metadata?.topic || null,
                questionNumber: q.questionNumber || questionIndex + 1,
                imageUrl: q.imageUrl || q.image_url || q.image || q.questionImage || q.question_image || null,
                hasImage: Boolean(q.imageUrl || q.image_url || q.image || q.questionImage || q.question_image)
            })
        });

        let data = {};
        try { data = await response.json(); } catch (_) {}
        if (!response.ok || !data.success) {
            throw new Error(data.error || ("AI service returned HTTP " + response.status));
        }

        if (queueKey && typeof window.updateQuestionReviewInQueue === "function") {
            await window.updateQuestionReviewInQueue(queueKey, {
                aiAnswer: normalizeCorrectionLetter(data.answer) || null,
                explanation: data.explanation || "",
                confidence: data.confidence ?? null,
                provider: data.provider || "",
                model: data.model || "",
                aiReviewStatus: data.reviewStatus || (data.needsReview ? "pending" : "analysed"),
                reason: data.reviewPayload?.reason || data.reason || "STUDENT_SUBMITTED",
                reviewPayload: data.reviewPayload || null,
                aiReviewedAt: Date.now()
            });
        }
        aiReviewCache.set(reviewKey, data);
        displayAIReview(data, reviewKey);
    } catch (error) {
        console.error("AI correction review failed:", error);
        if (queueKey && typeof window.updateQuestionReviewInQueue === "function") {
            try {
                await window.updateQuestionReviewInQueue(queueKey, {
                    aiReviewStatus: "unavailable", aiError: error.message || "Network error",
                    reason: "STUDENT_SUBMITTED_AI_UNAVAILABLE", aiReviewedAt: Date.now()
                });
            } catch (queueError) { console.error("Could not update admin review record:", queueError); }
        }
        if (reviewKey === currentSubject + ":" + currentQIndex && status) {
            status.textContent = "Your question has been submitted to the administrator. AI analysis could not be completed: " + (error.message || "Network error") + ".";
        }
    } finally {
        aiReviewPending.delete(reviewKey);

    }
}

window.submitCurrentQuestionForReview = async () => {
    const q = (examData[currentSubject] || [])[currentQIndex];
    if (!q) return;
    const reviewKey = currentSubject + ":" + currentQIndex;
    const button = document.getElementById("submit-question-review");
    const status = document.getElementById("ai-review-status");
    if (aiReviewPending.has(reviewKey)) return;
    if (button) button.disabled = true;
    if (status) status.textContent = "Submitting this question to the administrator review queue...";
    const questionText = String(q.question || q.text || q.q_text || q.question_text || "");
    const options = getCorrectionOptions(q).map((value,index)=>({label:optionKeys[index],text:String(value??"")}));
    try {
        const result = JSON.parse(sessionStorage.getItem("examResult") || "{}");
        const queueKey = await window.saveQuestionReviewToQueue({
            question: questionText, options, passage: getReviewPassage(q),
            instruction: String(q.instruction || q.sectionInstruction || ""),
            subject: String(q.subject || currentSubject || ""), questionIndex: currentQIndex,
            exam: result.exam || "JAMB",
            candidateAnswer: normalizeCorrectionLetter((userAnswers[currentSubject] || {})[currentQIndex]) || null,
            databaseAnswer: getCorrectionAnswer(q) || null,
            aiAnswer: null, explanation: "",
            imageUrl: q.imageUrl || q.image_url || q.image || q.questionImage || q.question_image || null,
            hasImage: Boolean(q.imageUrl || q.image_url || q.image || q.questionImage || q.question_image),
            reason: "STUDENT_SUBMITTED", reviewSource: "student_submitted_question", aiReviewStatus: "queued"
        });
        if (status) status.textContent = "Submitted successfully. The administrator can now see this question. Jarvis AI is analysing it...";
        if (aiReviewCache.has(reviewKey)) {
            const cached = aiReviewCache.get(reviewKey);
            await window.updateQuestionReviewInQueue(queueKey, {
                aiAnswer: normalizeCorrectionLetter(cached.answer) || null,
                explanation: cached.explanation || "", confidence: cached.confidence ?? null,
                provider: cached.provider || "", model: cached.model || "",
                aiReviewStatus: "analysed", aiReviewedAt: Date.now()
            });
            displayAIReview(cached, reviewKey);
        } else {
            await requestAIReview(q, currentSubject, currentQIndex, queueKey);
        }
    } catch (error) {
        console.error("Student question submission failed:", error);
        if (status) status.textContent = "Could not submit this question to the administrator: " + (error.message || "Please sign in again and retry.");
    } finally { if (button) button.disabled = false; }
};

function renderGrid() {
    const qList = examData[currentSubject] || [];
    const subAnswers = userAnswers[currentSubject] || {};
    const grid = document.getElementById('num-grid');

    grid.innerHTML = qList.map((q, i) => {
        const userPick = normalizeCorrectionLetter(subAnswers[i]);
        const correctPick = getCorrectionAnswer(q);
        let statusClass = "grid-omitted";

        if (userPick && correctPick) {
            statusClass = userPick === correctPick ? "grid-correct" : "grid-wrong";
        }

        const isCurrent = (i === currentQIndex) ? "current" : "";

        return `<div class="num-box ${statusClass} ${isCurrent}" onclick="jumpTo(${i})">${i + 1}</div>`;
    }).join('');
}

window.nextQuestion = () => { 
    if (currentQIndex < (examData[currentSubject] || []).length - 1) { 
        currentQIndex++; 
        updateUI(); 
    } 
};

window.prevQuestion = () => { 
    if (currentQIndex > 0) { 
        currentQIndex--; 
        updateUI(); 
    } 
};

window.jumpTo = (i) => { 
    currentQIndex = i; 
    updateUI(); 
};

window.switchSubject = (sub) => { 
    currentSubject = sub; 
    currentQIndex = 0; 
    renderSubjectTabs(Object.keys(examData)); 
    updateUI(); 
};

/* Calculator Utilities */
let cV = "";
window.toggleCalc = () => { const c = document.getElementById('calc-overlay'); c.style.display = (c.style.display === 'flex') ? 'none' : 'flex'; };
window.pC = (v) => { cV += v; document.getElementById('cD').innerText = cV; };
window.cC = () => { cV = ""; document.getElementById('cD').innerText = "0"; };
window.dC = () => { cV = cV.slice(0, -1); document.getElementById('cD').innerText = cV || "0"; };
window.sC = () => { 
    try { 
        cV = eval(cV.replace(/×/g, '*').replace(/÷/g, '/')).toString(); 
        document.getElementById('cD').innerText = cV; 
    } catch(err) { 
        cC(); 
    } 
};
</script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>

<script type="module">
import { initializeApp, getApp, getApps } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
import { getDatabase, ref, push, set, update } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-database.js";

const firebaseConfig = {
    apiKey: "AIzaSyA0bM6pk1T1peGSS7quvFPEMOMuplnNRNM",
    authDomain: "waec2026jamb2027.firebaseapp.com",
    databaseURL: "https://waec2026jamb2027-default-rtdb.firebaseio.com",
    projectId: "waec2026jamb2027"
};
const app = getApps().length ? getApp() : initializeApp(firebaseConfig);
const auth = getAuth(app);
const database = getDatabase(app);

window.updateQuestionReviewInQueue = async (key, patch) => {
    if (!key) throw new Error("Missing administrator review record key.");
    await update(ref(database, "aiQuestionReviews/" + key), patch);
};
window.saveQuestionReviewToQueue = async (review) => {
    const user = await new Promise(resolve => {
        const unsubscribe = onAuthStateChanged(auth, currentUser => {
            unsubscribe();
            resolve(currentUser);
        });
    });
    if (!user) throw new Error("Please sign in again before submitting a question for administrator review.");
    const result = JSON.parse(sessionStorage.getItem("examResult") || "{}");
    const record = {
        ...review,
        status: "pending",
        createdAt: Date.now(),
        candidateUid: user.uid,
        candidateName: user.displayName || result.name || "Candidate",
        exam: review.exam || result.exam || "JAMB"
    };
    const reviewRef = push(ref(database, "aiQuestionReviews"));
    await set(reviewRef, record);
    return reviewRef.key;
};
</script>

</body>
</html>
