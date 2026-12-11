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
import { getDatabase, ref, push } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-database.js";
  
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

    console.log("📡 Loading first subject...");

    // Load ONLY the first subject
    examData[currentSubject] = await fetchQuestionsFromProxy(currentSubject);

    if (!examData[currentSubject] || examData[currentSubject].length === 0) {
        showSubjectMessage(`No verified questions are currently available for ${displaySubjectMap[currentSubject] || currentSubject}. Try another subject or year.`);
        return;
    }

    // Start the timed exam only after real questions have loaded.
    runTimer();
    updateUI();

    console.log("🟢 Exam Started.");

    // Load remaining subjects in background
    subjects.slice(1).forEach(async (sub) => {
        console.log(`📡 Background loading ${sub}...`);
        try {
            examData[sub] = await fetchQuestionsFromProxy(sub);
        } catch (error) {
            console.error(`🔴 Background question loading failed for ${sub}:`, error);
            examData[sub] = [];
        } finally {
            // A subject must never remain undefined after its background load settles.
            if (!Array.isArray(examData[sub])) examData[sub] = [];
            console.log(`🟢 ${sub} load finished (${examData[sub].length} questions).`);
            renderSubjectTabs(subjects);
            if (currentSubject === sub) {
                if (examData[sub].length) updateUI();
                else showSubjectMessage(`No verified questions are currently available for ${displaySubjectMap[sub] || sub}. Please try again later.`);
            }
        }
    });
}

function getRandomYear() {
    const validYears = ["2025", "2024", "2023", "2022", "2021", "2020", "2019", "2018", "2017", "2016"];
    const randomIndex = Math.floor(Math.random() * validYears.length);
    return validYears[randomIndex];
}

// HELPER FUNCTION: Fetch WAEC questions through Render Proxy
async function fetchWaecFromAloc(subjectKey) {
    const slug = WAEC_SLUG_MAP[subjectKey] || subjectKey.toLowerCase();

    try {
        console.log(`📡 Fetching WAEC questions from Proxy for [${slug}]...`);

        const { response, data: json } = await fetchJsonWithTimeout(`${RENDER_SERVER_URL}/api/waec-questions`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                subject: slug,
                count: 40,
                type: "wassce"
            })
        }, 12000);

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }


        if (
            json.success &&
            Array.isArray(json.data) &&
            json.data.length > 0
        ) {
            console.log(`🟢 Successfully retrieved ${json.data.length} WAEC questions for ${slug}.`);
            return normalizeQuestions(json.data);
        }

        console.warn(`⚠️ Proxy returned no questions for WAEC [${slug}].`, json);
        return null;

    } catch (err) {
        console.error(`🔴 WAEC Proxy Fetch Failed for ${slug}:`, err);
        return null;
    }
}

// HELPER FUNCTION: Fetch Post-UTME questions through Render Proxy
async function fetchPostUtmeFromAloc(subjectKey) {
    const slug = POSTUTME_SLUG_MAP[subjectKey] || subjectKey.toLowerCase();

    try {
        console.log(`📡 Fetching Post-UTME questions from Proxy for [${slug}]...`);

        const { response, data: json } = await fetchJsonWithTimeout(`${RENDER_SERVER_URL}/api/post-utme-questions`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                subject: slug,
                count: 40
            })
        }, 12000);

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }


        if (
            json.success &&
            Array.isArray(json.data) &&
            json.data.length > 0
        ) {
            console.log(`🟢 Successfully retrieved ${json.data.length} Post-UTME questions for ${slug}.`);
            return normalizeQuestions(json.data);
        }

        console.warn(`⚠️ Proxy returned no questions for Post-UTME [${slug}].`, json);
        return null;

    } catch (err) {
        console.error(`🔴 Post-UTME Proxy Fetch Failed for ${slug}:`, err);
        return null;
    }
}

