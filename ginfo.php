<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        :root { 
            --blue: #003366; 
            --green: #2E8B57; 
            --bg: #f4f6f8;
            --danger: #dc3545;
            --warning: #ffc107;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: var(--bg); 
            color: #333; 
            min-height: 100vh;
        }
        header { 
            height: 60px; 
            background: var(--blue); 
            color: #fff; 
            display: flex; 
            align-items: center; 
            padding: 0 15px; 
            gap: 15px; 
            border-bottom: 4px solid var(--green); 
            position: sticky; 
            top: 0; 
            z-index: 100; 
        }
        .back-btn { 
            font-size: 1.4rem; 
            cursor: pointer; 
            text-decoration: none; 
            color: #fff; 
            background: none;
            border: none;
        }
        
        .container {
            max-width: 500px;
            margin: 20px auto;
            padding: 0 15px;
        }

        .profile-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .avatar-large {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: var(--blue);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.8rem;
            font-weight: bold;
            margin: 0 auto 15px auto;
            overflow: hidden;
            border: 3px solid var(--green);
        }
        .avatar-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--blue);
            margin-bottom: 5px;
        }

        .user-email {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
        }

        .user-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            background: #e8f5e9;
            color: var(--green);
            margin-bottom: 20px;
        }

        .info-group {
            background: #f9fbfd;
            border: 1px solid #e1e8ed;
            border-radius: 10px;
            padding: 15px;
            text-align: left;
            margin-bottom: 20px;
        }

        .info-label {
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
            color: #888;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 0.95rem;
            color: #222;
            word-break: break-word;
        }

        .action-btns {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 25px;
            font-size: 0.95rem;
            font-weight: bold;
            cursor: pointer;
            transition: opacity 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-secondary {
            background: #eee;
            color: #333;
        }
        .btn-warning {
            background: var(--warning);
            color: #222;
        }
        .btn-danger {
            background: var(--danger);
            color: #fff;
        }
        .btn:active {
            opacity: 0.8;
        }

        .loading-state, .error-state {
            padding: 40px 20px;
            text-align: center;
            color: #666;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .modal-title {
            font-size: 1.1rem;
            font-weight: bold;
            color: var(--blue);
            margin-bottom: 12px;
        }
        .modal-textarea {
            width: 100%;
            height: 90px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            resize: none;
            font-family: inherit;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        .modal-actions {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>

    <header>
        <button class="back-btn" onclick="history.back()">❮</button>
        <h3>Member Profile</h3>
    </header>

    <div class="container">
        <div id="profile-card" class="profile-card">
            <div class="loading-state">Loading user information...</div>
        </div>
    </div>

    <!-- Reason Modal -->
    <div id="actionModal" class="modal">
        <div class="modal-content">
            <div id="modalTitle" class="modal-title">Action Reason</div>
            <textarea id="modalReason" class="modal-textarea" placeholder="Provide a reason..."></textarea>
            <div class="modal-actions">
                <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button id="modalSubmitBtn" class="btn btn-danger">Submit</button>
            </div>
        </div>
    </div>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
        import { 
            getFirestore, doc, getDoc, setDoc, deleteDoc, 
            updateDoc, increment, collection, addDoc, serverTimestamp 
        } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";
        import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

        const firebaseConfig = { 
            apiKey: "AIzaSyA0bM6pk1T1peGSS7quvFPEMOMuplnNRNM", 
            authDomain: "flexieduconsult.com.ng", 
            projectId: "waec2026jamb2027" 
        };

        const app = initializeApp(firebaseConfig);
        const db = getFirestore(app);
        const auth = getAuth(app);

        const params = new URLSearchParams(window.location.search);
        const profileUid = params.get('uid');
        const cardEl = document.getElementById('profile-card');

        let activeUser = null;
        let targetUserName = "";
        let targetUserEmail = "";
        let isBlocked = false;

        onAuthStateChanged(auth, async (currentUser) => {
            activeUser = currentUser;

            if (!profileUid) {
                cardEl.innerHTML = `<div class="error-state">No user specified in URL.</div>`;
                return;
            }

            try {
                let name = "";
                let email = "";
                let photoURL = null;
                let bio = "No bio provided.";
                let role = "Member";

                let pSnap = await getDoc(doc(db, "profiles", profileUid));
                if (!pSnap.exists()) {
                    pSnap = await getDoc(doc(db, "users", profileUid));
                }

                if (pSnap.exists()) {
                    const data = pSnap.data();
                    name = data.displayName || data.name || data.userName || data.username || data.fullName || data.full_name || "";
                    email = data.email || "";
                    photoURL = data.photoURL || data.photoUrl || data.avatarUrl || data.image || null;
                    bio = data.bio || data.about || bio;
                    role = data.role || role;
                }

                if (currentUser && currentUser.uid === profileUid) {
                    if (!name) name = currentUser.displayName || (currentUser.email ? currentUser.email.split("@")[0] : "");
                    if (!email) email = currentUser.email || "";
                    if (!photoURL) photoURL = currentUser.photoURL || null;
                }

                if (!name) name = email ? email.split("@")[0] : "Member";
                if (!email) email = "Hidden or not provided";

                targetUserName = name;
                targetUserEmail = email;

                if (currentUser && currentUser.uid !== profileUid) {
                    const blockSnap = await getDoc(doc(db, "users", currentUser.uid, "blockedUsers", profileUid));
                    isBlocked = blockSnap.exists();
                }

                const initial = name.charAt(0).toUpperCase();
                const avatarHTML = photoURL 
                    ? `<div class="avatar-large"><img src="${escapeHTML(photoURL)}" alt="${escapeHTML(name)}"></div>`
                    : `<div class="avatar-large">${initial}</div>`;

                const isSelf = currentUser && currentUser.uid === profileUid;
                const blockText = isBlocked ? `Unblock ${escapeHTML(name)}` : `Block ${escapeHTML(name)}`;

                cardEl.innerHTML = `
                    ${avatarHTML}
                    <div class="user-name">${escapeHTML(name)}</div>
                    <div class="user-email">${escapeHTML(email)}</div>
                    <div class="user-status">● ${escapeHTML(role)}</div>

                    <div class="info-group">
                        <div class="info-label">About / Bio</div>
                        <div class="info-value">${escapeHTML(bio)}</div>
                    </div>

                    <div class="action-btns">
                        ${!isSelf ? `
                            <button class="btn btn-warning" id="reportBtn">Report ${escapeHTML(name)}</button>
                            <button class="btn btn-danger" id="blockBtn">${blockText}</button>
                        ` : ''}
                        <button class="btn btn-secondary" onclick="history.back()">Go Back</button>
                    </div>
                `;

                if (!isSelf) {
                    document.getElementById('reportBtn').addEventListener('click', () => openModal('report'));
                    document.getElementById('blockBtn').addEventListener('click', () => {
                        if (isBlocked) {
                            toggleBlockUser("");
                        } else {
                            openModal('block');
                        }
                    });
                }

            } catch (err) {
                console.error("Profile load error:", err);
                cardEl.innerHTML = `<div class="error-state">Failed to load user profile.</div>`;
            }
        });

        let currentAction = null;

        window.openModal = function(action) {
            if (!activeUser) {
                alert("You must be logged in to perform this action.");
                return;
            }
            currentAction = action;
            const titleEl = document.getElementById('modalTitle');
            const submitBtn = document.getElementById('modalSubmitBtn');
            document.getElementById('modalReason').value = "";

            if (action === 'report') {
                titleEl.textContent = `Report ${targetUserName}`;
                submitBtn.textContent = "Submit Report";
                submitBtn.className = "btn btn-warning";
            } else {
                titleEl.textContent = `Block ${targetUserName}`;
                submitBtn.textContent = "Block User";
                submitBtn.className = "btn btn-danger";
            }

            document.getElementById('actionModal').style.display = 'flex';
        };

        window.closeModal = function() {
            document.getElementById('actionModal').style.display = 'none';
        };

        document.getElementById('modalSubmitBtn').addEventListener('click', async () => {
            const reason = document.getElementById('modalReason').value.trim();
            if (!reason) {
                alert("Please provide a reason.");
                return;
            }

            closeModal();
            if (currentAction === 'report') {
                await handleReport(reason);
            } else if (currentAction === 'block') {
                await toggleBlockUser(reason);
            }
        });

        // --- Core Action Logic ---

        async function handleReport(reason) {
            try {
                // 1. Add Report Entry to Firestore
                await addDoc(collection(db, "reports"), {
                    reportedUid: profileUid,
                    reportedName: targetUserName,
                    reportedEmail: targetUserEmail,
                    reporterUid: activeUser.uid,
                    reporterEmail: activeUser.email || "Unknown",
                    reason: reason,
                    timestamp: serverTimestamp()
                });

                // 2. Increment Report Counter
                const targetRef = doc(db, "users", profileUid);
                await updateDoc(targetRef, {
                    reportCount: increment(1)
                }).catch(async () => {
                    await setDoc(targetRef, { reportCount: 1 }, { merge: true });
                });

                // 3. Queue Background Email Document
                await sendBackgroundEmail("Report", reason);

                alert(`${targetUserName} has been reported.`);
            } catch (err) {
                console.error("Report process error:", err);
                alert("An error occurred while reporting.");
            }
        }

        async function toggleBlockUser(reason) {
            try {
                const blockRef = doc(db, "users", activeUser.uid, "blockedUsers", profileUid);

                if (isBlocked) {
                    await deleteDoc(blockRef);
                    isBlocked = false;
                    alert(`${targetUserName} has been unblocked.`);
                } else {
                    await setDoc(blockRef, {
                        blockedUid: profileUid,
                        blockedName: targetUserName,
                        reason: reason,
                        timestamp: serverTimestamp()
                    });
                    isBlocked = true;

                    // Queue Background Email Document
                    await sendBackgroundEmail("Block", reason);
                    alert(`${targetUserName} has been blocked.`);
                }

                const blockBtn = document.getElementById('blockBtn');
                if (blockBtn) {
                    blockBtn.textContent = isBlocked ? `Unblock ${escapeHTML(targetUserName)}` : `Block ${escapeHTML(targetUserName)}`;
                }
            } catch (err) {
                console.error("Block/Unblock error:", err);
                alert("Could not update block state.");
            }
        }

        // Silent Background Email Queue via Firestore
        async function sendBackgroundEmail(actionType, reason) {
            try {
                await addDoc(collection(db, "mail"), {
                    to: ["support@flexieduconsult.com.ng"],
                    message: {
                        subject: `User ${actionType} Notification: ${targetUserName}`,
                        text: `Action: ${actionType}\nTarget: ${targetUserName} (${profileUid})\nBy: ${activeUser.email || activeUser.uid}\nReason: ${reason}`,
                        html: `
                            <h3>User ${actionType} Recorded</h3>
                            <p><strong>Target User:</strong> ${targetUserName} (${targetUserEmail})</p>
                            <p><strong>Target UID:</strong> ${profileUid}</p>
                            <p><strong>Action By:</strong> ${activeUser.email || 'User'} (${activeUser.uid})</p>
                            <p><strong>Reason:</strong> ${reason}</p>
                            <p><strong>Date:</strong> ${new Date().toLocaleString()}</p>
                        `
                    }
                });
            } catch (e) {
                console.error("Error writing background mail document:", e);
            }
        }

        function escapeHTML(str) {
            if (typeof str !== 'string') return '';
            return str.replace(/[&<>'"]/g, 
                tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag)
            );
        }
    </script>
    <script src="/assets/js/disable-copy-paste.js" defer></script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
