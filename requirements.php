<?php
// Redirect legacy query-string course URLs to their path-based equivalent.
$requirementsPath = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'), '/');
if ($requirementsPath === 'requirements') {
    $institution = trim((string)($_GET['institution'] ?? ''));
    $faculty = trim((string)($_GET['faculty'] ?? ''));
    $course = trim((string)($_GET['course'] ?? ''));
    if ($institution !== '' && $faculty !== '' && $course !== '') {
        $target = '/requirements/' . rawurlencode($institution) . '/' . rawurlencode($faculty) . '/' . rawurlencode($course);
        header('Location: ' . $target, true, 301);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Course Requirements & Brochure | Flexi Educational Consult</title>
  <?php
    $canonicalInstitution = trim((string)($_GET['institution'] ?? 'Universities'));
    $canonicalFaculty = trim((string)($_GET['faculty'] ?? 'General'));
    $canonicalCourse = trim((string)($_GET['course'] ?? 'Selected Course'));
    $requirementsCanonical = 'https://www.flexieduconsult.com.ng/requirements/' . rawurlencode($canonicalInstitution) . '/' . rawurlencode($canonicalFaculty) . '/' . rawurlencode($canonicalCourse);
  ?>
  <link rel="canonical" href="<?= htmlspecialchars($requirementsCanonical, ENT_QUOTES, 'UTF-8') ?>">
  <style>
    :root {
      --bg-color: #f8f6f6;
      --card-bg: #ffffff;
      --text-main: #1f2937;
      --text-muted: #6b7280;
      --border-color: #e5e7eb;
      --flexi-navy: #0f172a;
      --flexi-green: #10b981;
      --badge-bg: #ecfdf5;
      --badge-text: #065f46;
      --radius: 12px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: var(--bg-color);
      color: var(--text-main);
      padding-bottom: 40px;
    }

    /* Full-width header */
    .header-wrapper {
      width: 100%;
      background-color: var(--flexi-navy);
      border-bottom: 5px solid var(--flexi-green);
      margin-bottom: 20px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    .header-content {
      max-width: 600px;
      margin: 0 auto;
      padding: 28px 20px;
      text-align: center;
      color: #ffffff;
    }

    .header-content h1 {
      font-size: 1.35rem;
      font-weight: 700;
      margin-bottom: 6px;
      letter-spacing: 0.3px;
    }

    .header-content p {
      font-size: 0.85rem;
      color: #94a3b8;
    }

    .container {
      max-width: 600px;
      margin: 0 auto;
      padding: 0 16px;
    }

    .nav-bar {
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .back-btn {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      font-size: 1.2rem;
      color: var(--text-main);
      box-shadow: 0 2px 4px rgba(0,0,0,0.02);
      cursor: pointer;
    }

    .nav-title {
      font-size: 1rem;
      font-weight: 600;
      color: var(--text-main);
    }

    /* Course Banner Card */
    .course-banner-card {
      background: var(--card-bg);
      border-radius: var(--radius);
      padding: 20px;
      border: 1px solid var(--border-color);
      box-shadow: 0 2px 5px rgba(0,0,0,0.02);
      margin-bottom: 16px;
    }

    .meta-badges {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 10px;
    }

    .badge {
      font-size: 0.75rem;
      font-weight: 700;
      padding: 4px 10px;
      border-radius: 20px;
      background-color: var(--badge-bg);
      color: var(--badge-text);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .badge-faculty {
      background-color: #eff6ff;
      color: #1e40af;
    }

    .course-title-display {
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--flexi-navy);
      line-height: 1.3;
    }

    /* PDF List Section */
    .section-title {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--flexi-navy);
      margin: 20px 0 12px 0;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .pdf-grid {
      display: flex;
      flex-direction: column;
      gap: 16px;
      margin-bottom: 20px;
    }

    .pdf-card {
      background: var(--card-bg);
      border-radius: var(--radius);
      padding: 18px 20px;
      border: 1px solid var(--border-color);
      box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .pdf-card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 12px;
      gap: 10px;
      flex-wrap: wrap;
    }

    .pdf-filename {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--flexi-navy);
      word-break: break-word;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .pdf-action-bar {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 12px;
      flex-wrap: wrap;
    }

    .btn-download-pdf {
      background-color: var(--flexi-green);
      color: #ffffff;
      padding: 8px 14px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 0.82rem;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
      transition: background-color 0.2s ease;
    }

    .btn-download-pdf:hover {
      background-color: #059669;
    }

    .btn-secondary-link {
      font-size: 0.8rem;
      color: #2563eb;
      text-decoration: underline;
      cursor: pointer;
    }

    .pdf-frame-wrapper {
      position: relative;
      width: 100%;
      height: 280px;
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid var(--border-color);
      background-color: #f1f5f9;
    }

    .pdf-frame-wrapper iframe {
      width: 100%;
      height: 100%;
      border: none;
    }

    .loading-state, .empty-state {
      text-align: center;
      padding: 20px;
      background: var(--card-bg);
      border-radius: var(--radius);
      border: 1px solid var(--border-color);
      color: var(--text-muted);
      font-size: 0.85rem;
    }

    /* Requirement Cards */
    .req-card {
      background: var(--card-bg);
      border-radius: var(--radius);
      padding: 18px 20px;
      border: 1px solid var(--border-color);
      box-shadow: 0 2px 4px rgba(0,0,0,0.02);
      margin-bottom: 14px;
    }

    .req-card-header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 12px;
      padding-bottom: 8px;
      border-bottom: 2px solid var(--bg-color);
    }

    .req-icon {
      font-size: 1.2rem;
    }

    .req-title {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--flexi-navy);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .req-content {
      font-size: 0.9rem;
      color: var(--text-main);
      line-height: 1.6;
    }

    .req-list {
      list-style-type: none;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .req-list li {
      position: relative;
      padding-left: 20px;
    }

    .req-list li::before {
      content: "•";
      position: absolute;
      left: 4px;
      color: var(--flexi-green);
      font-weight: bold;
      font-size: 1.2rem;
      line-height: 1;
    }

    .remark-box {
      background-color: #fffbeb;
      border-left: 4px solid #f59e0b;
      padding: 12px;
      border-radius: 6px;
      font-size: 0.85rem;
      color: #92400e;
      line-height: 1.5;
    }

    /* Search & Institutions Filter */
    .search-box {
      position: relative;
      margin-bottom: 12px;
    }

    .search-box input {
      width: 100%;
      padding: 10px 14px 10px 38px;
      border-radius: 8px;
      border: 1px solid var(--border-color);
      background-color: var(--bg-color);
      color: var(--text-main);
      font-size: 0.88rem;
      outline: none;
    }

    .search-box input:focus {
      border-color: var(--flexi-green);
    }

    .search-icon {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      font-size: 0.95rem;
    }

    .institution-list {
      display: flex;
      flex-direction: column;
      gap: 8px;
      max-height: 320px;
      overflow-y: auto;
      padding-right: 4px;
    }

    .inst-item {
      padding: 10px 12px;
      background: var(--bg-color);
      border: 1px solid var(--border-color);
      border-radius: 8px;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .inst-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .inst-name {
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--text-main);
    }

    .inst-tag {
      font-size: 0.7rem;
      color: var(--text-muted);
      background: var(--card-bg);
      padding: 2px 6px;
      border-radius: 4px;
      border: 1px solid var(--border-color);
    }

    .other-courses-btn {
      align-self: flex-start;
      background: none;
      border: none;
      color: #2563eb;
      font-size: 0.78rem;
      font-weight: 600;
      cursor: pointer;
      padding: 0;
      text-decoration: underline;
    }

    .other-courses-btn:hover {
      color: #1d4ed8;
    }

    .no-inst-msg {
      text-align: center;
      color: var(--text-muted);
      font-size: 0.85rem;
      padding: 12px;
      display: none;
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

/* Headings */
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

/* Links List */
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

/* WhatsApp Channel Text Link */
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

/* Contacts & Emails Subheadings */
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

/* Bottom Bar */
.footer-bottom {
    max-width: 1200px;
    margin: 40px auto 0 auto;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    text-align: center;
    font-size: 13px;
    color: #64748b;
}

/* Responsive Styles */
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

  <!-- Flexi Navy Header -->
  <div class="header-wrapper">
    <div class="header-content">
      <h1>Flexi Educational Consult</h1>
      <p id="headerSubtext">Entry Requirements & Official Brochures</p>
    </div>
  </div>

  <div class="container">
    <!-- Back Button -->
    <div class="nav-bar">
      <button class="back-btn" onclick="goBack()">&#8592;</button>
      <div class="nav-title">Back to Courses</div>
    </div>

    <!-- Course Banner -->
    <div class="course-banner-card">
      <div class="meta-badges">
        <span class="badge" id="institutionBadge">Institution Type</span>
        <span class="badge badge-faculty" id="facultyBadge">Faculty</span>
      </div>
      <h2 class="course-title-display" id="courseTitleDisplay">Course Name</h2>
    </div>

    <!-- PDF Brochure Preview Frame Section -->
    <h2 class="section-title">
      <span>&#128194;</span> Official Brochure PDF
    </h2>
    <div id="pdfListContainer" class="pdf-grid">
      <div class="loading-state">Scanning assets folder for brochure PDFs...</div>
    </div>

    <!-- 1. UTME Subject Combination -->
    <div class="req-card">
      <div class="req-card-header">
        <span class="req-icon">&#128211;</span>
        <span class="req-title">UTME Subject Combination</span>
      </div>
      <div class="req-content">
        <ul class="req-list" id="utmeSubjectsContainer">
          <li>Use of English (Compulsory)</li>
        </ul>
      </div>
    </div>

    <!-- 2. O'Level Requirements -->
    <div class="req-card">
      <div class="req-card-header">
        <span class="req-icon">&#127891;</span>
        <span class="req-title">O'Level Requirements</span>
      </div>
      <div class="req-content" id="olevelContainer">
        Loading O'Level requirements...
      </div>
    </div>

    <!-- 3. Direct Entry Requirements -->
    <div class="req-card">
      <div class="req-card-header">
        <span class="req-icon">&#127941;</span>
        <span class="req-title">Direct Entry Requirements</span>
      </div>
      <div class="req-content" id="directEntryContainer">
        Loading Direct Entry requirements...
      </div>
    </div>

    <!-- 4. Accredited Institutions Offering Course -->
    <div class="req-card">
      <div class="req-card-header">
        <span class="req-icon">&#127963;</span>
        <span class="req-title">Accredited Institutions</span>
      </div>
      <div class="req-content">
        <div class="search-box">
          <span class="search-icon">&#128269;</span>
          <input type="text" id="instSearchInput" placeholder="Search institution..." />
        </div>
        <div class="institution-list" id="institutionsContainer"></div>
        <div class="no-inst-msg" id="noInstMsg">No institutions found matching search.</div>
      </div>
    </div>

    <!-- 5. Special Considerations / Remarks -->
    <div class="req-card">
      <div class="req-card-header">
        <span class="req-icon">&#128221;</span>
        <span class="req-title">Special Considerations & Remarks</span>
      </div>
      <div class="req-content">
        <div class="remark-box" id="remarksContainer">
          No special waivers or considerations specified for this course.
        </div>
      </div>
    </div>
  </div>

  <footer class="footer">
    <div class="footer-grid">
        <!-- Column 1: About -->
        <div class="footer-col">
            <p class="footer-about">
               We empower Nigerian students with admission updates, CBT preparation, tutorials, past questions in PDF, and premium educational support.
            </p>
        </div>

        <!-- Column 2: Quick Links -->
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

        <!-- Column 3: Support & Community -->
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

        <!-- Column 4: Social Links -->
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
  <script>
    const ASSETS_FOLDER = './assets/';

    // EXACT filenames as shown in your screenshot
    const BROCHURE_FILES = [
      "Agriculture.pdf",
      "Arts _ Humanities.pdf",
      "Education.pdf",
      "Engineering _ Enviromental _ Technology.pdf",
      "List of Courses (COLLEGES OF EDUCATION).pdf",
      "List of Courses (POLYTECHNICS AND MONOTECHNICS).pdf",
      "Medica_Pharmaceutical Health Science.pdf",
      "Sciences.pdf",
      "Social Management Science.pdf",
      "Specific Entry Requirements.pdf"
    ];

    // Master Database for Accredited Nigerian Institutions
    const institutionDatabase = {
      "Universities": [
        { name: "Ahmadu Bello University (ABU)", tag: "Federal" },
        { name: "Bayero University Kano (BUK)", tag: "Federal" },
        { name: "Federal University of Technology Akure (FUTA)", tag: "Federal" },
        { name: "Federal University of Technology Minna (FUTMINNA)", tag: "Federal" },
        { name: "Federal University of Technology Owerri (FUTO)", tag: "Federal" },
        { name: "Obafemi Awolowo University (OAU)", tag: "Federal" },
        { name: "University of Abuja (UNIABUJA)", tag: "Federal" },
        { name: "University of Benin (UNIBEN)", tag: "Federal" },
        { name: "University of Calabar (UNICAL)", tag: "Federal" },
        { name: "University of Ibadan (UI)", tag: "Federal" },
        { name: "University of Ilorin (UNILORIN)", tag: "Federal" },
        { name: "University of Jos (UNIJOS)", tag: "Federal" },
        { name: "University of Lagos (UNILAG)", tag: "Federal" },
        { name: "University of Maiduguri (UNIMAID)", tag: "Federal" },
        { name: "University of Nigeria Nsukka (UNN)", tag: "Federal" },
        { name: "University of Port Harcourt (UNIPORT)", tag: "Federal" },
        { name: "University of Uyo (UNIUYO)", tag: "Federal" },
        { name: "Usmanu Danfodiyo University (UDUSOK)", tag: "Federal" },
        { name: "Adekunle Ajasin University (AAUA)", tag: "State" },
        { name: "Ambrose Alli University (AAU)", tag: "State" },
        { name: "Chukwuemeka Odumegwu Ojukwu University (COOU)", tag: "State" },
        { name: "Delta State University (DELSU)", tag: "State" },
        { name: "Ekiti State University (EKSU)", tag: "State" },
        { name: "Enugu State University of Science & Tech (ESUT)", tag: "State" },
        { name: "Kaduna State University (KASU)", tag: "State" },
        { name: "Kwara State University (KWASU)", tag: "State" },
        { name: "Lagos State University (LASU)", tag: "State" },
        { name: "Olabisi Onabanjo University (OOU)", tag: "State" },
        { name: "Rivers State University (RSU)", tag: "State" },
        { name: "Afe Babalola University (ABUAD)", tag: "Private" },
        { name: "Babcock University", tag: "Private" },
        { name: "Bells University of Technology", tag: "Private" },
        { name: "Bowen University", tag: "Private" },
        { name: "Covenant University", tag: "Private" },
        { name: "Igbinedion University", tag: "Private" },
        { name: "Lead City University", tag: "Private" },
        { name: "Nile University of Nigeria", tag: "Private" }
      ],
      "Polytechnics": [
        { name: "Auchi Polytechnic", tag: "Federal" },
        { name: "Federal Polytechnic Ado-Ekiti", tag: "Federal" },
        { name: "Federal Polytechnic Bauchi", tag: "Federal" },
        { name: "Federal Polytechnic Bida", tag: "Federal" },
        { name: "Federal Polytechnic Ede", tag: "Federal" },
        { name: "Federal Polytechnic Ilaro", tag: "Federal" },
        { name: "Federal Polytechnic Nekede", tag: "Federal" },
        { name: "Federal Polytechnic Offa", tag: "Federal" },
        { name: "Federal Polytechnic Oko", tag: "Federal" },
        { name: "Yaba College of Technology (YABATECH)", tag: "Federal" },
        { name: "Abraham Adesanya Polytechnic", tag: "State" },
        { name: "Akwa Ibom State Polytechnic", tag: "State" },
        { name: "D.S. Adegbenro ICT Polytechnic", tag: "State" },
        { name: "Institute of Management & Technology (IMT) Enugu", tag: "State" },
        { name: "Kaduna Polytechnic", tag: "Federal" },
        { name: "Kwara State Polytechnic", tag: "State" },
        { name: "Lagos State Polytechnic (LASPOTECH / LASUSTECH)", tag: "State" },
        { name: "Moshood Abiola Polytechnic (MAPOLY)", tag: "State" },
        { name: "Nuhu Bamalli Polytechnic", tag: "State" },
        { name: "Ogun State Polytechnic", tag: "State" },
        { name: "The Polytechnic, Ibadan", tag: "State" }
      ],
      "Colleges": [
        { name: "Adeyemi College of Education, Ondo", tag: "Federal" },
        { name: "Federal College of Education, Abeokuta", tag: "Federal" },
        { name: "Federal College of Education, Kano", tag: "Federal" },
        { name: "Federal College of Education, Katsina", tag: "Federal" },
        { name: "Federal College of Education, Obudu", tag: "Federal" },
        { name: "Federal College of Education (Tech), Akoka", tag: "Federal" },
        { name: "Federal College of Education (Tech), Asaba", tag: "Federal" },
        { name: "Federal College of Education (Tech), Gombe", tag: "Federal" },
        { name: "Alvan Ikoku Federal College of Education", tag: "Federal" },
        { name: "Adeniran Ogunsanya College of Education", tag: "State" },
        { name: "College of Education, Ikere-Ekiti", tag: "State" },
        { name: "College of Education, Warri", tag: "State" },
        { name: "Emmanuel Alayande College of Education", tag: "State" },
        { name: "Nwafor Orizu College of Education", tag: "State" },
        { name: "Sa'adatu Rimi College of Education", tag: "State" }
      ],
      "IEIs": [
        { name: "AFRIHUB ICT Institute", tag: "Private" },
        { name: "Ajewole International College of Tech", tag: "Private" },
        { name: "Calabar Informatics Institute", tag: "Private" },
        { name: "Crown Institute of Higher Education", tag: "Private" },
        { name: "Lagos City Computer College", tag: "Private" },
        { name: "PEFTI Film Institute", tag: "Private" },
        { name: "Wavecrest College of Hospitality", tag: "Private" }
      ]
    };

    // Read Query Parameters
    const routeParts = window.location.pathname.split('/').filter(Boolean).map(part => decodeURIComponent(part));
    const urlParams = new URLSearchParams(window.location.search);
    const institutionParam = routeParts[0] === 'requirements' ? (routeParts[1] || 'Universities') : (urlParams.get('institution') || 'Universities');
    const facultyParam = routeParts[0] === 'requirements' ? (routeParts[2] || 'General') : (urlParams.get('faculty') || 'Selected Course');
    const courseParam = routeParts[0] === 'requirements' ? (routeParts.slice(3).join('/') || 'Selected Course') : (urlParams.get('course') || 'Selected Course');

    // DOM Elements
    const courseTitleDisplay = document.getElementById('courseTitleDisplay');
    const institutionBadge = document.getElementById('institutionBadge');
    const facultyBadge = document.getElementById('facultyBadge');
    const utmeSubjectsContainer = document.getElementById('utmeSubjectsContainer');
    const olevelContainer = document.getElementById('olevelContainer');
    const directEntryContainer = document.getElementById('directEntryContainer');
    const remarksContainer = document.getElementById('remarksContainer');
    const institutionsContainer = document.getElementById('institutionsContainer');
    const instSearchInput = document.getElementById('instSearchInput');
    const noInstMsg = document.getElementById('noInstMsg');

    // Populate Banner Info
    courseTitleDisplay.textContent = courseParam;
    institutionBadge.textContent = institutionParam;
    facultyBadge.textContent = `Faculty of ${facultyParam}`;

    /**
     * Clean raw PDF filename into clean header title
     */
    function cleanFileName(filename) {
      return filename
        .replace(/\.pdf$/i, '')
        .replace(/[-_]/g, ' ')
        .replace(/\b\w/g, l => l.toUpperCase());
    }

    /**
     * Build PDF Card DOM Element
     */
    function createPdfCard(fileName) {
      const filePath = ASSETS_FOLDER + encodeURIComponent(fileName);
      const card = document.createElement('div');
      card.className = 'pdf-card';
      const displayName = cleanFileName(fileName);

      card.innerHTML = `
        <div class="pdf-card-header">
          <div class="pdf-filename">
            <span>&#128196;</span> ${displayName}
          </div>
        </div>
        <div class="pdf-action-bar">
          <a href="${filePath}" download="${fileName}" class="btn-download-pdf">
            &#128190; Download PDF
          </a>
          <a href="${filePath}" target="_blank" class="btn-secondary-link">
            Open Fullscreen &#8599;
          </a>
        </div>
        <div class="pdf-frame-wrapper">
          <iframe src="${filePath}#toolbar=0&navpanes=0&scrollbar=0"></iframe>
        </div>
      `;
      return card;
    }

    /**
     * Load PDF Brochures safely from known array
     */
    function loadAllBrochurePdfs() {
      const container = document.getElementById('pdfListContainer');
      container.innerHTML = '';

      // Check if current faculty matches any file to show relevant brochure first
      const matchedFile = BROCHURE_FILES.find(file => 
        file.toLowerCase().includes(facultyParam.toLowerCase())
      );

      // If there's a direct match for selected faculty, show that first, then others
      let sortedFiles = [...BROCHURE_FILES];
      if (matchedFile) {
        sortedFiles = [matchedFile, ...BROCHURE_FILES.filter(f => f !== matchedFile)];
      }

      sortedFiles.forEach(fileName => {
        container.appendChild(createPdfCard(fileName));
      });
    }

    // Requirements Loader
    function loadCourseRequirements(faculty, course, institutionKey) {
      let utme = ["Use of English (Compulsory)"];
      let olevel = "";
      let directEntry = "";
      let remarks = "";

      const lowerCourse = course.toLowerCase();
      const lowerFaculty = faculty.toLowerCase();

      if (lowerFaculty.includes('medical') || lowerCourse.includes('medicine') || lowerCourse.includes('nursing') || lowerCourse.includes('pharmacy')) {
        utme.push("Physics", "Chemistry", "Biology");
        olevel = "Five (5) SSCE credit passes in English Language, Mathematics, Physics, Chemistry, and Biology at not more than one sitting.";
        directEntry = "Two (2) 'A' Level passes in Physics, Chemistry, and Biology/Zoology. First Degree in relevant biological sciences (Minimum 2:1) accepted.";
        remarks = "Most medical programs do not accept two sittings for O'Level results. Dentistry and Nursing require physics and chemistry without substitution.";
      } else if (lowerFaculty.includes('engineering') || lowerCourse.includes('engineering') || lowerCourse.includes('architecture')) {
        utme.push("Mathematics", "Physics", "Chemistry");
        olevel = "Five (5) SSCE credit passes in English Language, Mathematics, Physics, Chemistry, and any other Science subject.";
        directEntry = "A Level passes in Mathematics and Physics. Higher National Diploma (HND) or National Diploma (ND) with Upper Credit in relevant engineering disciplines.";
        remarks = "Further Mathematics is highly recommended at O'Level for competitive engineering faculties.";
      } else if (lowerFaculty.includes('science') || lowerCourse.includes('computer science') || lowerCourse.includes('biochemistry')) {
        utme.push("Mathematics", "Physics", lowerCourse.includes('bio') || lowerCourse.includes('chem') ? "Biology / Chemistry" : "Chemistry / Computer Studies");
        olevel = "Five (5) SSCE credit passes including English Language, Mathematics, Physics, Chemistry, and Biology/Agricultural Science.";
        directEntry = "Two (2) 'A' Level passes in science subjects including Mathematics and Physics or Chemistry. NCE/ND with Credit passes in relevant fields.";
        remarks = "Computer Science in some institutions accepts Economics as a fourth subject if Mathematics and Physics are cleared.";
      } else if (lowerFaculty.includes('law') || lowerCourse.includes('law')) {
        utme.push("Literature in English", "Any two (2) Arts or Social Science subjects (e.g., Government, CRS/IRS, Economics).");
        olevel = "Five (5) SSCE credit passes in English Language, Literature in English, Mathematics, and any other two Arts or Social Science subjects.";
        directEntry = "Two (2) 'A' Level passes in Arts or Social Science subjects. IJMB/JUPEB passes or First Degree with a minimum of Second Class Lower.";
        remarks = "A credit pass in O'Level Mathematics is strictly compulsory for Law across all Nigerian universities.";
      } else if (lowerFaculty.includes('admin') || lowerFaculty.includes('social') || lowerCourse.includes('accounting') || lowerCourse.includes('economics')) {
        utme.push("Economics", "Mathematics", "Any other Social Science subject (e.g., Government, Commerce, Geography).");
        olevel = "Five (5) SSCE credit passes including English Language, Mathematics, Economics, and two other relevant subjects.";
        directEntry = "Two (2) 'A' Level passes in Economics and one other subject. ND/HND with Credit in Business Administration, Accounting, or Banking & Finance.";
        remarks = "Commerce can replace Economics in specific private and state institutions for Accounting and Business Administration.";
      } else if (lowerFaculty.includes('education')) {
        utme.push("The teaching subject chosen", "Any two (2) relevant Arts, Science, or Social Science subjects.");
        olevel = "Five (5) SSCE credit passes including English Language, Mathematics, and three subjects relevant to the intended teaching specialization.";
        directEntry = "NCE with minimum of Merit pass in target subject combination. ND/HND in relevant field is also accepted.";
        remarks = "A credit pass in Mathematics is compulsory for all Science and Social Science Education courses.";
      } else {
        utme.push("Chemistry", "Biology / Agricultural Science", "Mathematics or Physics");
        olevel = "Five (5) SSCE credit passes in English Language, Mathematics, Chemistry, Biology/Agricultural Science, and Physics.";
        directEntry = "Two (2) 'A' Level passes in Chemistry and Biology/Agricultural Science. NCE/ND in Agriculture with Merit/Credit.";
        remarks = "Candidates must check specific university requirements for potential waivers on Agricultural Science vs. Biology.";
      }

      utmeSubjectsContainer.innerHTML = '';
      utme.forEach(subject => {
        const li = document.createElement('li');
        li.textContent = subject;
        utmeSubjectsContainer.appendChild(li);
      });

      olevelContainer.textContent = olevel;
      directEntryContainer.textContent = directEntry;
      remarksContainer.textContent = remarks;

      renderInstitutions(institutionKey);
    }

    // Render Institutions List
    function renderInstitutions(instKey) {
      let instList = institutionDatabase[instKey] || institutionDatabase["Universities"];
      institutionsContainer.innerHTML = '';

      instList.forEach(item => {
        const div = document.createElement('div');
        div.className = 'inst-item';

        const nameText = typeof item === 'string' ? item : item.name;
        const tagText = typeof item === 'string' ? 'IEI' : item.tag;

        div.innerHTML = `
          <div class="inst-header">
            <span class="inst-name">${nameText}</span>
            <span class="inst-tag">${tagText}</span>
          </div>
          <button class="other-courses-btn" onclick="goToCourses('${encodeURIComponent(nameText)}')">
            Other courses offered &rarr;
          </button>
        `;
        institutionsContainer.appendChild(div);
      });

      filterInstitutions();
    }

    // Live filter search for institutions
    function filterInstitutions() {
      const term = instSearchInput.value.toLowerCase().trim();
      const items = institutionsContainer.getElementsByClassName('inst-item');
      let visibleCount = 0;

      Array.from(items).forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(term)) {
          item.style.display = 'flex';
          visibleCount++;
        } else {
          item.style.display = 'none';
        }
      });

      noInstMsg.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    function goToCourses(selectedInst) {
      window.location.href = `/brochure/${encodeURIComponent(institutionParam)}/${encodeURIComponent(facultyParam)}?selectedInst=${selectedInst}`;
    }

    instSearchInput.addEventListener('input', filterInstitutions);

    function goBack() {
      if (document.referrer && document.referrer.includes(window.location.hostname)) {
        window.history.back();
      } else {
        window.location.href = `/brochure/${encodeURIComponent(institutionParam)}/${encodeURIComponent(facultyParam)}`;
      }
    }

    // Initialize on Load
    document.addEventListener('DOMContentLoaded', () => {
      loadAllBrochurePdfs();
      loadCourseRequirements(facultyParam, courseParam, institutionParam);
    });

    document.getElementById('current-year').textContent = new Date().getFullYear();
    
  </script>
    <script src="/assets/js/disable-copy-paste.js" defer></script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