// Bound the entire request, including downloading and parsing its JSON body.
async function fetchJsonWithTimeout(url, options = {}, timeoutMs = 12000) {
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), timeoutMs);
    try {
        const response = await fetch(url, { ...options, signal: controller.signal });
        const data = await response.json();
        return { response, data };
    } finally {
        clearTimeout(timeoutId);
    }
}

// Flexi's maintained JAMB bank supplements StarHub/MyQuest when a year
// or subject has fewer than 40 valid questions on the question server.
const FLEXI_LOCAL_QUESTION_BANK = {
    "use of english": "use_of_english.json",
    "english": "use_of_english.json",
    "english-language": "use_of_english.json",
    "english language": "use_of_english.json",
    "accounting": "accounting.json",
    "financial accounting": "accounting.json",
    "arabic": "arabic.json",
    "arabic studies": "arabic.json",
    "biology": "biology.json",
    "chemistry": "chemistry.json",
    "christian religious knowledge": "christian_religious_studies__crs_.json",
    "christian religious studies": "christian_religious_studies__crs_.json",
    "commerce": "commerce.json",
    "computer studies": "computer_studies.json",
    "computer science": "computer_studies.json",
    "economics": "economics.json",
    "fine art": "fine_art.json",
    "fine arts": "fine_art.json",
    "government": "government.json",
    "literature in english": "literature_in_english.json",
    "mathematics": "mathematics.json",
    "physics": "physics.json",
    "yoruba": "yoruba.json"
};

function flexiBankSlug(value) {
    return String(value || "").trim().toLowerCase().replace(/\s+/g, " ");
}


// Apply the complete StarHub JAMB novel metadata schema by stable question ID.
// Supports year-level novel metadata, array records, and keyed records with nested metadata.
const JAMB_NOVEL_METADATA_URL = "https://raw.githubusercontent.com/flexisystems2000/StarHub-WAEC-Mock/main/metadata/jamb-novel-tags.json";
let jambNovelMetadataPromise = null;

async function applyJambNovelMetadata(rows) {
    if (!Array.isArray(rows) || rows.length === 0) return rows || [];

    if (!jambNovelMetadataPromise) {
        jambNovelMetadataPromise = fetchJsonWithTimeout(JAMB_NOVEL_METADATA_URL, { cache: "no-store" }, 10000)
            .then(({ response, data: document }) => {
                if (!response.ok) throw new Error("Novel metadata HTTP " + response.status);
                const index = new Map();

                Object.entries(document?.years || {}).forEach(([yearKey, yearData]) => {
                    const records = yearData?.records || {};
                    const subjectTag = String(yearData?.subject || "english-language")
                        .trim().toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "");
                    const year = Number(yearData?.year || yearKey);

                    const addRecord = (id, record) => {
                        if (!id) return;
                        const supplied = record?.metadata && typeof record.metadata === "object"
                            ? record.metadata
                            : (record && typeof record === "object" ? record : {});
                        const novelTitle = String(supplied.novelTitle || yearData?.novelTitle || "").trim();
                        const topic = String(supplied.topic || novelTitle.toLowerCase()
                            .replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "")).trim();
                        const tags = [
                            subjectTag,
                            "jamb",
                            "jamb-novel",
                            topic,
                            ...(Array.isArray(supplied.tags) ? supplied.tags : [])
                        ].filter(Boolean);

                        index.set(String(id).trim(), {
                            ...supplied,
                            topic: topic || supplied.topic,
                            subtopic: supplied.subtopic || (subjectTag === "english-language"
                                ? "jamb-prescribed-novel"
                                : "jamb-novel"),
                            novelTitle: novelTitle || supplied.novelTitle,
                            novelYear: Number(supplied.novelYear || year) || year,
                            author: supplied.author || yearData?.author,
                            tags: [...new Set(tags)]
                        });
                    };

                    if (Array.isArray(records)) {
                        records.forEach(record => addRecord(record?.id || record?.questionId, record));
                    } else if (records && typeof records === "object") {
                        Object.entries(records).forEach(([id, record]) => addRecord(id, record));
                    }
                });

                return index;
            })
            .catch(error => {
                console.warn("Could not load StarHub JAMB novel metadata overlay:", error);
                return new Map();
            });
    }

    const metadataIndex = await jambNovelMetadataPromise;
    return rows.map(question => {
        const id = String(question?.id ?? question?.questionId ?? "").trim();
        const overlay = metadataIndex.get(id);
        if (!overlay) return question;

        const existing = question.metadata && typeof question.metadata === "object"
            ? question.metadata
            : {};
        const metadata = {
            ...existing,
            ...overlay,
            tags: [...new Set([
                ...(Array.isArray(existing.tags) ? existing.tags : []),
                ...(overlay.tags || [])
            ])]
        };

        return {
            ...question,
            topic: overlay.topic || question.topic,
            subtopic: overlay.subtopic || question.subtopic,
            novelTitle: overlay.novelTitle || question.novelTitle,
            novelYear: overlay.novelYear || question.novelYear,
            author: overlay.author || question.author,
            tags: metadata.tags,
            metadata
        };
    });
}

