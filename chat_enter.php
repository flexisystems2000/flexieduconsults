<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Chat Page</title>
    <style>
        :root { --blue: #003366; --green: #2E8B57; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #fff; padding-bottom: 90px; }
        header { height: 60px; background: var(--blue); color: #fff; display: flex; align-items: center; padding: 0 15px; gap: 15px; border-bottom: 4px solid var(--green); position: sticky; top:0; z-index: 100; }
        .back-btn { font-size: 1.4rem; cursor: pointer; text-decoration: none; color: #fff; background: none; border: none; }
        
        #chat-title.profile-link { cursor: pointer; }
        #chat-title.profile-link:hover { text-decoration: underline; }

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
        .edited-tag { font-size: 0.7rem; opacity: 0.7; font-style: italic; margin-left: 5px; }
        .deleted-msg { font-style: italic; opacity: 0.8; }

        /* SENDER ACTIONS MENU */
        .msg-actions-btn { background: none; border: none; color: rgba(255,255,255,0.7); cursor: pointer; font-size: 1.1rem; padding: 0 4px; margin-left: 6px; float: right; line-height: 1; }
        .msg-actions-btn:hover { color: #fff; }
        .msg-menu { display: none; position: absolute; top: 100%; right: 0; background: #fff; color: #333; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 50; min-width: 110px; overflow: hidden; }
        .msg-menu.active { display: block; }
        .msg-menu-item { padding: 8px 14px; font-size: 0.85rem; cursor: pointer; display: flex; align-items: center; gap: 8px; }
        .msg-menu-item:hover { background: #f5f5f5; }
        .msg-menu-item.danger { color: #dc3545; }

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

        /* EDIT BANNER */
        .edit-banner { display: none; background: #eef4f8; padding: 6px 12px; font-size: 0.85rem; color: var(--blue); align-items: center; justify-content: space-between; border-bottom: 1px solid #d0dce5; }
        .edit-banner.active { display: flex; }
        .cancel-edit-btn { background: none; border: none; color: #888; font-size: 1.1rem; cursor: pointer; }

        /* INPUT BAR & ATTACHMENT POPUP MENU */
        .input-container { position: relative; width: 100%; }
        .input-bar { display: flex; gap: 8px; padding: 10px; align-items: center; }
        .input-bar input[type="text"] { flex: 1; border: 1px solid #ccc; border-radius: 25px; padding: 10px 15px; outline: none; }
        .btn-post, .btn-attach { width: 44px; height: 44px; border-radius: 50%; border: none; background: var(--blue); color: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; user-select: none; -webkit-tap-highlight-color: transparent; flex-shrink: 0; transition: transform 0.2s ease; }
        .btn-attach { background: #eee; color: var(--blue); font-weight: bold; font-size: 1.5rem; }
        .btn-attach.active { transform: rotate(45deg); background: #ddd; }

        /* POPUP ATTACHMENT MENU */
        .attach-menu { display: none; position: absolute; bottom: 65px; left: 10px; background: #fff; border: 1px solid #e0e0e0; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); padding: 8px 0; z-index: 20; min-width: 150px; }
        .attach-menu.active { display: block; animation: popUp 0.15s ease-out; }
        @keyframes popUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .attach-option { display: flex; align-items: center; gap: 12px; padding: 10px 16px; cursor: pointer; font-size: 0.95rem; color: #333; transition: background 0.2s; user-select: none; }
        .attach-option:hover { background: #f5f5f5; }
        .attach-option svg { width: 20px; height: 20px; fill: var(--blue); flex-shrink: 0; }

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

        /* DELETE OPTIONS MODAL */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; justify-content: center; align-items: center; }
        .modal-overlay.active { display: flex; }
        .modal-box { background: #fff; border-radius: 12px; width: 85%; max-width: 320px; padding: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); }
        .modal-title { font-weight: bold; font-size: 1.1rem; margin-bottom: 12px; color: #222; }
        .modal-btn { width: 100%; padding: 12px; border: none; background: #f1f3f5; border-radius: 8px; font-size: 0.95rem; margin-bottom: 8px; cursor: pointer; text-align: left; transition: background 0.2s; }
        .modal-btn:hover { background: #e4e7eb; }
        .modal-btn.danger { color: #dc3545; }
        .modal-cancel { width: 100%; padding: 10px; border: none; background: none; color: #666; font-size: 0.9rem; cursor: pointer; text-align: center; margin-top: 4px; }
    </style>
</head>
<body>

    <header>
        <button class="back-btn" onclick="history.back()">❮</button>
        <h3 id="chat-title">Chat</h3>
    </header>

    <div id="comment-feed"></div>

    <div class="bottom-container">
        <!-- Live Image Previews -->
        <div id="preview-bar" class="preview-bar"></div>

        <!-- Edit Indicator Banner -->
        <div id="edit-banner" class="edit-banner">
            <span>Editing message...</span>
            <button id="cancel-edit-btn" class="cancel-edit-btn">✕</button>
        </div>

        <div class="input-container">
            <!-- POPUP ATTACHMENT MENU -->
            <div id="attach-menu" class="attach-menu">
                <label for="camera-upload" class="attach-option">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 4h3l2-2h6l2 2h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm8 3a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 2a3 3 0 1 1 0 6 3 3 0 0 1 0-6z"/>
                    </svg>
                    <span>Camera</span>
                </label>
                <label for="file-upload" class="attach-option">
                    <svg viewBox="0 0 24 24">
                        <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                    </svg>
                    <span>Gallery</span>
                </label>
            </div>

            <!-- INPUT BAR -->
            <div class="input-bar">
                <button type="button" id="btn-attach-toggle" class="btn-attach" title="Attach media">+</button>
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

    <!-- DELETE MODAL -->
    <div id="delete-modal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-title">Delete Message</div>
            <button id="btn-delete-me" class="modal-btn">Delete for me</button>
            <button id="btn-delete-everyone" class="modal-btn danger">Delete for everyone</button>
            <button id="btn-delete-cancel" class="modal-cancel">Cancel</button>
        </div>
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
        const chatId = params.get('id') || params.get('chatId');
        const chatName = params.get('name') || params.get('chatName');
        const receiverUid = params.get('receiverUid') || params.get('uid');

        const MAX_FILE_SIZE_MB = 10;
        const CLOUDINARY_CLOUD_NAME = "dwmbgd9jy";
        const CLOUDINARY_PRESET = "my_preset_123"; 

        let isPosting = false; 
        let selectedFiles = []; 
        const profileCache = new Map();
        let currentAuthUser = null;

        // Edit/Delete state
        let editingMessageId = null;
        let deletingMessageId = null;

        // Lightbox state
        let currentGalleryImages = [];
        let currentGalleryIndex = 0;

        const chatTitleEl = document.getElementById('chat-title');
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

        // Delete Modal Elements
        const deleteModal = document.getElementById('delete-modal');
        const btnDeleteMe = document.getElementById('btn-delete-me');
        const btnDeleteEveryone = document.getElementById('btn-delete-everyone');
        const btnDeleteCancel = document.getElementById('btn-delete-cancel');

        // Lightbox Elements
        const lightbox = document.getElementById('lightbox');
        const lightboxWrapper = document.getElementById('lightbox-wrapper');
        const lightboxImg = document.getElementById('lightbox-img');
        const lightboxCounter = document.getElementById('lightbox-counter');
        const lightboxClose = document.getElementById('lightbox-close');
        const lightboxPrev = document.getElementById('lightbox-prev');
        const lightboxNext = document.getElementById('lightbox-next');

        // SETUP HEADER TITLE WITH PROFILE NAV
        if (chatTitleEl) {
            chatTitleEl.textContent = chatName || "Chat";
            if (receiverUid) {
                chatTitleEl.classList.add('profile-link');
                chatTitleEl.setAttribute('data-uid', receiverUid);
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
            if (!attachMenu.contains(e.target) && e.target !== attachToggleBtn) {
                closeAttachMenu();
            }
            // Close open message option dropdowns when clicking outside
            if (!e.target.closest('.msg-actions-btn')) {
                document.querySelectorAll('.msg-menu.active').forEach(m => m.classList.remove('active'));
            }
        });

        const getUsername = () => {
            if (!currentAuthUser) return "User";
            return currentAuthUser.displayName || (currentAuthUser.email ? currentAuthUser.email.split("@")[0] : "User");
        };

        async function getUserProfile(uid) {
            if (!uid) return null;
            if (profileCache.has(uid)) return profileCache.get(uid);
            try {
                let pSnap = await getDoc(doc(db, "profiles", uid));
                if (!pSnap.exists()) {
                    pSnap = await getDoc(doc(db, "users", uid));
                }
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
            if (chatId) {
                initMessageListener();
            } else {
                console.error("Missing chat ID in URL parameters.");
            }
        });

        /* 2. REAL-TIME LISTENER */
        let unsubscribeListener = null;
        function initMessageListener() {
            if (unsubscribeListener) return;

            const q = query(collection(db, "chats", chatId, "messages"), orderBy("timestamp", "asc"));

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

                        // Skip message if deleted for current user
                        if (msg.deletedFor && currentAuthUser && msg.deletedFor.includes(currentAuthUser.uid)) {
                            continue;
                        }

                        const isSent = currentAuthUser && msg.senderUid === currentAuthUser.uid;
                        const images = msg.isDeleted ? [] : (msg.imageUrls || (msg.imageUrl ? [msg.imageUrl] : []));
                        
                        let avatarHTML = "";
                        if (!isSent) {
                            const profile = profileCache.get(msg.senderUid);
                            if (profile && (profile.photoURL || profile.photoUrl || profile.avatarUrl)) {
                                const photo = profile.photoURL || profile.photoUrl || profile.avatarUrl;
                                avatarHTML = `<div class="avatar profile-link" data-uid="${escapeHTML(msg.senderUid)}"><img src="${escapeHTML(photo)}"></div>`;
                            } else {
                                const initial = msg.sender ? msg.sender.charAt(0).toUpperCase() : "U";
                                avatarHTML = `<div class="avatar profile-link" data-uid="${escapeHTML(msg.senderUid)}">${initial}</div>`;
                            }
                        }

                        const serializedImages = encodeURIComponent(JSON.stringify(images));

                        // Build Message Menu Options for Sender
                        let actionsHTML = "";
                        if (isSent && !msg.isDeleted) {
                            const canEdit = msg.text ? 'true' : 'false';
                            actionsHTML = `
                                <button class="msg-actions-btn" data-msg-id="${msgId}">⋮</button>
                                <div class="msg-menu" id="msg-menu-${msgId}">
                                    ${msg.text ? `<div class="msg-menu-item btn-action-edit" data-msg-id="${msgId}" data-text="${escapeHTML(msg.text)}">✏️ Edit</div>` : ''}
                                    <div class="msg-menu-item danger btn-action-delete" data-msg-id="${msgId}">🗑️ Delete</div>
                                </div>
                            `;
                        }

                        let textHTML = "";
                        if (msg.isDeleted) {
                            textHTML = `<div class="msg-text deleted-msg">🚫 This message was deleted</div>`;
                        } else if (msg.text) {
                            textHTML = `<div class="msg-text">${escapeHTML(msg.text)}${msg.isEdited ? '<span class="edited-tag">(edited)</span>' : ''}</div>`;
                        }

                        completeFeedHTML += `
                            <div class="msg-row ${isSent ? 'sent' : 'received'}" id="msg-row-${msgId}">
                                ${avatarHTML}
                                <div class="msg-bubble">
                                    ${actionsHTML}
                                    ${!isSent ? `<div class="msg-name profile-link" data-uid="${escapeHTML(msg.senderUid)}">${escapeHTML(msg.sender || 'Anonymous')}</div>` : ''}
                                    ${textHTML}
                                    ${renderImageGrid(images, serializedImages)}
                                </div>
                            </div>
                        `;
                    }

                    feed.innerHTML = completeFeedHTML;
                    attachImageClickEvents();
                    attachProfileClickEvents();
                    attachMessageMenuEvents();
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
        function attachMessageMenuEvents() {
            // Toggle dropdown menu
            document.querySelectorAll('.msg-actions-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const msgId = btn.getAttribute('data-msg-id');
                    const menu = document.getElementById(`msg-menu-${msgId}`);
                    
                    document.querySelectorAll('.msg-menu.active').forEach(m => {
                        if (m !== menu) m.classList.remove('active');
                    });
                    if (menu) menu.classList.toggle('active');
                });
            });

            // Edit Action
            document.querySelectorAll('.btn-action-edit').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const msgId = btn.getAttribute('data-msg-id');
                    const text = btn.getAttribute('data-text');
                    
                    editingMessageId = msgId;
                    chatInput.value = text;
                    chatInput.focus();
                    editBanner.classList.add('active');
                    
                    document.querySelectorAll('.msg-menu.active').forEach(m => m.classList.remove('active'));
                });
            });

            // Delete Action
            document.querySelectorAll('.btn-action-delete').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    deletingMessageId = btn.getAttribute('data-msg-id');
                    deleteModal.classList.add('active');
                    document.querySelectorAll('.msg-menu.active').forEach(m => m.classList.remove('active'));
                });
            });
        }

        cancelEditBtn.addEventListener('click', clearEditState);

        function clearEditState() {
            editingMessageId = null;
            chatInput.value = "";
            editBanner.classList.remove('active');
        }

        // Modal Handlers
        btnDeleteCancel.addEventListener('click', () => {
            deleteModal.classList.remove('active');
            deletingMessageId = null;
        });

        btnDeleteMe.addEventListener('click', async () => {
            if (!deletingMessageId || !currentAuthUser) return;
            try {
                const msgRef = doc(db, "chats", chatId, "messages", deletingMessageId);
                await updateDoc(msgRef, {
                    deletedFor: arrayUnion(currentAuthUser.uid)
                });
            } catch (err) {
                console.error("Delete for me error:", err);
            } finally {
                deleteModal.classList.remove('active');
                deletingMessageId = null;
            }
        });

        btnDeleteEveryone.addEventListener('click', async () => {
            if (!deletingMessageId) return;
            try {
                const msgRef = doc(db, "chats", chatId, "messages", deletingMessageId);
                await updateDoc(msgRef, {
                    isDeleted: true,
                    text: "",
                    imageUrls: []
                });
            } catch (err) {
                console.error("Delete for everyone error:", err);
            } finally {
                deleteModal.classList.remove('active');
                deletingMessageId = null;
            }
        });

        /* 4. PROFILE NAVIGATION */
        function attachProfileClickEvents() {
            document.querySelectorAll('.profile-link').forEach(el => {
                if (el.dataset.hasProfileListener) return;
                el.dataset.hasProfileListener = "true";

                el.addEventListener('click', (e) => {
                    const uid = el.getAttribute('data-uid');
                    if (uid) {
                        window.location.href = `chat_info.php?uid=${encodeURIComponent(uid)}`;
                    }
                });
            });
        }

        attachProfileClickEvents();

        /* 5. LIGHTBOX & TOUCH GESTURES */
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

        /* 7. POST / UPDATE LOGIC */
        async function sendChatMessage() {
            if (isPosting) return;

            try {
                if (!chatId || !currentAuthUser) return;

                const message = chatInput ? chatInput.value.trim() : "";

                // EDIT MODE
                if (editingMessageId) {
                    if (!message) return;
                    isPosting = true;
                    
                    const msgRef = doc(db, "chats", chatId, "messages", editingMessageId);
                    await updateDoc(msgRef, {
                        text: message,
                        isEdited: true
                    });

                    clearEditState();
                    return;
                }

                // NEW MESSAGE MODE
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

                await addDoc(collection(db, "chats", chatId, "messages"), {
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
                console.error("Message send/update error:", e);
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
