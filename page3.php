<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Flexi CBT | Formal Instructions</title>

    <style>
        :root {
            --blue: #003366;
            --green: #2E8B57;
            --light: #f9f9f9;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            color: #333;
            line-height: 1.6;
            display: none;
        }

        header {
            background: var(--blue);
            color: white;
            padding: 15px 10px;
            border-bottom: 8px solid var(--green);
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        header h1 {
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .container {
            width: 100%;
            max-width: 700px;
            margin: auto;
            padding: 20px 15px 40px;
        }

        .ad-banner {
            width: 100%;
            overflow: hidden;
            border-radius: 8px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            background: #f4f4f4;
        }

        .ad-banner img {
            width: 100%;
            display: block;
            object-fit: cover;
        }

        .main-title {
            color: var(--blue);
            text-align: center;
            font-size: 1.4rem;
            font-weight: bold;
            margin: 25px 0 20px;
            text-transform: uppercase;
        }

        .info-summary {
            background: var(--light);
            border-left: 5px solid var(--green);
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        .info-summary div {
            margin-bottom: 10px;
            font-size: 0.95rem;
        }

        .highlight {
            font-weight: bold;
            color: var(--blue);
        }

        .subject-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .tag {
            background: #eef4ff;
            color: var(--blue);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            border: 1px solid #c8dafc;
        }

        .rules-list {
            list-style: none;
            margin-bottom: 30px;
        }

        .rules-list li {
            position: relative;
            padding-left: 28px;
            margin-bottom: 15px;
            text-align: justify;
            font-size: 0.92rem;
        }

        .rules-list li::before {
            content: "✓";
            position: absolute;
            left: 0;
            top: 0;
            color: var(--green);
            font-weight: bold;
            font-size: 1rem;
        }

        .btn-start {
            width: 100%;
            border: none;
            background: var(--green);
            color: white;
            padding: 18px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            transition: 0.2s ease;
            box-shadow: 0 4px 0 #1d5a39;
        }

        .btn-start:hover {
            opacity: 0.95;
        }

        .btn-start:active {
            transform: translateY(4px);
            box-shadow: none;
        }

        .loading-screen {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: var(--blue);
            font-weight: bold;
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 0.9rem;
            }

            .main-title {
                font-size: 1.15rem;
            }

            .btn-start {
                font-size: 0.95rem;
            }
        }
 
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

    <div id="loading" class="loading-screen">
        Verifying Candidate Access...
    </div>

    <div id="main-content" style="display:none;">

        <header>
            <div class="header-container">
                <h1>FLEXI EDUCATIONAL CONSULT</h1>
            </div>
        </header>

        <div class="container">

            <div class="ad-banner">
                <img src="https://i.postimg.cc/XvkqQc3F/20260418-185555-2.jpg" alt="Advertisement Banner 1">
            </div>

            <div class="ad-banner">
                <img src="https://i.postimg.cc/pXBjLFpj/20260418-190953-2.jpg" alt="Advertisement Banner 2">
            </div>

            <div class="main-title">
                Full Examination Instructions
            </div>

            <div class="info-summary">
                <div>
                    Exam Type:
                    <span id="display-exam" class="highlight">Loading...</span>
                </div>

                <div>
                    Selected Mode:
                    <span id="display-mode" class="highlight">Loading...</span>
                </div>

                <div>
                    Time Allotted:
                    <span id="display-time" class="highlight">Loading...</span>
                </div>

                <div style="margin-top: 15px;">
                    Registered Subjects:
                </div>

                <div id="display-subjects" class="subject-tags"></div>
            </div>

            <ul class="rules-list">
                <li>
                    <b>Read Carefully:</b>
                    Ensure you understand all questions before selecting an answer. You can skip questions and return to them later using the navigation panel.
                </li>

                <li>
                    <b>Timing:</b>
                    The countdown timer starts immediately after clicking the <b>Start Examination</b> button. The system will auto-submit once the allocated time expires.
                </li>

                <li>
                    <b>Selection:</b>
                    Only one answer is correct for each multiple-choice question. You may change your answer before final submission.
                </li>

                <li>
                    <b>Technical Requirements:</b>
                    Do not refresh the browser or press the back button during the examination to avoid losing progress.
                </li>

                <li>
                    <b>Auto-Save:</b>
                    Your answers are automatically saved locally on your device during the examination.
                </li>

                <li>
                    <b>Submission:</b>
                    Click the <b>Submit</b> button only when you are fully done. Submitted exams cannot be reopened.
                </li>
            </ul>

            <button class="btn-start" onclick="startExam()">
                Start Examination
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
            authDomain: "waec2026jamb2027.firebaseapp.com",
            projectId: "waec2026jamb2027",
        };

        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);

        const loadingScreen = document.getElementById("loading");
        const mainContent = document.getElementById("main-content");

        onAuthStateChanged(auth, (user) => {
            if (user) {
                loadingScreen.style.display = "none";
                mainContent.style.display = "block";
                document.body.style.display = "block";
                loadSelectionData();
            } else {
                window.location.href = "login.php";
            }
        });

        function loadSelectionData() {
            const displayName = localStorage.getItem("displayExamName") || "JAMB";
            document.getElementById("display-exam").innerText = displayName;

            // Mapping for ALOC slugs to clean UI labels if userSubjectLabels wasn't set
            const alocLabelMap = {
                english: "English Language",
                mathematics: "Mathematics",
                civiledu: "Civic Education",
                biology: "Biology",
                chemistry: "Chemistry",
                physics: "Physics",
                economics: "Economics",
                government: "Government",
                commerce: "Commerce",
                accounting: "Financial Accounting",
                englishlit: "Literature in English",
                geography: "Geography",
                crk: "Christian Religious Knowledge (CRK)",
                irk: "Islamic Religious Knowledge (IRK)",
                insurance: "Insurance",
                history: "History"
            };

            // Retrieve readable labels first; if not present, fallback to userSubjectKeys
            const labels = JSON.parse(localStorage.getItem("userSubjectLabels"));
            const rawKeys = JSON.parse(localStorage.getItem("userSubjectKeys")) || ["English Language"];

            let displayList = [];

            if (labels && labels.length > 0) {
                displayList = labels;
            } else {
                // Map keys or fallback directly if already formatted (e.g. for JAMB)
                displayList = rawKeys.map(k => alocLabelMap[k] || k);
            }

            const subjectContainer = document.getElementById("display-subjects");
            subjectContainer.innerHTML = "";

            displayList.forEach(subject => {
                const tag = document.createElement("div");
                tag.className = "tag";
                tag.innerText = subject;
                subjectContainer.appendChild(tag);
            });

            const mode = localStorage.getItem("examMode") || "Practice";
            document.getElementById("display-mode").innerText = `${mode} Mode`;

            let timeDisplay = (mode.toLowerCase() === "full") ? "2 Hours (120 Minutes)" : "50 Minutes";
            document.getElementById("display-time").innerText = timeDisplay;
        }

        window.startExam = function () {
            window.location.href = "exam.php";
        };

        document.getElementById('current-year').textContent = new Date().getFullYear();
    </script>
    <script src="/assets/js/disable-copy-paste.js" defer></script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