function questionFingerprint(question) {
    const clean = value => String(value ?? "").toLowerCase()
        .replace(/<[^>]*>/g, " ")
        .replace(/[^a-z0-9]+/g, " ")
        .trim()
        .replace(/\s+/g, " ");
    return clean(question.question) + "|" + (question.options || []).map(clean).join("|");
}

async function fetchFlexiLocalQuestions(slug, year) {
    const file = FLEXI_LOCAL_QUESTION_BANK[flexiBankSlug(slug)];
    if (!file) return [];
    const url = "https://raw.githubusercontent.com/flexisystems2000/Flexi-JAMB-CBT-App-/main/question_bank/" + encodeURIComponent(file);

    try {
        const { response, data } = await fetchJsonWithTimeout(url, { cache: "no-store" }, 12000);
        if (!response.ok) throw new Error("Flexi question bank HTTP " + response.status);
        const rows = Array.isArray(data) ? data : (data?.questions || data?.data || data?.items || []);
        if (!Array.isArray(rows)) return [];
        return normalizeQuestions(rows).filter(question =>
            question.question &&
            question.options.filter(Boolean).length === 4 &&
            (!year || String(question.year || "") === String(year))
        );
    } catch (error) {
        console.warn("Flexi local question-bank fallback failed:", slug, year, error);
        return [];
    }
}

// Combine StarHub/MyQuest with Flexi's existing JAMB bank.
// Server questions keep priority; Flexi fills genuine shortages. Duplicates
// are removed using the question text and option set, and the selected year is kept.
// Fetch a topic across all years. The server supports topic filtering and caps
// requests at 100, which is enough to retrieve the complete current comprehension set.
async function fetchJambTopicQuestions(slug, topic, count = 65) {
    try {
        const { response, data: json } = await fetchJsonWithTimeout(`${RENDER_SERVER_URL}/api/questions`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                exam: "JAMB",
                subject: slug,
                topic,
                count: Math.min(Math.max(Number(count) || 100, 1), 100),
                page: 1
            })
        }, 45000);
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const rows = json.data?.questions || json.data || json.questions || [];
        if (!Array.isArray(rows)) return [];
        return normalizeQuestions(rows).filter(question =>
            question.question &&
            Array.isArray(question.options) &&
            question.options.filter(Boolean).length === 4
        );
    } catch (error) {
        console.error(`JAMB topic fetch failed for ${slug}/${topic}:`, error);
        return [];
    }
}

