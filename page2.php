<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/png" sizes="32x32" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
    <link rel="icon" type="image/png" sizes="16x16" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
    <link rel="apple-touch-icon" sizes="180x180" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Flexi CBT | Subject Selection</title>

    <style>
        :root {
            --blue: #003366;
            --green: #2E8B57;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            display: none;
        }

        header {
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

        header h1 {
            margin: 0;
            font-size: 0.95rem;
            text-transform: uppercase;
        }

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

        .welcome-msg h2 {
            color: var(--blue);
            margin: 0;
            font-size: 1.2rem;
            text-align: center;
        }

        .welcome-msg p {
            color: #555;
            font-size: 0.85rem;
            text-align: center;
            margin-bottom: 15px;
        }

        .mode-section {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .mode-title {
            font-size: 0.9rem;
            font-weight: bold;
            color: var(--blue);
            margin-bottom: 8px;
            display: block;
        }

        .subject-list,
        .mode-list {
            display: flex;
            flex-direction: column;
        }

        .sub-row {
            display: flex;
            align-items: center;
            padding: 8px 0;
            cursor: pointer;
            user-select: none;
        }

        .sub-row input {
            margin-right: 10px;
            cursor: pointer;
            width: 16px;
            height: 16px;
        }

        .sub-row span {
            font-size: 0.95rem;
            color: #333;
        }

        .sub-row.locked {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* BUTTONS */
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            margin-bottom: 20px;
        }

        .btn-change,
        .btn-proceed {
            border: none;
            padding: 14px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 0.9rem;
            cursor: pointer;
            text-transform: uppercase;
        }

        .btn-change {
            flex: 1;
            background: #666;
            color: white;
        }

        .btn-proceed {
            flex: 2;
            background: var(--green);
            color: white;
        }

        .btn-proceed:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
  
        /* MODERN FOOTER STYLES */
        .footer {
            background: linear-gradient(135deg, #011627 0%, #032038 100%);
            color: #e2e8f0;
            padding: 60px 20px 30px 20px;
            margin-top: 60px;
            border-top: 4px solid var(--green, #22c55e);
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
            color: var(--yellow, #fbbf24);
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
            background: var(--yellow, #fbbf24);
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
            color: var(--yellow, #fbbf24);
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
        <img src="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg" alt="Logo" class="header-logo">
        <h1>FLEXI EDUCATIONAL CONSULT</h1>
    </div>
</header>

<div class="container">

    <a href="#" class="ad-banner">
        <img src="https://i.postimg.cc/XvkqQc3F/20260418-185555-2.jpg" alt="Advertisement">
    </a>

    <div class="welcome-msg">
        <h2 id="exam-title">Subject Selection</h2>
        <p>Pick your mode and 3 other subjects</p>
    </div>

    <div class="mode-section">
        <span class="mode-title">Select Exam Mode:</span>

        <div class="mode-list">
            <label class="sub-row">
                <input type="radio" name="examMode" value="Practice" checked>
                <span>Practice Mode (50 mins)</span>
            </label>

            <label class="sub-row">
                <input type="radio" name="examMode" value="Full">
                <span>Full Exam Mode (2 hrs)</span>
            </label>
        </div>
    </div>

    <form class="subject-list" id="subjectForm">
        <!-- Locked Compulsory Subject -->
        <label class="sub-row locked">
            <input type="checkbox" name="subject" value="Use of English" checked disabled>
            <span>Use of English</span>
        </label>

        <!-- Elective Subjects -->
        <label class="sub-row"><input type="checkbox" name="subject" value="Accounting" onchange="validateSelection()"><span>Accounting</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Arabic Studies" onchange="validateSelection()"><span>Arabic Studies</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Biology" onchange="validateSelection()"><span>Biology</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Chemistry" onchange="validateSelection()"><span>Chemistry</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Christian Religious Knowledge" onchange="validateSelection()"><span>Christian Religious Knowledge</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Commerce" onchange="validateSelection()"><span>Commerce</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Computer Studies" onchange="validateSelection()"><span>Computer Studies</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Economics" onchange="validateSelection()"><span>Economics</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Fine Art" onchange="validateSelection()"><span>Fine Art</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Government" onchange="validateSelection()"><span>Government</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Literature in English" onchange="validateSelection()"><span>Literature in English</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Mathematics" onchange="validateSelection()"><span>Mathematics</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Physics" onchange="validateSelection()"><span>Physics</span></label>
        <label class="sub-row"><input type="checkbox" name="subject" value="Yoruba" onchange="validateSelection()"><span>Yoruba</span></label>
    </form>

    <div class="btn-group">
        <button type="button" class="btn-change" onclick="window.location.href='cbt.php'">
            Change Simulator
        </button>

        <button type="button" id="proceed-btn" class="btn-proceed" disabled onclick="saveAndMove()">
            Proceed to Instructions
        </button>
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
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

const firebaseConfig = {
    apiKey: "AIzaSyA0bM6pk1T1peGSS7quvFPEMOMuplnNRNM",
    authDomain: "flexieduconsult.com.ng",
    projectId: "waec2026jamb2027"
};

const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
const currentExamType = localStorage.getItem("selectedExamType") || "JAMB";

onAuthStateChanged(auth, (user) => {
    if (user) {
        document.body.style.display = "block";
        document.getElementById("exam-title").innerText = currentExamType + " Selection";
        validateSelection(); // Initial check on auth load
    } else {
        window.location.href = "login.php";
    }
});

window.validateSelection = () => {
    const checkboxes = document.querySelectorAll('input[name="subject"]');
    const checkedCount = Array.from(checkboxes).filter(c => c.checked).length;

    if (currentExamType === "JAMB") {
        checkboxes.forEach(c => {
            // Keep "Use of English" permanently disabled/locked
            if (c.value === "Use of English") {
                c.disabled = true;
                return;
            }

            // Disable remaining unchecked boxes if 4 subjects are selected, 
            // otherwise enable them for selection.
            if (checkedCount >= 4) {
                c.disabled = !c.checked;
            } else {
                c.disabled = false;
            }
        });

        // Enable proceed button when exactly 4 subjects (English + 3 electives) are selected
        document.getElementById("proceed-btn").disabled = checkedCount !== 4;
    } else {
        document.getElementById("proceed-btn").disabled = checkedCount === 0;
    }
};

window.saveAndMove = () => {
    const checked = document.querySelectorAll('input[name="subject"]:checked');
    const subjectKeys = Array.from(checked).map(c => c.value);
    const mode = document.querySelector('input[name="examMode"]:checked').value;

    // Use subjectKeys directly since "Use of English" is already included in checked checkboxes
    localStorage.setItem("userSubjectKeys", JSON.stringify(subjectKeys));
    localStorage.setItem("examMode", mode);
    window.location.href = "page3.php";
};

document.getElementById('current-year').textContent = new Date().getFullYear();
</script>
    <script src="/assets/js/disable-copy-paste.js" defer></script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
