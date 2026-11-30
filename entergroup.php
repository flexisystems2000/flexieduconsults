<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Group Chat</title>
    <style>
        :root { --blue: #003366; --green: #2E8B57; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #fff; padding-bottom: 90px; }
        
        /* HEADER & BLUE BAR NAVIGATION */
        header { 
            height: 60px; 
            background: var(--blue); 
            color: #fff; 
            display: flex; 
            align-items: center; 
            padding: 0 15px; 
            gap: 12px; 
            border-bottom: 4px solid var(--green); 
            position: sticky; 
            top:0; 
            z-index: 100; 
            cursor: pointer;
            user-select: none;
        }
        .back-btn { font-size: 1.4rem; cursor: pointer; text-decoration: none; color: #fff; display: flex; align-items: center; justify-content: center; width: 30px; height: 30px; }
        
        .header-info { flex: 1; display: flex; align-items: center; gap: 10px; overflow: hidden; }
        .header-avatar-small {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.95rem;
            flex-shrink: 0;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.4);
        }
        .header-avatar-small img { width: 100%; height: 100%; object-fit: cover; }
        
        #comment-feed { padding: 15px; display: flex; flex-direction: column; gap: 12px; }
        .msg-row { display: flex; gap: 8px; width: 100%; align-items: flex-start; position: relative; }
        .msg-row.sent { justify-content: flex-end; }
        
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--blue); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem; flex-shrink: 0; overflow: hidden; cursor: pointer; }
        .avatar img { width: 100%; height: 100%; object-fit: cover; }
        
        .msg-bubble { padding: 10px 14px; border-radius: 14px; max-width: 80%; font-size: 0.95rem; position: relative; }
        .sent .msg-bubble { background: var(--blue); color: #fff; border-bottom-right-radius: 2px; }
        .received .msg-bubble { background: #f1f3f5; color: #222; border-bottom-left-radius: 2px; }
        .msg-name { font-size: 0.75rem; font-weight: bold; color: var(--blue); margin-bottom: 4px; cursor: pointer; }
        .msg-name:hover { text-decoration: underline; }

        .msg-deleted { font-style: italic; opacity: 0.75; font-size: 0.88rem; }
        .edited-tag { font-size: 0.7rem; opacity: 0.7; margin-left: 5px; font-style: italic; }

        /* MESSAGE OPTIONS MENU */
        .msg-menu-btn {
            background: transparent;
            border: none;
            color: rgba(255,255,255,0.7);
            font-size: 1.1rem;
            cursor: pointer;
            padding: 0 4px;
            line-height: 1;
            margin-left: 6px;
            vertical-align: middle;
            display: inline-block;
        }
        .msg-menu-btn:hover { color: #fff; }

        .msg-dropdown {
            display: none;
            position: absolute;
            right: 10px;
            top: 100%;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 50;
            min-width: 160px;
            overflow: hidden;
        }
        .msg-dropdown.active { display: block; animation: popUp 0.15s ease-out; }
        .msg-dropdown-item {
            padding: 10px 14px;
            font-size: 0.88rem;
            color: #333;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.15s;
        }
        .msg-dropdown-item:hover { background: #f5f5f5; }
        .msg-dropdown-item.danger { color: #d9534f; }

        /* EDIT BANNER */
        .edit-banner {
            display: none;
            background: #eef4f8;
            border-left: 4px solid var(--blue);
            padding: 8px 12px;
            font-size: 0.85rem;
            color: #333;
            justify-content: space-between;
            align-items: center;
        }
        .edit-banner.active { display: flex; }
        .edit-cancel-btn { background: none; border: none; color: #d9534f; font-weight: bold; cursor: pointer; font-size: 1rem; }

        /* IMAGE GRID LAYOUTS */
        .img-grid { display: grid; gap: 4px; margin-top: 6px; border-radius: 8px; overflow: hidden; cursor: pointer; }
        .img-grid-1 { grid-template-columns: 1fr; }
        .img-grid-2 { grid-template-columns: 1fr 1fr; }
        .img-grid-3 { grid-template-columns: 1fr 1fr; }
        .img-grid-3 .img-item:nth-child(3) { grid-column: span 2; }
        .img-grid-4, .img-grid-more { grid-template-columns: 1fr 1fr; }
        .img-item { position: relative; width: 100%; padding-top: 100%; background: #000; overflow: hidden; }
        .img-grid-1 .img-item { padding-top: 60%; }
        .img-item img { position: absolute; top:0; left:0; width:100%; height:100%; object-fit: cover; }
        .img-more-overlay { position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.6); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; font-weight: bold; }

        /* BOTTOM CONTAINER & PREVIEWS */
        .bottom-container { position: fixed; bottom: 0; left: 0; width: 100%; background: #fff; border-top: 1px solid #ddd; z-index: 10; }
        .preview-bar { display: none; gap: 8px; padding: 10px 10px 0 10px; overflow-x: auto; white-space: nowrap; }
        .preview-bar.active { display: flex; }
        .preview-thumb { position: relative; width: 60px; height: 60px; border-radius: 8px; overflow: hidden; flex-shrink: 0; border: 1px solid #ccc; }
        .preview-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .remove-thumb { position: absolute; top: 2px; right: 2px; background: rgba(0,0,0,0.7); color: #fff; border-radius: 50%; width: 18px; height: 18px; font-size: 12px; display: flex; align-items: center; justify-content: center; cursor: pointer; border: none; }

        /* INPUT BAR & ATTACHMENT POPUP MENU */
        .input-container { position: relative; width: 100%; }
        .input-bar { display: flex; gap: 8px; padding: 10px; align-items: center; }
        .input-bar input[type="text"] { flex: 1; border: 1px solid #ccc; border-radius: 25px; padding: 10px 15px; outline: none; }
        
        .btn-post, .btn-attach { width: 44px; height: 44px; border-radius: 50%; border: none; background: var(--blue); color: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center; user-select: none; -webkit-tap-highlight-color: transparent; flex-shrink: 0; transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .btn-attach { background: #f0f2f5; color: var(--blue); }
        .btn-attach.active { transform: rotate(45deg); background: #e4e6eb; }
        .btn-attach svg { width: 22px; height: 22px; stroke: var(--blue); stroke-width: 2.5; stroke-linecap: round; fill: none; }

        /* POPUP ATTACHMENT MENU */
        .attach-menu { display: none; position: absolute; bottom: 65px; left: 10px; background: #fff; border: 1px solid #e0e0e0; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); padding: 8px 0; z-index: 20; min-width: 150px; }
        .attach-menu.active { display: block; animation: popUp 0.15s ease-out; }
        @keyframes popUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .attach-option { display: flex; align-items: center; gap: 12px; padding: 10px 16px; cursor: pointer; font-size: 0.95rem; color: #333; transition: background 0.2s; user-select: none; }
        .attach-option:hover { background: #f5f5f5; }
        .attach-option svg { width: 22px; height: 22px; fill: none; stroke: var(--blue); stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }

        /* LIGHTBOX OVERLAY */
        .lightbox-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.95); z-index: 1000; justify-content: center; align-items: center; flex-direction: column; overflow: hidden; touch-action: none; }
        .lightbox-modal.active { display: flex; }
        .lightbox-img-wrapper { width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; position: relative; overflow: hidden; }
        .lightbox-img-wrapper img { max-width: 100%; max-height: 100%; object-fit: contain; transform-origin: center center; transition: transform 0.05s linear; user-select: none; -webkit-user-drag: none; }
        .lightbox-close { position: absolute; top: 20px; right: 25px; color: #fff; font-size: 32px; font-weight: bold; cursor: pointer; user-select: none; z-index: 1001; }
        .lightbox-counter { position: absolute; top: 25px; left: 25px; color: rgba(255,255,255,0.8); font-size: 1rem; font-weight: 500; z-index: 1001; }
        .lightbox-nav { position: absolute; top: 50%; transform: translateY(-50%); color: #fff; font-size: 2.5rem; background: rgba(255,255,255,0.15); border: none; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; user-select: none; z-index: 1001; }
        .lightbox-nav.prev { left: 15px; }
        .lightbox-nav.next { right: 15px; }
    </style>
</head>
<body>

    <!-- BLUE HEADER BAR (CLICK TO OPEN GINFO.HTML) -->
    <header id="group-header">
        <a href="groups.php" class="back-btn" id="btn-back">❮</a>
        <div class="header-info">
            <div id="header-avatar" class="header-avatar-small">G</div>
            <div style="overflow: hidden;">
                <h3 id="group-title" style="margin: 0; font-size: 1.05rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Group Chat</h3>
                <span style="font-size: 0.72rem; opacity: 0.85; display: block;">Tap for group info</span>
            </div>
        </div>
    </header>

    <div id="comment-feed"></div>

    <div class="bottom-container">
        <!-- Live Image Previews -->
        <div id="preview-bar" class="preview-bar"></div>

        <!-- Live Editing Banner -->
        <div id="edit-banner" class="edit-banner">
            <span>Editing message...</span>
            <button id="cancel-edit-btn" class="edit-cancel-btn">✕</button>
        </div>

        <div class="input-container">
            <!-- POPUP ATTACHMENT MENU -->
            <div id="attach-menu" class="attach-menu">
                <label for="camera-upload" class="attach-option">
                    <svg viewBox="0 0 24 24">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                        <circle cx="12" cy="13" r="4"></circle>
                    </svg>
                    <span>Camera</span>
                </label>
                <label for="file-upload" class="attach-option">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span>Gallery</span>
                </label>
            </div>

            <!-- INPUT BAR -->
            <div class="input-bar">
                <button type="button" id="btn-attach-toggle" class="btn-attach" title="Attach media">
                    <svg viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </button>
                <input id="chat-msg-input" type="text" placeholder="Type your message...">
                <button id="send-btn" type="button" class="btn-post">➤</button>
            </div>
        </div>
    </div>

    <!-- Hidden File Inputs -->
    <input type="file" id="file-upload" accept="image/*" multiple style="display:none;">
    <input type="file" id="camera-upload" accept="image/*" capture="environment" style="display:none;">

    <!-- LIGHTBOX OVERLAY -->
    <div id="lightbox" class="lightbox-modal">
        <span class="lightbox-close" id="lightbox-close">&times;</span>
        <div class="lightbox-counter" id="lightbox-counter">1 / 1</div>
        <button class="lightbox-nav prev" id="lightbox-prev">&#10094;</button>
        <div class="lightbox-img-wrapper" id="lightbox-wrapper">
            <img id="lightbox-img" src="" alt="Full view">
        </div>
        <button class="lightbox-nav next" id="lightbox-next">&#10095;</button>
    </div>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
        import { getFirestore, collection, addDoc, doc, getDoc, updateDoc, arrayUnion, query, orderBy, onSnapshot, serverTimestamp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";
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
        const groupId = params.get('id');
        const groupName = params.get('name');

        const MAX_FILE_SIZE_MB = 10;
        const CLOUDINARY_CLOUD_NAME = "dwmbgd9jy";
        const CLOUDINARY_PRESET = "my_preset_123"; 

        let isPosting = false; 
        let selectedFiles = []; 
        const profileCache = new Map();
        let currentAuthUser = null;

        // Edit state
        let editingMsgId = null;

        // Lightbox state
        let currentGalleryImages = [];
        let currentGalleryIndex = 0;

        const groupHeaderEl = document.getElementById('group-header');
        const backBtnEl = document.getElementById('btn-back');
        const groupTitleEl = document.getElementById('group-title');
        const headerAvatarEl = document.getElementById('header-avatar');
        
        const attachToggleBtn = document.getElementById('btn-attach-toggle');
        const attachMenu = document.getElementById('attach-menu');
        const fileInput = document.getElementById('file-upload');
        const cameraInput = document.getElementById('camera-upload');
        const sendBtn = document.getElementById('send-btn');
        const chatInput = document.getElementById('chat-msg-input');
        const feed = document.getElementById("comment-feed");
        const previewBar = document.getElementById("preview-bar");
        const editBanner = document.getElementById("edit-banner");
        const cancelEditBtn = document.getElementById("cancel-edit-btn");

        // Lightbox Elements
        const lightbox = document.getElementById('lightbox');
        const lightboxWrapper = document.getElementById('lightbox-wrapper');
        const lightboxImg = document.getElementById('lightbox-img');
        const lightboxCounter = document.getElementById('lightbox-counter');
        const lightboxClose = document.getElementById('lightbox-close');
        const lightboxPrev = document.getElementById('lightbox-prev');
        const lightboxNext = document.getElementById('lightbox-next');

        if (groupTitleEl) {
            groupTitleEl.textContent = groupName || "Group Discussion";
        }

        /* 0. HEADER CLICK -> NAVIGATE TO GINFO.HTML */
        if (groupHeaderEl) {
            groupHeaderEl.addEventListener('click', (e) => {
                // Ignore if back button was clicked specifically
                if (e.target.closest('#btn-back')) return;

                if (groupId) {
                    window.location.href = `ginfo.php?id=${groupId}`;
                }
            });
        }

        if (backBtnEl) {
            backBtnEl.addEventListener('click', (e) => {
                e.stopPropagation(); // Prevents triggering header redirect
            });
        }

        // Fetch live group metadata for the header icon/title
        async function loadGroupHeaderDetails() {
            if (!groupId) return;
            try {
                const groupSnap = await getDoc(doc(db, "groups", groupId));
                if (groupSnap.exists()) {
                    const data = groupSnap.data();
                    if (data.name && groupTitleEl) {
                        groupTitleEl.textContent = data.name;
                    }
                    if (data.icon && headerAvatarEl) {
                        headerAvatarEl.innerHTML = `<img src="${escapeHTML(data.icon)}" alt="Icon">`;
                    } else if (data.name && headerAvatarEl) {
                        headerAvatarEl.textContent = data.name.charAt(0).toUpperCase();
                    }
                }
            } catch (err) {
                console.error("Header group fetch error:", err);
            }
        }

        /* TOGGLE POPUP MENU */
        function toggleAttachMenu() {
            attachMenu.classList.toggle('active');
            attachToggleBtn.classList.toggle('active');
        }

        function closeAttachMenu() {
            attachMenu.classList.remove('active');
            attachToggleBtn.classList.remove('active');
        }

        attachToggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleAttachMenu();
        });

        document.addEventListener('click', (e) => {
            if (!attachMenu.contains(e.target) && !attachToggleBtn.contains(e.target)) {
                closeAttachMenu();
            }
            // Close open message dropdown menus when clicking elsewhere
            if (!e.target.classList.contains('msg-menu-btn')) {
                document.querySelectorAll('.msg-dropdown.active').forEach(d => d.classList.remove('active'));
            }
        });

        const getUsername = () => {
            if (!currentAuthUser) return "Student";
            return currentAuthUser.displayName || (currentAuthUser.email ? currentAuthUser.email.split("@")[0] : "Student");
        };

        async function getUserProfile(uid) {
            if (!uid) return null;
            if (profileCache.has(uid)) return profileCache.get(uid);
            try {
                const pSnap = await getDoc(doc(db, "profiles", uid));
                if (pSnap.exists()) {
                    const data = pSnap.data();
                    profileCache.set(uid, data);
                    return data;
                }
            } catch(e) {
                console.error("Profile fetch error:", e);
            }
            return null;
        }

        /* 1. AUTHENTICATION */
        onAuthStateChanged(auth, (user) => {
            currentAuthUser = user;
            if (groupId) {
                loadGroupHeaderDetails();
                initMessageListener();
            } else {
                console.error("Missing group ID in URL parameters.");
            }
        });

        /* 2. REAL-TIME LISTENER */
        let unsubscribeListener = null;
        function initMessageListener() {
            if (unsubscribeListener) return;

            const q = query(collection(db, "groups", groupId, "messages"), orderBy("timestamp", "asc"));

            unsubscribeListener = onSnapshot(q, async (snapshot) => {
                if (!feed) return;
                
                try {
                    const uidsToFetch = new Set();
                    snapshot.docs.forEach(docSnap => {
                        const msg = docSnap.data();
                        if (msg.senderUid) uidsToFetch.add(msg.senderUid);
                    });
                    await Promise.all(Array.from(uidsToFetch).map(uid => getUserProfile(uid)));

                    let completeFeedHTML = "";

                    for (const docSnap of snapshot.docs) {
                        const msgId = docSnap.id;
                        const msg = docSnap.data();

                        // SKIP IF "DELETED FOR ME"
                        if (currentAuthUser && msg.deletedFor && msg.deletedFor.includes(currentAuthUser.uid)) {
                            continue;
                        }

                        const isSent = currentAuthUser && msg.senderUid === currentAuthUser.uid;
                        const images = msg.imageUrls || (msg.imageUrl ? [msg.imageUrl] : []);
                        
                        let avatarHTML = "";
                        if (!isSent) {
                            const profile = profileCache.get(msg.senderUid);
                            if (profile && profile.photoURL) {
                                avatarHTML = `<div class="avatar profile-link" data-uid="${escapeHTML(msg.senderUid)}"><img src="${escapeHTML(profile.photoURL)}"></div>`;
                            } else {
                                const initial = msg.sender ? msg.sender.charAt(0).toUpperCase() : "U";
                                avatarHTML = `<div class="avatar profile-link" data-uid="${escapeHTML(msg.senderUid)}">${initial}</div>`;
                            }
                        }

                        const serializedImages = encodeURIComponent(JSON.stringify(images));

                        // Check if message was deleted for everyone
                        if (msg.isDeleted) {
                            completeFeedHTML += `
                                <div class="msg-row ${isSent ? 'sent' : 'received'}">
                                    ${avatarHTML}
                                    <div class="msg-bubble">
                                        <div class="msg-text msg-deleted">🚫 This message was deleted</div>
                                    </div>
                                </div>
                            `;
                            continue;
                        }

                        // Options dropdown for sent messages
                        const menuBtnHTML = isSent ? `
                            <button class="msg-menu-btn" data-msg-id="${msgId}">⋮</button>
                            <div class="msg-dropdown" id="dropdown-${msgId}">
                                <div class="msg-dropdown-item btn-edit-msg" data-msg-id="${msgId}" data-text="${escapeHTML(msg.text || '')}">✏️ Edit</div>
                                <div class="msg-dropdown-item btn-delete-me" data-msg-id="${msgId}">🗑️ Delete for me</div>
                                <div class="msg-dropdown-item danger btn-delete-everyone" data-msg-id="${msgId}">🗑️ Delete for everyone</div>
                            </div>
                        ` : '';

                        const editedTagHTML = msg.isEdited ? `<span class="edited-tag">(edited)</span>` : '';

                        completeFeedHTML += `
                            <div class="msg-row ${isSent ? 'sent' : 'received'}">
                                ${avatarHTML}
                                <div class="msg-bubble">
                                    ${!isSent ? `<div class="msg-name profile-link" data-uid="${escapeHTML(msg.senderUid)}">${escapeHTML(msg.sender || 'Anonymous')}</div>` : ''}
                                    ${msg.text ? `<div class="msg-text">${escapeHTML(msg.text)}${editedTagHTML}${menuBtnHTML}</div>` : `${menuBtnHTML}`}
                                    ${renderImageGrid(images, serializedImages)}
                                </div>
                            </div>
                        `;
                    }

                    feed.innerHTML = completeFeedHTML;
                    attachImageClickEvents();
                    attachProfileClickEvents();
                    attachMessageActionEvents();
                    window.scrollTo(0, document.body.scrollHeight);
                } catch (err) {
                    console.error("Snapshot render error:", err);
                }
            });
        }

        function escapeHTML(str) {
            if (typeof str !== 'string') return '';
            return str.replace(/[&<>'"]/g, 
                tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag)
            );
        }

        function renderImageGrid(images, serializedImages) {
            if (!images || !images.length) return '';
            const safeImages = images.map(img => escapeHTML(img));
            const c = safeImages.length;
            
            let gridHTML = "";
            if (c === 1) gridHTML = `<div class="img-grid img-grid-1" data-images="${serializedImages}"><div class="img-item" data-index="0"><img src="${safeImages[0]}"></div></div>`;
            else if (c === 2) gridHTML = `<div class="img-grid img-grid-2" data-images="${serializedImages}"><div class="img-item" data-index="0"><img src="${safeImages[0]}"></div><div class="img-item" data-index="1"><img src="${safeImages[1]}"></div></div>`;
            else if (c === 3) gridHTML = `<div class="img-grid img-grid-3" data-images="${serializedImages}"><div class="img-item" data-index="0"><img src="${safeImages[0]}"></div><div class="img-item" data-index="1"><img src="${safeImages[1]}"></div><div class="img-item" data-index="2"><img src="${safeImages[2]}"></div></div>`;
            else if (c === 4) gridHTML = `<div class="img-grid img-grid-4" data-images="${serializedImages}">${safeImages.map((img, idx) => `<div class="img-item" data-index="${idx}"><img src="${img}"></div>`).join('')}</div>`;
            else gridHTML = `<div class="img-grid img-grid-more" data-images="${serializedImages}">
                <div class="img-item" data-index="0"><img src="${safeImages[0]}"></div>
                <div class="img-item" data-index="1"><img src="${safeImages[1]}"></div>
                <div class="img-item" data-index="2"><img src="${safeImages[2]}"></div>
                <div class="img-item" data-index="3"><img src="${safeImages[3]}"><div class="img-more-overlay">+${c - 4}</div></div>
            </div>`;

            return gridHTML;
        }

        /* 3. MESSAGE EDIT & DELETE ACTIONS */
        function attachMessageActionEvents() {
            // Toggle dropdown
            document.querySelectorAll('.msg-menu-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const msgId = btn.getAttribute('data-msg-id');
                    const dropdown = document.getElementById(`dropdown-${msgId}`);
                    
                    document.querySelectorAll('.msg-dropdown.active').forEach(d => {
                        if (d !== dropdown) d.classList.remove('active');
                    });

                    if (dropdown) dropdown.classList.toggle('active');
                });
            });

            // Edit message click
            document.querySelectorAll('.btn-edit-msg').forEach(item => {
                item.addEventListener('click', (e) => {
                    const msgId = item.getAttribute('data-msg-id');
                    const text = item.getAttribute('data-text');
                    startEditingMessage(msgId, text);
                });
            });

            // Delete for me
            document.querySelectorAll('.btn-delete-me').forEach(item => {
                item.addEventListener('click', async (e) => {
                    const msgId = item.getAttribute('data-msg-id');
                    await deleteForMe(msgId);
                });
            });

            // Delete for everyone
            document.querySelectorAll('.btn-delete-everyone').forEach(item => {
                item.addEventListener('click', async (e) => {
                    const msgId = item.getAttribute('data-msg-id');
                    await deleteForEveryone(msgId);
                });
            });
        }

        function startEditingMessage(msgId, currentText) {
            editingMsgId = msgId;
            chatInput.value = currentText;
            chatInput.focus();
            editBanner.classList.add("active");
        }

        function cancelEditing() {
            editingMsgId = null;
            chatInput.value = "";
            editBanner.classList.remove("active");
        }

        cancelEditBtn.addEventListener("click", cancelEditing);

        async function deleteForMe(msgId) {
            if (!currentAuthUser || !groupId || !msgId) return;
            try {
                const msgRef = doc(db, "groups", groupId, "messages", msgId);
                await updateDoc(msgRef, {
                    deletedFor: arrayUnion(currentAuthUser.uid)
                });
            } catch (err) {
                console.error("Error deleting for me:", err);
            }
        }

        async function deleteForEveryone(msgId) {
            if (!currentAuthUser || !groupId || !msgId) return;
            if (!confirm("Delete this message for everyone in the group?")) return;
            try {
                const msgRef = doc(db, "groups", groupId, "messages", msgId);
                await updateDoc(msgRef, {
                    isDeleted: true,
                    text: "",
                    imageUrls: []
                });
            } catch (err) {
                console.error("Error deleting for everyone:", err);
            }
        }

        /* 4. PROFILE NAVIGATION */
        function attachProfileClickEvents() {
            document.querySelectorAll('.profile-link').forEach(el => {
                el.addEventListener('click', (e) => {
                    const uid = el.getAttribute('data-uid');
                    if (uid) {
                        window.location.href = `chat_info.php?uid=${encodeURIComponent(uid)}`;
                    }
                });
            });
        }

        /* 5. LIGHTBOX & TOUCH GESTURES (SWIPE + PINCH-ZOOM) */
        let scale = 1;
        let startDist = 0;
        let startScale = 1;
        let startX = 0, startY = 0;
        let currentX = 0, currentY = 0;
        let isDragging = false;
        let touchStartTime = 0;
        let lastTapTime = 0;

        function attachImageClickEvents() {
            document.querySelectorAll('.img-grid').forEach(grid => {
                grid.addEventListener('click', (e) => {
                    const item = e.target.closest('.img-item');
                    if (!item) return;

                    const rawImages = grid.getAttribute('data-images');
                    if (!rawImages) return;

                    try {
                        currentGalleryImages = JSON.parse(decodeURIComponent(rawImages));
                        currentGalleryIndex = parseInt(item.getAttribute('data-index') || 0, 10);
                        openLightbox();
                    } catch (err) {
                        console.error("Failed to parse gallery images:", err);
                    }
                });
            });
        }

        function openLightbox() {
            if (!currentGalleryImages.length) return;
            resetZoom();
            updateLightboxView();
            lightbox.classList.add('active');
        }

        function closeLightbox() {
            lightbox.classList.remove('active');
            lightboxImg.src = "";
            resetZoom();
        }

        function updateLightboxView() {
            resetZoom();
            lightboxImg.src = currentGalleryImages[currentGalleryIndex];
            lightboxCounter.textContent = `${currentGalleryIndex + 1} / ${currentGalleryImages.length}`;
            
            if (currentGalleryImages.length <= 1) {
                lightboxPrev.style.display = "none";
                lightboxNext.style.display = "none";
            } else {
                lightboxPrev.style.display = "flex";
                lightboxNext.style.display = "flex";
            }
        }

        function resetZoom() {
            scale = 1;
            currentX = 0;
            currentY = 0;
            applyTransform();
        }

        function applyTransform() {
            lightboxImg.style.transform = `translate(${currentX}px, ${currentY}px) scale(${scale})`;
        }

        function getDistance(touches) {
            const dx = touches[0].clientX - touches[1].clientX;
            const dy = touches[0].clientY - touches[1].clientY;
            return Math.sqrt(dx * dx + dy * dy);
        }

        lightboxWrapper.addEventListener('touchstart', (e) => {
            touchStartTime = Date.now();

            if (e.touches.length === 2) {
                startDist = getDistance(e.touches);
                startScale = scale;
            } else if (e.touches.length === 1) {
                isDragging = true;
                startX = e.touches[0].clientX - currentX;
                startY = e.touches[0].clientY - currentY;

                const now = Date.now();
                if (now - lastTapTime < 300) {
                    if (scale > 1) resetZoom();
                    else {
                        scale = 2.5;
                        applyTransform();
                    }
                }
                lastTapTime = now;
            }
        });

        lightboxWrapper.addEventListener('touchmove', (e) => {
            if (e.touches.length === 2) {
                const dist = getDistance(e.touches);
                scale = Math.min(Math.max(1, startScale * (dist / startDist)), 4);
                applyTransform();
            } else if (e.touches.length === 1 && isDragging) {
                const moveX = e.touches[0].clientX - startX;
                const moveY = e.touches[0].clientY - startY;

                if (scale > 1) {
                    currentX = moveX;
                    currentY = moveY;
                    applyTransform();
                }
            }
        });

        lightboxWrapper.addEventListener('touchend', (e) => {
            isDragging = false;

            if (e.touches.length === 0 && scale === 1) {
                const touchDuration = Date.now() - touchStartTime;

                if (touchDuration < 400 && Math.abs(startX - (e.changedTouches[0]?.clientX || 0)) > 60) {
                    const diffX = startX - (e.changedTouches[0]?.clientX || 0);
                    if (diffX > 0 && currentGalleryImages.length > 1) {
                        currentGalleryIndex = (currentGalleryIndex + 1) % currentGalleryImages.length;
                        updateLightboxView();
                    } else if (diffX < 0 && currentGalleryImages.length > 1) {
                        currentGalleryIndex = (currentGalleryIndex - 1 + currentGalleryImages.length) % currentGalleryImages.length;
                        updateLightboxView();
                    }
                }
            }
        });

        lightboxClose.addEventListener('click', closeLightbox);
        lightboxPrev.addEventListener('click', (e) => {
            e.stopPropagation();
            currentGalleryIndex = (currentGalleryIndex - 1 + currentGalleryImages.length) % currentGalleryImages.length;
            updateLightboxView();
        });

        lightboxNext.addEventListener('click', (e) => {
            e.stopPropagation();
            currentGalleryIndex = (currentGalleryIndex + 1) % currentGalleryImages.length;
            updateLightboxView();
        });

        /* 6. PREVIEW & FILE HANDLING */
        function handleFileSelection(files) {
            closeAttachMenu();
            const validFiles = Array.from(files).filter(f => f.type.startsWith('image/') && f.size <= MAX_FILE_SIZE_MB * 1024 * 1024);
            selectedFiles = [...selectedFiles, ...validFiles];
            renderPreviews();
        }

        if (fileInput) {
            fileInput.addEventListener('click', (e) => { e.target.value = null; });
            fileInput.addEventListener('change', (e) => handleFileSelection(e.target.files || []));
        }

        if (cameraInput) {
            cameraInput.addEventListener('click', (e) => { e.target.value = null; });
            cameraInput.addEventListener('change', (e) => handleFileSelection(e.target.files || []));
        }

        function renderPreviews() {
            if (selectedFiles.length === 0) {
                previewBar.classList.remove("active");
                previewBar.innerHTML = "";
                return;
            }

            previewBar.classList.add("active");
            previewBar.innerHTML = "";

            selectedFiles.forEach((file, index) => {
                const thumb = document.createElement("div");
                thumb.className = "preview-thumb";
                
                const img = document.createElement("img");
                img.src = URL.createObjectURL(file);

                const removeBtn = document.createElement("button");
                removeBtn.className = "remove-thumb";
                removeBtn.textContent = "✕";
                removeBtn.onclick = () => {
                    selectedFiles.splice(index, 1);
                    renderPreviews();
                };

                thumb.appendChild(img);
                thumb.appendChild(removeBtn);
                previewBar.appendChild(thumb);
            });
        }

        /* 7. POST & EDIT LOGIC */
        async function sendChatMessage() {
            if (isPosting) return;

            try {
                if (!groupId || !currentAuthUser) return;

                const message = chatInput ? chatInput.value.trim() : "";

                // IF IN EDIT MODE
                if (editingMsgId) {
                    if (!message) return;
                    isPosting = true;
                    if (sendBtn) {
                        sendBtn.disabled = true;
                        sendBtn.textContent = "...";
                    }

                    const msgRef = doc(db, "groups", groupId, "messages", editingMsgId);
                    await updateDoc(msgRef, {
                        text: message,
                        isEdited: true
                    });

                    cancelEditing();
                    return;
                }

                // NORMAL NEW MESSAGE
                if (!message && selectedFiles.length === 0) return;

                isPosting = true;
                if (sendBtn) {
                    sendBtn.disabled = true;
                    sendBtn.textContent = "...";
                }

                let imageUrls = [];

                if (selectedFiles.length > 0) {
                    for (const file of selectedFiles) {
                        const formData = new FormData();
                        formData.append("file", file);
                        formData.append("upload_preset", CLOUDINARY_PRESET);

                        const res = await fetch(`https://api.cloudinary.com/v1_1/${CLOUDINARY_CLOUD_NAME}/image/upload`, { 
                            method: "POST", 
                            body: formData 
                        });

                        const data = await res.json();
                        if (res.ok && data.secure_url) {
                            imageUrls.push(data.secure_url);
                        } else {
                            console.error("Cloudinary upload failed:", data.error?.message);
                        }
                    }
                }

                await addDoc(collection(db, "groups", groupId, "messages"), {
                    sender: getUsername(),
                    senderUid: currentAuthUser.uid,
                    text: message,
                    imageUrls: imageUrls, 
                    timestamp: serverTimestamp()
                });

                if (chatInput) chatInput.value = "";
                selectedFiles = [];
                renderPreviews();

            } catch (e) {
                console.error("Message send/edit error:", e);
            } finally {
                isPosting = false; 
                if (sendBtn) {
                    sendBtn.disabled = false;
                    sendBtn.textContent = "➤";
                }
            }
        }

        /* 8. SEND EVENTS */
        if (sendBtn) {
            sendBtn.addEventListener("click", (e) => {
                e.preventDefault();
                sendChatMessage();
            });
        }

        if (chatInput) {
            chatInput.addEventListener("keydown", (e) => {
                if (e.key === "Enter" && !e.shiftKey) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    sendChatMessage();
                }
            });
        }
    </script>
    <script src="/assets/js/disable-copy-paste.js" defer></script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