async function fetchSingleSubjectApi(slug, year, targetCount = 40) {
    targetCount = Math.min(Math.max(Number(targetCount) || 40, 1), 100);
    const examType = (localStorage.getItem("selectedExamType") || "JAMB").toUpperCase();
    let serverQuestions = [];

    try {
        const { response, data: json } = await fetchJsonWithTimeout(`${RENDER_SERVER_URL}/api/questions`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                exam: examType,
                exam_year_id: year,
                subject: slug,
                count: targetCount,
                page: 1
            })
        }, 45000);
        if (response.ok) {
            const rawQuestions = json.data?.questions || json.data || json.questions || json;
            if (Array.isArray(rawQuestions)) {
                const normalized = normalizeQuestions(rawQuestions);
                serverQuestions = normalized.filter(question =>
                    question.question && question.options.filter(Boolean).length === 4
                );
            }
        } else {
            console.warn(`Question server returned HTTP ${response.status} for ${slug} (${year}).`);
        }
    } catch (error) {
        console.warn(`Question server request failed for ${slug} (${year}):`, error);
    }

    let combined = [...serverQuestions];
    const seen = new Set(combined.map(questionFingerprint));

    if (combined.length < targetCount && (examType === 'JAMB' || examType === 'UTME')) {
        // First fill from the same examination year.
        const sameYearQuestions = await fetchFlexiLocalQuestions(slug, year);
        for (const question of sameYearQuestions) {
            const key = questionFingerprint(question);
            if (!seen.has(key)) {
                seen.add(key);
                combined.push(question);
            }
            if (combined.length >= targetCount) break;
        }

        // If that year still has fewer than 40, top up from other available
        // years rather than inventing questions or leaving empty slots.
        if (combined.length < targetCount) {
            try {
                const { response: broadResponse, data: broadJson } = await fetchJsonWithTimeout(`${RENDER_SERVER_URL}/api/questions`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        exam: examType,
                        subject: slug,
                        count: targetCount
                    })
                }, 45000);
                let broadServerQuestions = [];
                if (broadResponse.ok) {
                    const broadRows = broadJson.data?.questions || broadJson.data || broadJson.questions || broadJson;
                    if (Array.isArray(broadRows)) {
                        const normalized = normalizeQuestions(broadRows);
                        broadServerQuestions = normalized.filter(question =>
                            question.question && question.options.filter(Boolean).length === 4
                        );
                    }
                }

                const broadLocalQuestions = await fetchFlexiLocalQuestions(slug, null);
                for (const question of [...broadServerQuestions, ...broadLocalQuestions]) {
                    const key = questionFingerprint(question);
                    if (!seen.has(key)) {
                        seen.add(key);
                        combined.push(question);
                    }
                    if (combined.length >= targetCount) break;
                }
            } catch (error) {
                console.warn(`Cross-year question fallback failed for ${slug}:`, error);
            }
        }
    }

    // Interleave questions from the selected and fallback years.
    for (let i = combined.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [combined[i], combined[j]] = [combined[j], combined[i]];
    }

    const yearMix = combined.reduce((counts, question) => {
        const questionYear = String(question.year || 'Year not tagged');
        counts[questionYear] = (counts[questionYear] || 0) + 1;
        return counts;
    }, {});

    console.info("Mixed JAMB question sources:", {
        subject: slug,
        requestedYear: year,
        serverCount: serverQuestions.length,
        finalCount: combined.length,
        yearMix
    });
    return combined.slice(0, targetCount);
}

// Fetch only the 2027 JAMB prescribed novel questions from StarHub.
async function fetchWoundsToWingsQuestions() {
    try {
        const { response, data: json } = await fetchJsonWithTimeout(`${RENDER_SERVER_URL}/api/questions`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                exam: "JAMB",
                subject: "english-language",
                year: 2027,
                topic: "wounds-to-wings",
                count: 20,
                page: 1
            })
        }, 12000);
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const rows = json.data?.questions || json.data || json.questions || [];
        if (!Array.isArray(rows)) return [];
        const novelRows = rows.filter(q =>
            String(q.topic || q.metadata?.topic || "").toLowerCase().replace(/_/g, "-") === "wounds-to-wings"
        );
        return normalizeQuestions(novelRows).filter(question =>
            question.question && question.options.filter(Boolean).length === 4
        ).slice(0, 20);
    } catch (error) {
        console.error("Wounds to Wings JAMB novel fetch failed:", error);
        return [];
    }
}

