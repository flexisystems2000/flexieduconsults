<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" sizes="32x32" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
<link rel="icon" type="image/png" sizes="16x16" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
<link rel="apple-touch-icon" sizes="180x180" href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Centers | Flexi Tutors</title>
    <style>
        :root { --blue: #003366; --green: #2E8B57; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #fff; }
        
        header { 
            background: var(--blue); color: white; height: 1cm; 
            display: flex; align-items: center; padding: 0 15px; 
            border-bottom: 4px solid var(--green);
        }

        .container { max-width: 500px; margin: 20px auto; width: 90%; }
        
        .selector-card { padding: 20px; border: 1px solid #eee; border-radius: 10px; margin-bottom: 20px; text-align: center; }
        select { width: 100%; padding: 12px; border-radius: 8px; border: 2px solid var(--blue); font-size: 1rem; }

        .center-card { 
            padding: 15px; border-bottom: 1px solid #eee; 
            display: flex; flex-direction: column; gap: 5px;
            animation: slideUp 0.3s ease;
        }
        @keyframes slideUp { from { opacity:0; transform: translateY(10px); } to { opacity:1; transform: translateY(0); } }

        .c-name { color: var(--blue); font-weight: bold; font-size: 1.1rem; }
        .c-addr { color: #555; font-size: 0.9rem; line-height: 1.4; }
        .c-tag { font-size: 0.7rem; color: var(--green); font-weight: bold; text-transform: uppercase; }
        
        #no-results { display: none; text-align: center; color: #999; margin-top: 40px; }
   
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

<header>
    <div style="font-size: 0.85rem; font-weight: bold;">FLEXI TUTORIAL CENTERS</div>
</header>

<div class="container">
    <div class="selector-card">
        <p style="margin-top: 0; font-weight: bold; color: var(--blue);">Where are you located?</p>
        <select id="lga-picker" onchange="fetchNearbyCenters()">
            <option value="">-- Select Local Government --</option>
            <option value="Agege">Agege</option><option value="Ajeromi-Ifelodun">Ajeromi-Ifelodun</option>
            <option value="Alimosho">Alimosho</option><option value="Amuwo-Odofin">Amuwo-Odofin</option>
            <option value="Apapa">Apapa</option><option value="Badagry">Badagry</option>
            <option value="Epe">Epe</option><option value="Eti-Osa">Eti-Osa</option>
            <option value="Ibeju-Lekki">Ibeju-Lekki</option><option value="Ifako-Ijaiye">Ifako-Ijaiye</option>
            <option value="Ikeja">Ikeja</option><option value="Ikorodu">Ikorodu</option>
            <option value="Kosofe">Kosofe</option><option value="Lagos Island">Lagos Island</option>
            <option value="Lagos Mainland">Lagos Mainland</option><option value="Mushin">Mushin</option>
            <option value="Ojo">Ojo</option><option value="Oshodi-Isolo">Oshodi-Isolo</option>
            <option value="Shomolu">Shomolu</option><option value="Surulere">Surulere</option>
        </select>
    </div>

    <div id="results-list"></div>
    <div id="no-results">
        <img src="https://via.placeholder.com/100?text=!" style="opacity: 0.3;">
        <p>No centers found in this L.G.A yet.<br>Check back soon!</p>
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
    
<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getFirestore, collection, query, where, getDocs } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

    const firebaseConfig = {
        apiKey: "AIzaSyA0bM6pk1T1peGSS7quvFPEMOMuplnNRNM",
        authDomain: "flexieduconsult.com.ng",
        projectId: "waec2026jamb2027",
    };

    const app = initializeApp(firebaseConfig);
    const db = getFirestore(app);

    window.fetchNearbyCenters = async () => {
        const lga = document.getElementById('lga-picker').value;
        const list = document.getElementById('results-list');
        const empty = document.getElementById('no-results');

        if(!lga) {
            list.innerHTML = "";
            empty.style.display = "none";
            return;
        }

        list.innerHTML = "<p style='text-align:center;'>Searching...</p>";
        
        // Query Firestore for centers matching the selected LGA
        const q = query(collection(db, "centers"), where("lga", "==", lga));
        const snap = await getDocs(q);

        list.innerHTML = "";
        
        if(snap.empty) {
            empty.style.display = "block";
        } else {
            empty.style.display = "none";
            snap.forEach(doc => {
                const data = doc.data();
                list.innerHTML += `
                    <div class="center-card">
                        <span class="c-tag">L.G.A: ${data.lga}</span>
                        <span class="c-name">${data.name}</span>
                        <span class="c-addr">${data.address}</span>
                    </div>
                `;
            });
        }
    }

    document.getElementById('current-year').textContent = new Date().getFullYear();
            
</script>
    <script src="/assets/js/disable-copy-paste.js" defer></script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
