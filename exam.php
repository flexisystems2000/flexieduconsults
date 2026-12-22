<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" sizes="32x32" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
    <link rel="icon" type="image/png" sizes="16x16" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
    <link rel="apple-touch-icon" sizes="180x180" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Flexi CBT | Simulator</title>
    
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
        }

        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; font-family: Arial, Helvetica, sans-serif; }
        body { margin: 0; display: none; background: #ffffff; overflow-x: hidden; }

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
            background: var(--j-green); 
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
        #timer { font-size: 1.2rem; font-weight: bold; min-width: 80px; text-align: right; }
        .calc-icon { width: 26px; height: 26px; cursor: pointer; filter: invert(1); }

        /* HORIZONTAL BEAKER PROGRESS */
        .beaker-wrap { width: 80px; height: 12px; display: flex; align-items: center; justify-content: flex-start; }
        .beaker-dot { width: 10px; height: 10px; background: #ff0000; border-radius: 50%; z-index: 2; }
        .beaker-liquid { height: 3px; background: #ff0000; transition: width 1s linear; margin-left: -2px; border-radius: 0 5px 5px 0; }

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
        .subject-tab.active { color: var(--j-red); border-color: var(--j-red); font-weight: bold; background: #fff5f5; }

        /* MAIN SCROLL AREA */
        .main-scroll { 
            padding: 20px; 
            background: #fff;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 8px 8px;
        }
        .q-text { font-size: 1.1rem; line-height: 1.5; margin-bottom: 25px; font-weight: 500; min-height: 60px; color: #333; }
        .question-image-wrap { display: none; margin: 0 0 22px; text-align: center; }
        .question-image { display: block; max-width: 100%; max-height: 420px; width: auto; height: auto; margin: 0 auto; object-fit: contain; border: 1px solid #e5e7eb; border-radius: 8px; background: #f8fafc; }
        .question-image-note { margin: 8px 0 0; color: #777; font-size: 0.75rem; }
        .passage-link-wrap { margin: -12px 0 20px; }
        .passage-link { appearance: none; border: 0; padding: 0; margin: 0; background: transparent; color: #0645ad; font-size: 0.95rem; font-weight: 600; text-decoration: underline; text-underline-offset: 3px; cursor: pointer; }
        .passage-link:focus-visible { outline: 2px solid #2563eb; outline-offset: 3px; border-radius: 2px; }
        .options-unavailable { margin: 12px 0; padding: 12px; color: #8a4b08; background: #fff7ed; border: 1px solid #fed7aa; border-radius: 8px; font-size: 0.9rem; }
        #passage-overlay { display: none; position: fixed; inset: 0; z-index: 1200; padding: 18px; background: rgba(0,0,0,0.72); align-items: center; justify-content: center; }
        #passage-overlay.is-open { display: flex; }
        .passage-card { width: 100%; max-width: 680px; max-height: 85vh; display: flex; flex-direction: column; overflow: hidden; background: #fff; border-radius: 14px; box-shadow: 0 18px 55px rgba(0,0,0,0.3); }
        .passage-card-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 18px; color: #fff; background: var(--blue); }
        .passage-card-header h2 { margin: 0; font-size: 1rem; }
        .passage-close { border: 0; background: transparent; color: #fff; font-size: 1.7rem; line-height: 1; cursor: pointer; padding: 2px 6px; }
        #passage-content { overflow-y: auto; padding: 20px; color: #263238; font-size: 1rem; line-height: 1.75; white-space: pre-wrap; overflow-wrap: anywhere; }
        @media (max-width: 480px) { #passage-overlay { padding: 10px; } .passage-card { max-height: 90vh; } #passage-content { padding: 16px; font-size: 0.95rem; } }
        
        .opt-row { display: flex; align-items: center; padding: 14px 0; cursor: pointer; border-bottom: 1px solid #f2f2f2; }
        .custom-radio { width: 22px; height: 22px; border: 2px solid #555; border-radius: 50%; margin-right: 12px; position: relative; flex-shrink: 0; }
        .custom-radio.checked { border-color: #007bff; }
        .custom-radio.checked::after { content: ""; width: 12px; height: 12px; background: #007bff; border-radius: 50%; position: absolute; top: 3px; left: 3px; }

        /* NAVIGATION BUTTONS */
        .action-area { margin-top: 30px; display: flex; flex-direction: column; gap: 10px; }
        .nav-pills { display: flex; justify-content: space-between; gap: 10px; }
        .btn-pill { flex: 1; padding: 14px; border-radius: 8px; border: none; color: #fff; font-weight: bold; font-size: 0.9rem; cursor: pointer; }
        .btn-prev { background: #666; }
        .btn-next { background: var(--j-green); }
        .btn-submit { background: var(--j-red); width: 100%; margin-top: 5px; }

        /* GRID MAP */
        .grid-container { margin-top: 30px; padding-top: 20px; border-top: 2px solid #eee; }
        .num-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; }
        .num-box { aspect-ratio: 1; display: flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 1rem; font-weight: bold; color: #fff; cursor: pointer; transition: 0.2s; }
        .num-box.untouched { background: #ddd; color: #777; }
        .num-box.answered { background: var(--j-green); }
        .num-box.current { border: 3px solid #000; box-shadow: 0 0 5px rgba(0,0,0,0.2); }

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
        #ai-marking-overlay{display:none;position:fixed;inset:0;z-index:3000;background:rgba(3,18,32,.88);align-items:center;justify-content:center;padding:20px}
        #ai-marking-overlay.is-open{display:flex}
        .ai-marking-card{width:100%;max-width:390px;padding:24px;border-radius:16px;background:#fff;text-align:center;box-shadow:0 18px 60px rgba(0,0,0,.28)}
        .ai-marking-card h2{margin:0 0 10px;color:var(--blue);font-size:1.15rem}
        .ai-marking-card p{color:#475569;line-height:1.5;font-size:.92rem}
        .ai-marking-progress{width:100%;height:10px;margin:12px 0;accent-color:var(--green)}
        .ai-marking-count{color:#64748b;font-size:.8rem}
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
        <div class="h-left">Flexi CBT<br><span id="display-name">...</span></div>
        <div class="h-right">
            <div class="beaker-wrap">
                <div class="beaker-dot"></div>
                <div id="beaker-liquid" class="beaker-liquid"></div>
            </div>
            <div id="timer">0:00:00</div>
            <img src="https://i.postimg.cc/3rk3rtb6/Background-Eraser-20260213-084152616.png" class="calc-icon" onclick="toggleCalc()">
        </div>
    </header>

    <div id="subject-tabs-container" class="subject-nav"></div>

    <main class="main-scroll">
        <div id="question-area">
            <div class="q-text"><span id="q-idx">1.</span> <span id="q-text">Loading questions...</span></div>
            <div id="question-image-wrap" class="question-image-wrap" aria-live="polite"></div>
            <div id="options-list"></div>
        </div>

        <div class="action-area">
            <div class="nav-pills">
                <button class="btn-pill btn-prev" onclick="prevQuestion()">PREVIOUS</button>
                <button class="btn-pill btn-next" onclick="nextQuestion()">NEXT</button>
            </div>
            <button class="btn-pill btn-submit" onclick="submitExam()">FINISH & SUBMIT</button>
        </div>

        <div class="grid-container">
            <p style="font-weight: bold; font-size: 0.7rem; color: #999; margin-bottom: 12px; text-transform: uppercase;">Question Map</p>
            <div id="num-grid" class="num-grid"></div>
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

<div id="passage-overlay" onclick="if(event.target === this) closePassage()" aria-hidden="true">
    <section class="passage-card" role="dialog" aria-modal="true" aria-labelledby="passage-title">
        <header class="passage-card-header">
            <h2 id="passage-title">Comprehension Passage</h2>
            <button type="button" class="passage-close" onclick="closePassage()" aria-label="Close passage">&times;</button>
        </header>
        <div id="passage-content"></div>
    </section>
</div>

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

<script type="module">
window.addEventListener('error', (event) => {
    console.error("🔴 Global Error Caught:", event.message, "at", event.filename, ":", event.lineno);
});

window.addEventListener('unhandledrejection', (event) => {
    console.error("🔴 Unhandled Promise Rejection:", event.reason);
});

import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";
import { getDatabase, ref, push, set } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-database.js";
  
const RENDER_SERVER_URL = "https://jamb-questions-server.onrender.com"; 

const firebaseConfig = {
    apiKey: "AIzaSyA0bM6pk1T1peGSS7quvFPEMOMuplnNRNM",
    authDomain: "waec2026jamb2027.firebaseapp.com",
    databaseURL: "https://waec2026jamb2027-default-rtdb.firebaseio.com",
    projectId: "waec2026jamb2027",
};
  
let app, auth, database;

try {
    app = initializeApp(firebaseConfig);
    auth = getAuth(app);
    database = getDatabase(app);
    console.log("🟢 Firebase initialized successfully.");
} catch (err) {
    console.error("🔴 Firebase Initialization Error:", err);
}

let examData = {}, userAnswers = {}, visitedQuestions = {};
let currentSubject = "", currentQIndex = 0;
let displaySubjectMap = {}; // Maps SLUG or key to UI label
let timerInterval; 
const totalDuration = (localStorage.getItem("examMode") === "Full" ? 120 : 50) * 60;
let timeLeft = totalDuration;

// 1. JAMB subject identifiers (StarHub primary, MyQuest fallback, then Flexi bank).
const SUBJECT_SLUG_MAP = {
    "Fine Art": "Fine Art",
    "Yoruba": "Yoruba",
    "Physics": "Physics",
    "Economics": "Economics",
    "Biology": "Biology",
    "Literature in English": "Literature in English",
    "Commerce": "Commerce",
    "Mathematics": "Mathematics",
    "Use of English": "english-language",
    "Government": "Government",
    "Accounting": "Accounting",
    "Christian Religious Knowledge": "Christian Religious Knowledge",
    "Computer Studies": "Computer Studies",
    "Arabic Studies": "Arabic Studies",
    "Chemistry": "Chemistry"
};

// 2. WAEC subject identifiers (StarHub primary, ALOC fallback).
const WAEC_SLUG_MAP = {
    "English Language": "english",
    "Use of English": "english",
    "Mathematics": "mathematics",
    "Civic Education": "civiledu",
    "Biology": "biology",
    "Chemistry": "chemistry",
    "Physics": "physics",
    "Economics": "economics",
    "Government": "government",
    "Commerce": "commerce",
    "Financial Accounting": "accounting",
    "Accounting": "accounting",
    "Literature in English": "englishlit",
    "Geography": "geography",
    "Christian Religious Knowledge (CRK)": "crk",
    "Christian Religious Knowledge": "crk",
    "Islamic Religious Knowledge (IRK)": "irk",
    "Insurance": "insurance",
    "History": "history"
};

// 3. Post-UTME subject identifiers (StarHub primary, ALOC fallback).
const POSTUTME_SLUG_MAP = {
    "English Language": "english",
    "Financial Accounting": "accounting",
    "Literature in English": "englishlit",
    "Christian Religious Knowledge": "crk",
    "Christian Religious Knowledge (CRK)": "crk",
    "Islamic Religious Knowledge": "irk",
    "Islamic Religious Knowledge (IRK)": "irk",
    "Civic Education": "civiledu",
    "Current Affairs": "currentaffairs"
};


onAuthStateChanged(auth, (user) => {
    if (user) {
        console.log("🟢 User Authenticated:", user.uid);
        document.body.style.display = "block";
        document.getElementById('display-name').innerText = user.displayName || "Candidate";
        document.getElementById('current-year').textContent = new Date().getFullYear();
        startEngine().catch(err => console.error("🔴 Error starting exam engine:", err));
    } else { 
        console.warn("⚠️ No user session found. Redirecting to login...");
        window.location.href = "login.php"; 
    }
});

function normalizeSubjectLabel(value) {
    return String(value || "").toLowerCase().replace(/[^a-z0-9]/g, "");
}

const CANONICAL_SUBJECT_LABELS = {
    mathematics: "Mathematics", maths: "Mathematics", math: "Mathematics",
    biology: "Biology", civiceducation: "Civic Education",
    useofenglish: "Use of English", english: "Use of English",
    englishlanguage: "English Language", chemistry: "Chemistry",
    physics: "Physics", economics: "Economics", government: "Government",
    commerce: "Commerce", accounting: "Accounting", financialaccounting: "Financial Accounting",
    geography: "Geography", literatureinenglish: "Literature in English",
    christianreligiousknowledge: "Christian Religious Knowledge",
    christianreligiousstudies: "Christian Religious Studies",
    arabic: "Arabic Studies", arabicstudies: "Arabic Studies",
    yoruba: "Yoruba", fineart: "Fine Art", computerstudies: "Computer Studies"
};

function resolveSubjectLabel(subjectKey, storedLabel) {
    const key = normalizeSubjectLabel(subjectKey);
    const canonical = CANONICAL_SUBJECT_LABELS[key];
    const stored = String(storedLabel || "").trim();
    if (canonical && stored && normalizeSubjectLabel(stored) !== normalizeSubjectLabel(canonical)) {
        console.warn("Ignoring stale subject label:", { subjectKey, storedLabel: stored, expected: canonical });
        return canonical;
    }
    return stored || canonical || subjectKey;
}

async function startEngine() {
    const rawSubjects = JSON.parse(localStorage.getItem("userSubjectKeys")) || ["Use of English"];
    const subjectLabels = JSON.parse(localStorage.getItem("userSubjectLabels")) || [];
    const subjects = [];

    // Pair subject keys with their original labels before deduplicating cached keys.
    rawSubjects.forEach((sub, originalIndex) => {
        if (!subjects.includes(sub)) subjects.push(sub);
        if (displaySubjectMap[sub] === undefined) {
            displaySubjectMap[sub] = resolveSubjectLabel(sub, subjectLabels[originalIndex]);
        }
        userAnswers[sub] = {};
        visitedQuestions[sub] = new Set();
    });

    currentSubject = subjects[0];

    // Show all tabs immediately
    renderSubjectTabs(subjects);

    console.log("📡 Sending the complete subject list to PHP for parallel loading...", subjects);

    try {
        examData = await fetchAllSubjectsFromProxy(subjects);
    } catch (error) {
        console.error("🔴 PHP batch question loading failed:", error);
        showSubjectMessage("Questions could not be loaded. Please refresh and try again.");
        return;
    }

    subjects.forEach(sub => {
        if (!Array.isArray(examData[sub])) examData[sub] = [];
        console.log(`🟢 PHP finished ${sub}: ${examData[sub].length} questions.`);
    });

    if (!examData[currentSubject] || examData[currentSubject].length === 0) {
        showSubjectMessage(`No verified questions are currently available for ${displaySubjectMap[currentSubject] || currentSubject}. Try another subject or year.`);
        return;
    }

    // PHP has already fetched, normalized, assembled and deduplicated every subject.
    runTimer();
    updateUI();
    renderSubjectTabs(subjects);
    console.log("🟢 Complete exam dataset received. Exam Started.");
}

function getRandomYear() {
    const validYears = ["2025", "2024", "2023", "2022", "2021", "2020", "2019", "2018", "2017", "2016"];
    const randomIndex = Math.floor(Math.random() * validYears.length);
    return validYears[randomIndex];
}

// All question retrieval, source merging, normalization and deduplication are handled by PHP.
// PHP owns the complete question-loading workflow. One request carries every subject.
async function fetchAllSubjectsFromProxy(subjects) {
    const examType = (localStorage.getItem("selectedExamType") || "JAMB").toUpperCase();
    const response = await fetch("/exam-batch.php", {
        method: "POST",
        headers: { "Content-Type": "application/json", "Accept": "application/json" },
        body: JSON.stringify({ subjects, examType })
    });

    const payload = await response.json();
    if (!response.ok || !payload.success || !payload.data || typeof payload.data !== "object") {
        throw new Error(payload.error || "PHP batch question assembly failed (HTTP " + response.status + ")");
    }

    console.info("🟢 PHP returned the complete exam dataset:", payload.counts || {});
    return payload.data;
}

// Browser-side image cache: downloaded question images remain available on this device
// when the candidate later revisits the exam without an internet connection.
const QUESTION_IMAGE_DB = 'flexi-cbt-question-images-v1';
const QUESTION_IMAGE_STORE = 'images';
let activeQuestionImageObjectUrl = null;

function openQuestionImageDB() {
    return new Promise((resolve, reject) => {
        if (!('indexedDB' in window)) return reject(new Error('IndexedDB unavailable'));
        const request = indexedDB.open(QUESTION_IMAGE_DB, 1);
        request.onupgradeneeded = () => {
            const db = request.result;
            if (!db.objectStoreNames.contains(QUESTION_IMAGE_STORE)) {
                db.createObjectStore(QUESTION_IMAGE_STORE);
            }
        };
        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error || new Error('Image cache could not open'));
    });
}

async function getCachedQuestionImage(url) {
    const db = await openQuestionImageDB();
    return new Promise((resolve, reject) => {
        const request = db.transaction(QUESTION_IMAGE_STORE, 'readonly')
            .objectStore(QUESTION_IMAGE_STORE).get(url);
        request.onsuccess = () => { db.close(); resolve(request.result || null); };
        request.onerror = () => { db.close(); reject(request.error); };
    });
}

async function cacheQuestionImage(url) {
    if (!url || !navigator.onLine) return;
    try {
        const response = await fetch(url, { mode: 'cors', credentials: 'omit', cache: 'force-cache' });
        if (!response.ok) throw new Error(`Image request failed: ${response.status}`);
        const blob = await response.blob();
        if (!blob.type.startsWith('image/')) return;
        const db = await openQuestionImageDB();
        await new Promise((resolve, reject) => {
            const tx = db.transaction(QUESTION_IMAGE_STORE, 'readwrite');
            tx.objectStore(QUESTION_IMAGE_STORE).put(blob, url);
            tx.oncomplete = resolve;
            tx.onerror = () => reject(tx.error);
            tx.onabort = () => reject(tx.error || new Error('Image cache write aborted'));
        });
        db.close();
    } catch (error) {
        // Keep the online image URL usable even if the remote host disallows CORS caching.
        console.warn('Question image could not be saved for offline use:', url, error);
    }
}

async function precacheQuestionImages(questions) {
    const urls = [...new Set((questions || []).map(q => q.imageUrl).filter(Boolean))];
    // Small batches avoid opening too many simultaneous image requests on mobile data.
    for (let i = 0; i < urls.length; i += 4) {
        await Promise.allSettled(urls.slice(i, i + 4).map(cacheQuestionImage));
    }
}

function normalizeOptionText(value) {
    if (value === null || value === undefined) return '';
    if (typeof value === 'object') return String(value.text ?? value.option ?? value.value ?? value.label ?? value.answer ?? '').trim();
    return String(value).trim();
}

function readOptionSet(question) {
    // Some providers send an empty "options" field alongside a populated
    // "option" field. Do not let the empty field hide the real choices.
    const sources = [
        question.options,
        question.option,
        question.choices,
        question.answer_options,
        question.answerOptions
    ];
    for (let source of sources) {
        if (typeof source === 'string') {
            const raw = source.trim();
            if (raw.startsWith('{') || raw.startsWith('[')) {
                try { source = JSON.parse(raw); } catch (_) { continue; }
            } else {
                continue;
            }
        }
        let values = [];
        if (Array.isArray(source)) {
            values = source.map(normalizeOptionText);
        } else if (source && typeof source === 'object') {
            const nested = source.options || source.option || source.choices;
            if (nested && nested !== source) {
                source = nested;
                if (Array.isArray(source)) values = source.map(normalizeOptionText);
            }
            if (!values.length && source && typeof source === 'object') {
                values = ['A', 'B', 'C', 'D'].map(letter =>
                    normalizeOptionText(source[letter] ?? source[letter.toLowerCase()] ??
                        source['option' + letter] ?? source['option_' + letter.toLowerCase()])
                );
            }
        }
        if (values.some(Boolean)) return values.slice(0, 4);
    }

    const directValues = ['A', 'B', 'C', 'D'].map((letter, index) =>
        normalizeOptionText(question['option' + (index + 1)] ??
            question['option_' + letter.toLowerCase()] ??
            question['choice_' + letter.toLowerCase()] ??
            question['answer_' + letter.toLowerCase()])
    );
    // Preserve letter positions for incomplete records; never invent choices.
    return directValues.slice(0, 4);
}

// Some question-bank records put the passage and the actual question in one
// text field instead of supplying a separate passage property. Split that
// known "Read the passage..." format so the exam can show a passage button.
function splitInlinePassageQuestion(rawText, rawInstruction = "") {
    const text = String(rawText || "").trim();
    if (!text) return { question: text, passage: null, kind: "" };

    const prefixMatch = text.match(/^\s*(read\s+the\s+passage\s+and\s+answer\s+the\s+question|read\s+the\s+following\s+passage\s+and\s+answer|study\s+the\s+passage\s+and\s+answer)\s*[:.\-]?\s*/i);
    const instruction = String(rawInstruction || "");
    const clozePrefix = /cloze|fill\s+(?:in|the)\s+(?:the\s+)?gaps?|fill\s+in\s+the\s+blanks?/i.test(instruction + " " + text.slice(0, 100));
    const kind = clozePrefix ? "cloze" : (prefixMatch ? "comprehension" : "");

    if (!prefixMatch) return { question: text, passage: null, kind };

    const bodyStart = prefixMatch[0].length;
    const body = text.slice(bodyStart).trim();
    // The final interrogative sentence is the question; preceding text is
    // the passage. This keeps each question's shared passage text identical.
    const questionMatch = body.match(/(?:^|\s)((?:what|which|who|whom|whose|where|when|why|how|according\s+to|from\s+the\s+passage|it\s+can\s+be\s+inferred|the\s+passage\s+suggests)\b[^?]*\?)\s*$/i);
    if (!questionMatch || questionMatch.index === undefined) {
        return { question: text, passage: null, kind };
    }

    const questionStart = questionMatch.index + (questionMatch[0].length - questionMatch[1].length);
    const passage = body.slice(0, questionStart).trim();
    const question = body.slice(questionStart).trim();
    if (!passage || !question) return { question: text, passage: null, kind };
    return { question, passage, kind: "comprehension" };
}

function normalizeQuestions(rawQuestions) {
    const normalized = rawQuestions.map(q => {
        const optionsArr = readOptionSet(q);
        let answerKey = (q.correctAnswer || q.correct_answer || q.answer || q.correctOption || q.correct_option || q.answerKey || q.answer_key || q.solution || "A").toString().trim().toUpperCase();
        if (answerKey.length > 1) answerKey = answerKey.charAt(0);
        const rawQuestion = q.question || q.text || q.q_text || q.question_text || q.section || "No question text provided.";
        const inline = splitInlinePassageQuestion(rawQuestion, q.instruction || q.sectionInstruction || q.metadata?.instruction || "");
        const sectionText = String(q.section || q.sectionPassage || "").trim();
        const explicitPassage = q.passage || q.comprehension || q.comprehensionPassage || q.comprehension_passage || q.passageText || q.passage_text || q.sectionPassage || q.metadata?.passage || (sectionText.length > 100 ? sectionText : null);
        const passage = explicitPassage || inline.passage || null;
        const subtopic = q.subtopic || q.metadata?.subtopic || "";
        const topic = q.topic || q.topicName || q.metadata?.topic || q.sectionType || (/cloze/i.test(String(subtopic)) ? "comprehension" : inline.kind) || "";
        return {
            ...q,
            question: inline.passage ? inline.question : rawQuestion,
            topic,
            subtopic,
            passage,
            instruction: q.instruction || q.sectionInstruction || q.metadata?.instruction || null,
            hasPassage: Boolean(q.hasPassage === true || q.has_passage === true || passage),
            metadata: q.metadata && typeof q.metadata === "object" ? q.metadata : {},
            options: optionsArr,
            answer: answerKey,
            imageUrl: q.imageUrl || q.image_url || q.image || q.questionImage || q.question_image || null,
            questionNumber: q.questionNumber ?? q.question_number ?? q.number ?? null,
            explanation: q.explanation || q.solution_text || ''
        };
    });
    precacheQuestionImages(normalized);
    return normalized;
}

function generatePlaceholders(sub, yr) {
    console.warn(`No real questions available for ${sub} (${yr}); placeholder questions are disabled.`);
    return [];
}

function renderSubjectTabs(subjects) {
    const container = document.getElementById('subject-tabs-container');
    container.innerHTML = subjects.map(sub => `
        <div class="subject-tab ${sub === currentSubject ? 'active' : ''}" onclick="switchSubject('${sub}')">${displaySubjectMap[sub] || sub}</div>
    `).join('');
}

function updateUI() {
    renderSubjectTabs(Object.keys(displaySubjectMap));
    visitedQuestions[currentSubject]?.add(currentQIndex);
    renderQuestion();
    renderGrid();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function formatMathText(text) {
    if (!text) return "";

    // If already wrapped in LaTeX delimiters ($ or \(), don't touch it
    if (text.includes('$') || text.includes('\\(')) {
        return text;
    }

    // 1. Matches base term followed by ^ or _ with parenthesized content: 4^(x - 1) -> $4^{x - 1}$
    text = text.replace(/([a-zA-Z0-9\)]+)([\^_])\(([^)]+)\)/g, (match, base, op, inner) => {
        return `$${base}${op}{${inner.trim()}}$`;
    });

    // 2. Matches base term followed by ^ or _ with plain unparenthesized content: 4^x or 71_10
    text = text.replace(/([a-zA-Z0-9\)]+)([\^_])([a-zA-Z0-9\+\-]+)/g, (match, base, op, val) => {
        return `$${base}${op}{${val}}$`;
    });

    return text;
}

function renderQuestion() {
    const qList = examData[currentSubject];
    if (!qList || qList.length === 0) return;

    const q = qList[currentQIndex];
    document.getElementById('q-idx').innerText = `${currentQIndex + 1}.`;
    
    // Pass question text through formatMathText before injecting
    document.getElementById('q-text').innerHTML = formatMathText(q.question);

    // Only explicitly tagged JAMB comprehension records with a passage may
    // display the passage link. Other subjects and novel/chapter section labels
    // must never be interpreted as reading passages.
    const questionTopic = String(q.topic || q.metadata?.topic || (q.hasPassage ? "comprehension" : ""))
        .toLowerCase().replace(/[_\s]+/g, "-").trim();
    const normalizedCurrentSubject = String(currentSubject || "").toLowerCase().replace(/[^a-z]/g, "");
    const isEnglishSubject = ["useofenglish", "english", "englishlanguage"].includes(normalizedCurrentSubject);
    const isPassageQuestion =
        isEnglishSubject &&
        (questionTopic === "comprehension" ||
         questionTopic.startsWith("comprehension-") ||
         questionTopic.includes("cloze")) &&
        Boolean(q.passage || q.comprehension || q.comprehensionPassage ||
            q.comprehension_passage || q.passageText || q.passage_text ||
            q.sectionPassage || q.metadata?.passage);
    const passageText = isPassageQuestion ? String(
        q.passage || q.comprehension || q.comprehensionPassage ||
        q.comprehension_passage || q.passageText || q.passage_text ||
        q.sectionPassage || q.metadata?.passage || ""
    ).trim() : "";
    const passageLinkId = "passage-link-wrap";
    let passageLink = document.getElementById(passageLinkId);
    if (!passageLink) {
        passageLink = document.createElement("div");
        passageLink.id = passageLinkId;
        passageLink.className = "passage-link-wrap";
        const questionImageWrap = document.getElementById("question-image-wrap");
        // q-text is inside .q-text, while question-image-wrap is its sibling
        // under #question-area. insertBefore must be called on their shared parent.
        questionImageWrap.parentElement.insertBefore(passageLink, questionImageWrap);
    }
    passageLink.innerHTML = passageText
        ? '<button type="button" class="passage-link" onclick="openPassage()">View passage</button>'
        : "";
    window.currentComprehensionPassage = passageText;
    closePassage();

    // Render question diagrams/photos supplied by StarHub or the fallback providers.
    const imageWrap = document.getElementById('question-image-wrap');
    imageWrap.replaceChildren();
    if (activeQuestionImageObjectUrl) {
        URL.revokeObjectURL(activeQuestionImageObjectUrl);
        activeQuestionImageObjectUrl = null;
    }
    const imageUrl = q.imageUrl || q.image_url || q.image || null;
    if (imageUrl && /^https?:\/\//i.test(imageUrl)) {
        const image = document.createElement('img');
        image.className = 'question-image';
        image.alt = `Illustration for question ${q.questionNumber || currentQIndex + 1}`;
        image.loading = 'eager';
        imageWrap.appendChild(image);
        imageWrap.style.display = 'block';

        getCachedQuestionImage(imageUrl).then(cachedBlob => {
            if (cachedBlob) {
                activeQuestionImageObjectUrl = URL.createObjectURL(cachedBlob);
                image.src = activeQuestionImageObjectUrl;
            } else {
                image.src = imageUrl;
            }
        }).catch(() => { image.src = imageUrl; });
        cacheQuestionImage(imageUrl);
        image.onerror = () => {
            imageWrap.style.display = 'none';
            imageWrap.replaceChildren();
        };
    } else {
        imageWrap.style.display = 'none';
    }
    
    const letters = ['A','B','C','D'];
    const optionsArray = Array.isArray(q.options) ? q.options : [];
    const optionsList = document.getElementById('options-list');
    const visibleOptions = optionsArray.map((opt, i) => ({ opt, i })).filter(item => normalizeOptionText(item.opt));

    optionsList.innerHTML = visibleOptions.length
        ? visibleOptions.map(({opt, i}) => {
            const cleanOption = normalizeOptionText(opt).replace(/^\s*(?:\([A-D]\)|[A-D])\s*[.)\]:-]\s*/i, "");
            return `
                <div class="opt-row" onclick="selectOption('${letters[i]}')">
                    <div class="custom-radio ${userAnswers[currentSubject][currentQIndex] === letters[i] ? 'checked' : ''}"></div>
                    <span>${letters[i]}. ${formatMathText(cleanOption)}</span>
                </div>
            `;
        }).join('')
        : '<p class="options-unavailable">Answer options are not available for this question.</p>';

    // MathJax is optional; options and passage controls must render without it.
    if (window.MathJax && window.MathJax.typesetPromise) {
        window.MathJax.typesetPromise([
            document.getElementById('q-text'),
            optionsList
        ]).catch((err) => console.error("🔴 MathJax rendering error:", err));
    }
}

// Render passage markup safely. Some database passages store HTML entities
// such as &lt;br&gt; and &#91; as text; decode one layer, then whitelist only
// harmless formatting tags so paragraph breaks display without enabling scripts.
function renderSafePassage(target, rawPassage) {
    const decoder = document.createElement("textarea");
    decoder.innerHTML = String(rawPassage || "");
    const decoded = decoder.value;
    const parsed = new DOMParser().parseFromString(decoded, "text/html");
    const allowedTags = new Set(["BR", "P", "STRONG", "B", "EM", "I", "U", "SUB", "SUP"]);

    const copySafeNode = node => {
        if (node.nodeType === Node.TEXT_NODE) {
            return document.createTextNode(node.nodeValue || "");
        }
        if (node.nodeType !== Node.ELEMENT_NODE) return document.createDocumentFragment();

        if (!allowedTags.has(node.tagName)) {
            const fragment = document.createDocumentFragment();
            node.childNodes.forEach(child => fragment.appendChild(copySafeNode(child)));
            return fragment;
        }

        const safe = document.createElement(node.tagName.toLowerCase());
        node.childNodes.forEach(child => safe.appendChild(copySafeNode(child)));
        return safe;
    };

    target.replaceChildren();
    parsed.body.childNodes.forEach(node => target.appendChild(copySafeNode(node)));
}

window.openPassage = () => {
    const passage = String(window.currentComprehensionPassage || "").trim();
    if (!passage) return;
    const overlay = document.getElementById("passage-overlay");
    const content = document.getElementById("passage-content");
    renderSafePassage(content, passage);
    overlay.classList.add("is-open");
    overlay.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
    if (window.MathJax?.typesetPromise) {
        window.MathJax.typesetPromise([content]).catch(error =>
            console.error("Passage MathJax rendering error:", error)
        );
    }
};

window.closePassage = () => {
    const overlay = document.getElementById("passage-overlay");
    if (!overlay) return;
    overlay.classList.remove("is-open");
    overlay.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
};

document.addEventListener("keydown", event => {
    if (event.key === "Escape") window.closePassage();
});

function showSubjectMessage(message) {
    const questionText = document.getElementById('q-text');
    const optionsList = document.getElementById('options-list');
    const numGrid = document.getElementById('num-grid');
    const imageWrap = document.getElementById('question-image-wrap');
    if (questionText) questionText.textContent = message;
    if (optionsList) optionsList.innerHTML = '';
    if (numGrid) numGrid.innerHTML = '';
    if (imageWrap) { imageWrap.replaceChildren(); imageWrap.style.display = 'none'; }
    const passageLink = document.getElementById('passage-link-wrap');
    if (passageLink) passageLink.innerHTML = '';
    window.currentComprehensionPassage = '';
    closePassage();
}

function renderGrid() {
    const qList = examData[currentSubject] || [];
    const grid = document.getElementById('num-grid');
    grid.innerHTML = qList.map((_, i) => {
        let status = userAnswers[currentSubject][i] ? 'answered' : 'untouched';
        let current = i === currentQIndex ? 'current' : '';
        return `<div class="num-box ${status} ${current}" onclick="jumpTo(${i})">${i+1}</div>`;
    }).join('');
}

function runTimer() {
    const liquid = document.getElementById('beaker-liquid');
    const timerDiv = document.getElementById('timer');
    timerInterval = setInterval(() => {
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            submitExam(true); 
        }
        const h = Math.floor(timeLeft / 3600), m = Math.floor((timeLeft % 3600) / 60), s = timeLeft % 60;
        timerDiv.innerText = `${h}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
        if(liquid) liquid.style.width = `${(timeLeft / totalDuration) * 100}%`;
        timeLeft--;
    }, 1000);
}

window.nextQuestion = () => { if (currentQIndex < examData[currentSubject].length - 1) { currentQIndex++; updateUI(); } };
window.prevQuestion = () => { if (currentQIndex > 0) { currentQIndex--; updateUI(); } };
window.jumpTo = (i) => { currentQIndex = i; updateUI(); };
window.switchSubject = (sub) => {

    currentSubject = sub;
    currentQIndex = 0;

    renderSubjectTabs(
        [...new Set(JSON.parse(localStorage.getItem("userSubjectKeys")) || [])]
    );

    if (!Array.isArray(examData[sub])) {
        showSubjectMessage('Loading questions... Please wait.');
        return;
    }

    if (examData[sub].length === 0) {
        showSubjectMessage(`No verified questions are currently available for ${displaySubjectMap[sub] || sub}.`);
        return;
    }

    updateUI();
};
window.selectOption = (l) => { userAnswers[currentSubject][currentQIndex] = l; updateUI(); };

let examSubmissionInProgress = false;
function normalizeDatabaseAnswer(value, question) {
    if (value && typeof value === "object") value = value.answer ?? value.option ?? value.correctAnswer ?? value.correct_answer ?? value.value ?? "";
    const raw = String(value ?? "").trim();
    const match = raw.match(/^(?:OPTION\\s*)?([A-E])(?:[\\s.):\\-]|$)/i);
    if (match) return match[1].toUpperCase();
    const numeric = raw.match(/^([1-5])(?:\\.0)?$/);
    if (numeric) return ["A","B","C","D","E"][Number(numeric[1])-1];
    const options = Array.isArray(question?.options) ? question.options : [];
    const normalized = raw.replace(/^[A-E][.)\\s-]+/i, "").trim().toLowerCase();
    if (normalized) {
        const index = options.findIndex(option => String(option?.text ?? option ?? "").replace(/^[A-E][.)\\s-]+/i, "").trim().toLowerCase() === normalized);
        if (index >= 0 && index < 5) return ["A","B","C","D","E"][index];
    }
    return "";
}
window.submitExam=async(auto=false)=>{
    if(examSubmissionInProgress)return;
    if(!auto&&!confirm("Are you sure you want to submit your exam?"))return;
    examSubmissionInProgress=true;
    clearInterval(timerInterval);
    document.querySelectorAll(".btn-submit,.btn-prev,.btn-next,.subject-tab").forEach(button=>{button.disabled=true;button.style.opacity="0.65";button.style.pointerEvents="none";});
    try{
        let score=0,total=0;
        const subjectScores={};
        Object.keys(examData).forEach(subject=>{
            const questions=Array.isArray(examData[subject])?examData[subject]:[];
            let subjectCorrect=0;
            questions.forEach((question,index)=>{
                total++;
                const databaseAnswer=normalizeDatabaseAnswer(question.answer ?? question.correctAnswer ?? question.correct_answer ?? question.correctOption ?? question.correct_option ?? question.answerKey ?? question.answer_key,question);
                const candidateAnswer=normalizeDatabaseAnswer((userAnswers[subject]||{})[index],question);
                if(databaseAnswer && candidateAnswer===databaseAnswer) subjectCorrect++;
            });
            score+=subjectCorrect;
            subjectScores[displaySubjectMap[subject]||subject]={score:subjectCorrect,total:questions.length};
        });
        const percentage=total?Math.round(score/total*100):0;
        const scoreData={
            uid:auth?.currentUser?.uid||null,
            name:auth?.currentUser?.displayName||"Candidate",
            exam:localStorage.getItem("selectedExamType")||"JAMB",
            score,total,totalPresented:total,pendingReview:0,percentage,
            speedSec:total?Math.round((totalDuration-Math.max(timeLeft,0))/total):0,
            attemptId: (crypto.randomUUID ? crypto.randomUUID() : `attempt_${Date.now()}_${Math.random().toString(36).slice(2)}`),
            timestamp:Date.now(),subjectScores,answers:userAnswers,questions:examData,
            markingAuthority:"Question database",markingStatus:"complete"
        };
        sessionStorage.setItem("examResult",JSON.stringify(scoreData));
        sessionStorage.setItem("finalAnswers",JSON.stringify(userAnswers));
        sessionStorage.setItem("examQuestions",JSON.stringify(examData));
        sessionStorage.removeItem("aiMarkedAnswers");
        sessionStorage.removeItem("aiResolvedDetails");
        window.location.href="results.php";
    }catch(error){
        console.error("Database marking failed:",error);
        examSubmissionInProgress=false;
        document.querySelectorAll(".btn-submit,.btn-prev,.btn-next,.subject-tab").forEach(button=>{button.disabled=false;button.style.opacity="";button.style.pointerEvents="";});
        alert("Your exam could not be submitted. Your answers are still saved on this page. Please try again.");
    }
};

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
        console.error("🔴 Calculator Error:", err);
        cC(); 
    } 
};
</script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