// MAIN FETCH FUNCTION: Route JAMB vs WAEC vs Post-UTME
async function fetchQuestionsFromProxy(subjectName) {
    const rawExamType = (localStorage.getItem("selectedExamType") || "JAMB").toUpperCase();
    const selectedYear = getRandomYear();

    // ===========================
    // 1. POST-UTME EXAM LOGIC
    // ===========================
    if (rawExamType === "POST-UTME" || rawExamType === "POST_UTME" || rawExamType === "POSTUTME") {
        let postUtmeQuestions = await fetchPostUtmeFromAloc(subjectName);

        if (postUtmeQuestions && postUtmeQuestions.length > 0) {
            return postUtmeQuestions.slice(0, 40);
        }

        console.warn(`⚠️ No Post-UTME questions are currently available for ${subjectName}.`);
        return [];
    }

    // ===========================
    // 2. WAEC EXAM LOGIC
    // ===========================
    if (rawExamType === "WAEC" || rawExamType === "WASSCE") {

        // English should come from MyQuest instead of ALOC
        if (
            subjectName === "Use Of English" ||
            subjectName === "Use of English" ||
            subjectName === "English Language"
        ) {

            console.log("📚 Loading WAEC English through the WAEC question route...");
            const englishQuestions = await fetchWaecFromAloc("English Language");
            return englishQuestions ? englishQuestions.slice(0, 40) : [];
        }

        // Every other WAEC subject uses ALOC WASSCE
        let waecQuestions = await fetchWaecFromAloc(subjectName);

        if (waecQuestions && waecQuestions.length > 0) {
            return waecQuestions.slice(0, 40);
        }

        console.warn(`⚠️ No WAEC questions are currently available for ${subjectName}.`);
        return [];
    }

    // ===========================
    // 3. JAMB EXAM LOGIC
    // ===========================
    // JAMB English: one complete available comprehension passage group,
    // exactly 15 Wounds to Wings questions, then normal English to reach 60.
    const normalizedSubjectName = String(subjectName || "").toLowerCase().replace(/[^a-z]/g, "");
    if (["useofenglish", "english", "englishlanguage"].includes(normalizedSubjectName)) {
        console.log(`📡 Fetching JAMB English: comprehension + 15 Wounds to Wings + normal English [Year: ${selectedYear}]...`);

        const [englishRows, comprehensionRows, novelRows] = await Promise.all([
            fetchSingleSubjectApi("english-language", selectedYear, 100),
            fetchJambTopicQuestions("english-language", "comprehension", 65),
            fetchWoundsToWingsQuestions()
        ]);

        const topicOf = q => String(q.topic || q.metadata?.topic || "")
            .toLowerCase().replace(/_/g, "-").trim();
        const validComprehension = (comprehensionRows || []).filter(q =>
            topicOf(q) === "comprehension" &&
            q.hasPassage === true &&
            String(q.passage || q.comprehensionPassage || q.comprehension_passage || q.section || q.metadata?.passage || "").trim()
        );

        // Group by the actual passage text, not category: categories repeat
        // across years and are not unique passage identifiers.
        const passageGroups = new Map();
        for (const q of validComprehension) {
            const passageText = String(
                q.passage || q.comprehensionPassage || q.comprehension_passage ||
                q.section || q.metadata?.passage || ""
            ).trim();
            if (!passageText) continue;
            if (!passageGroups.has(passageText)) passageGroups.set(passageText, []);
            passageGroups.get(passageText).push(q);
        }
        const availablePassageGroups = [...passageGroups.entries()]
            .filter(([, rows]) => rows.length > 0);
        const selectedPassageGroup = availablePassageGroups.length
            ? availablePassageGroups[Math.floor(Math.random() * availablePassageGroups.length)]
            : null;
        // Start with one complete passage group, then use additional
        // complete groups only if needed to reach the 60-question paper.
        const shuffledPassageGroups = availablePassageGroups.slice()
            .sort(() => Math.random() - 0.5);
        const comprehensionQuestions = [];
        const usedPassageGroups = [];
        for (const group of shuffledPassageGroups) {
            if (comprehensionQuestions.length >= 20) break;
            const ordered = group[1].slice().sort((a, b) =>
                Number(a.questionNumber || 0) - Number(b.questionNumber || 0)
            );
            if (!ordered.length) continue;
            usedPassageGroups.push(group[0]);
            comprehensionQuestions.push(...ordered);
        }

        const woundsQuestions = (novelRows || [])
            .filter(q => topicOf(q) === "wounds-to-wings")
            .slice(0, 15);

        // Do not allow other novels, literature topics, or comprehension
        // records to leak into the ordinary English section.
        const normalEnglish = (englishRows || []).filter(q => {
            const topic = topicOf(q);
            return topic !== "comprehension" &&
                topic !== "wounds-to-wings" &&
                !topic.includes("novel") &&
                !topic.includes("literature") &&
                q.hasPassage !== true;
        });

        const normalNeeded = Math.max(0, 60 - comprehensionQuestions.length - woundsQuestions.length);
        const normalQuestions = normalEnglish.slice(0, normalNeeded);
        let combined = [
            ...comprehensionQuestions,
            ...woundsQuestions,
            ...normalQuestions
        ];

        // If the selected-year ordinary pool is short, broaden the ordinary
        // English pool across available years, preserving deduplication.
        if (combined.length < 60) {
            const broadEnglish = await fetchSingleSubjectApi("english-language", null, 100);
            const seenEnglish = new Set(normalEnglish.map(questionFingerprint));
            const extraNormal = (broadEnglish || []).filter(q => {
                const topic = topicOf(q);
                return topic !== "comprehension" && topic !== "wounds-to-wings" &&
                    !topic.includes("novel") && !topic.includes("literature") &&
                    q.hasPassage !== true && !seenEnglish.has(questionFingerprint(q));
            });
            combined.push(...extraNormal.slice(0, 60 - combined.length));
        }

        if (combined.length !== 60) {
            console.error("JAMB English cannot start: fewer than 60 unique valid questions.", {
                total: combined.length, comprehension: comprehensionQuestions.length,
                novel: woundsQuestions.length, normal: normalQuestions.length
            });
            throw new Error("Only " + combined.length + " valid Use of English questions are available. The 60-question paper cannot start until the question bank has enough passage, novel and ordinary questions.");
        }

        console.log("🟢 JAMB English assembled:", {
            comprehensionPassageGroups: usedPassageGroups.length,
            availableComprehensionQuestions: validComprehension.length,
            selectedComprehensionQuestions: comprehensionQuestions.length,
            woundsToWings: woundsQuestions.length,
            normalEnglish: combined.length - comprehensionQuestions.length - woundsQuestions.length,
            total: combined.length
        });
        return combined;
    }

    // JAMB Elective Subjects (40 Questions)
    const primarySlug = SUBJECT_SLUG_MAP[subjectName] || subjectName;
    console.log(`📡 Fetching [${subjectName} (${primarySlug}) | Year ID: ${selectedYear}]...`);

    let electiveQuestions = await fetchSingleSubjectApi(primarySlug, selectedYear);
    if (electiveQuestions && electiveQuestions.length > 0) {
        console.log(`🟢 Successfully retrieved ${electiveQuestions.length} questions for ${subjectName}.`);
        return electiveQuestions.slice(0, 40);
    }

    console.warn(`⚠️ No JAMB questions are currently available for ${subjectName} (${selectedYear}).`);
    return [];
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

function normalizeQuestions(rawQuestions) {
    const normalized = rawQuestions.map(q => {
        const optionsArr = readOptionSet(q);
        let answerKey = (q.correctAnswer || q.correct_answer || q.answer || q.correctOption || q.correct_option || q.answerKey || q.answer_key || q.solution || "").toString().trim().toUpperCase();
        if (answerKey.length > 1) answerKey = answerKey.charAt(0);
        return {
            ...q,
            question: q.question || q.text || q.q_text || q.question_text || q.section || "No question text provided.",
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
    const questionTopic = String(q.topic || q.metadata?.topic || "")
        .toLowerCase().replace(/_/g, "-").trim();
    const normalizedCurrentSubject = String(currentSubject || "").toLowerCase().replace(/[^a-z]/g, "");
    const isEnglishSubject = ["useofenglish", "english", "englishlanguage"].includes(normalizedCurrentSubject);
    const isComprehensionQuestion =
        isEnglishSubject &&
        questionTopic === "comprehension" &&
        q.hasPassage === true;
    const passageText = isComprehensionQuestion ? String(
        q.passage || q.comprehensionPassage || q.comprehension_passage ||
        q.section || q.metadata?.passage || ""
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

window.submitExam = async (auto = false) => {
    if (auto || confirm("Are you sure you want to submit your exam?")) {

        clearInterval(timerInterval);

        const status = document.createElement("div");
        status.id = "jarvis-marking-status";
        status.style.cssText = "position:fixed;z-index:99999;inset:0;background:rgba(4,18,38,.88);display:flex;align-items:center;justify-content:center;padding:24px;color:#fff;text-align:center;font:600 18px Arial";
        status.innerHTML = '<div><div style="font-size:48px">✦</div><div>Jarvis AI is independently marking your answers...</div><div id="jarvis-marking-progress" style="font-size:14px;margin-top:12px">Preparing questions</div></div>';
        document.body.appendChild(status);

        const markItems = [];
        Object.keys(examData).forEach(sub => {
            (examData[sub] || []).forEach((q, i) => {
                const options = Array.isArray(q.options) ? q.options : [];
                const passage = q.passage || q.comprehensionPassage || q.comprehension_passage || q.section || "";
                markItems.push({
                    subject: sub,
                    index: i,
                    question: String(q.question || q.text || ""),
                    options: options.map((value, index) => ({
                        label: ["A", "B", "C", "D"][index],
                        text: normalizeOptionText(value)
                    })),
                    passage: String(passage || ""),
                    instruction: String(q.instruction || q.questionInstruction || ""),
                    imageUrl: q.imageUrl || q.image_url || q.image || q.questionImage || q.question_image || null,
                    candidateAnswer: userAnswers[sub]?.[i] || null,
                    databaseAnswer: String(q.answer || "").trim().toUpperCase().charAt(0)
                });
            });
        });

        const aiMarks = new Map();
        const reviewRecords = [];
        let markedCount = 0;
        let failedCount = 0;
        for (let offset = 0; offset < markItems.length; offset += 2) {
            const pair = markItems.slice(offset, offset + 2);
            const pairResults = await Promise.all(pair.map(async item => {
                try {
                    // The currently deployed explanation endpoint does not yet
                    // forward image URLs to a vision model. Never guess an
                    // image-dependent answer from text alone; send it for admin review.
                    if (item.imageUrl) {
                        throw new Error("Image-based question requires vision-enabled AI; sent for administrator review.");
                    }
                    const response = await fetchJsonWithTimeout(RENDER_SERVER_URL + "/api/ai/explain", {
                        method: "POST",
                        headers: { "Content-Type": "application/json" },
                        body: JSON.stringify({
                            question: item.question,
                            options: item.options,
                            passage: item.passage,
                            instruction: item.instruction,
                            subject: item.subject,
                            imageUrl: item.imageUrl
                        })
                    }, 60000);
                    if (!response.response.ok || !response.data?.success) {
                        throw new Error(response.data?.error || "AI marking unavailable");
                    }
                    const answer = String(response.data.answer || "").trim().toUpperCase().charAt(0);
                    if (!["A", "B", "C", "D"].includes(answer)) throw new Error("AI returned no valid option");
                    return { item, result: response.data, answer };
                } catch (error) {
                    return { item, error: error.message || "AI marking failed" };
                }
            }));

            pairResults.forEach(entry => {
                const { item } = entry;
                const key = item.subject + ":" + item.index;
                if (entry.answer) {
                    aiMarks.set(key, entry.answer);
                    markedCount++;
                    if (item.databaseAnswer && item.databaseAnswer !== entry.answer) {
                        reviewRecords.push({
                            status: "pending",
                            reason: "AI_DATABASE_ANSWER_MISMATCH",
                            subject: item.subject,
                            questionIndex: item.index,
                            question: item.question,
                            options: item.options,
                            passage: item.passage,
                            imageUrl: item.imageUrl || null,
                            candidateAnswer: item.candidateAnswer,
                            databaseAnswer: item.databaseAnswer,
                            aiAnswer: entry.answer,
                            explanation: entry.result.explanation || "",
                            confidence: entry.result.confidence ?? null,
                            provider: entry.result.provider || "",
                            model: entry.result.model || "",
                            createdAt: Date.now(),
                            candidateUid: auth.currentUser?.uid || ""
                        });
                    }
                } else {
                    failedCount++;
                    reviewRecords.push({
                        status: "pending",
                        reason: "AI_MARKING_FAILED",
                        subject: item.subject,
                        questionIndex: item.index,
                        question: item.question,
                        options: item.options,
                        passage: item.passage,
                        imageUrl: item.imageUrl || null,
                        candidateAnswer: item.candidateAnswer,
                        databaseAnswer: item.databaseAnswer || null,
                        aiAnswer: null,
                        reviewNote: entry.error,
                        createdAt: Date.now(),
                        candidateUid: auth.currentUser?.uid || ""
                    });
                }
            });
            const progress = document.getElementById("jarvis-marking-progress");
            if (progress) progress.textContent = markedCount + " of " + markItems.length + " questions independently marked";
        }

        // The AI answer is the sole scoring authority. Failed AI marks remain
        // unscored and are sent to the administrator review queue.
        let totalCorrect = 0;
        let totalQ = 0;
        const subjectScores = {};
        Object.keys(examData).forEach(sub => {
            let correct = 0;
            (examData[sub] || []).forEach((q, i) => {
                const aiAnswer = aiMarks.get(sub + ":" + i);
                if (aiAnswer && userAnswers[sub]?.[i] === aiAnswer) {
                    correct++;
                    totalCorrect++;
                }
            });
            totalQ += (examData[sub] || []).length;
            subjectScores[sub] = { score: correct, total: (examData[sub] || []).length };
        });

        if (reviewRecords.length && database) {
            try {
                const reviewRoot = ref(database, "aiQuestionReviews");
                await Promise.all(reviewRecords.map(record => push(reviewRoot, record)));
            } catch (error) {
                console.error("Could not submit AI review records to Firebase:", error);
                sessionStorage.setItem("pendingAIQuestionReviews", JSON.stringify(reviewRecords));
            }
        }

        status.remove();

        const finalPercent =
            totalQ > 0
                ? Math.round((totalCorrect / totalQ) * 100)
                : 0;

        const scoreData = {
            uid: auth.currentUser.uid,
            name: auth.currentUser.displayName || "Candidate",
            exam: localStorage.getItem("selectedExamType") || "JAMB",
            score: totalCorrect,
            total: totalQ,
            percentage: finalPercent,
            speedSec: Math.round((totalDuration - timeLeft) / totalQ),
            timestamp: Date.now(),
            subjectScores: subjectScores,
            answers: userAnswers,
            questions: examData,
            markingAuthority: "Jarvis AI",
            aiMarkedCount: markedCount,
            aiMarkingPending: failedCount,
            aiAnswers: Object.fromEntries(aiMarks),
            reviewItemsSubmitted: reviewRecords.length
        };

        // Save everything for results.php
        sessionStorage.setItem(
            "examResult",
            JSON.stringify(scoreData)
        );

        // Keep these if corrections.php still uses them
        sessionStorage.setItem(
            "finalAnswers",
            JSON.stringify(userAnswers)
        );

        sessionStorage.setItem(
            "examQuestions",
            JSON.stringify(examData)
        );

        window.location.href = "results.php";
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
