<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flexi Groups</title>
    <style>
        :root { 
            --blue: #003366; 
            --green: #2E8B57; 
            --bg: #f0f2f5; 
            --text: #111b21;
            --subtext: #667781;
            --card-bg: #ffffff;
            --border-color: #e9edef;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background: var(--bg); color: var(--text); padding-bottom: 70px; }
        
        header { 
            position: sticky; 
            top: 0; 
            z-index: 999; 
            height: 60px; 
            background: var(--blue); 
            border-bottom: 4px solid var(--green); 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 0 20px; 
            color: #fff; 
            font-weight: 700; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .container { width: min(700px, 94%); margin: 20px auto; }
        
        .create-box { 
            background: var(--card-bg); 
            border-radius: 16px; 
            padding: 20px; 
            box-shadow: 0 2px 12px rgba(0,0,0,.04); 
            border: 1px solid var(--border-color);
        }

        .create-box h3 {
            font-size: 1.1rem;
            color: var(--blue);
            margin-bottom: 12px;
        }

        .modern-input { 
            width: 100%; 
            height: 48px; 
            padding: 0 16px; 
            border: 1.5px solid var(--border-color); 
            border-radius: 10px; 
            margin-bottom: 10px; 
            outline: none; 
            font-size: 0.95rem;
            transition: border-color 0.2s ease;
        }

        .modern-input:focus { border-color: var(--blue); }

        textarea.modern-input {
            height: 70px;
            padding: 12px 16px;
            resize: none;
            font-family: inherit;
        }

        /* Image Upload Styling */
        .icon-upload-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        .file-label {
            background: #eef2f5;
            color: var(--blue);
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px dashed var(--blue);
            transition: background 0.2s;
        }
        .file-label:hover { background: #e1e8f0; }
        .preview-img {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            display: none;
            border: 2px solid var(--blue);
        }

        .btn-create { 
            width: 100%; 
            background: var(--blue); 
            color: #fff; 
            border: none; 
            border-radius: 10px; 
            padding: 12px; 
            font-weight: 700; 
            cursor: pointer; 
            transition: background 0.2s;
        }
        .btn-create:disabled { opacity: 0.6; cursor: not-allowed; }
        .btn-create:hover:not(:disabled) { opacity: 0.95; }

        .nav-tabs { display: flex; gap: 10px; margin-top: 18px; }
        .tab-btn { 
            flex: 1; 
            border: none; 
            cursor: pointer; 
            border-radius: 10px; 
            background: #e4e6eb; 
            color: var(--subtext); 
            padding: 10px; 
            font-weight: 700; 
            text-align: center; 
            text-decoration: none; 
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .tab-btn.active { background: var(--blue); color: #fff; }

        .group-list { 
            background: var(--card-bg); 
            margin-top: 18px; 
            border-radius: 16px; 
            overflow: hidden; 
            box-shadow: 0 2px 12px rgba(0,0,0,.04); 
            border: 1px solid var(--border-color);
        }

        .item { 
            display: flex; 
            align-items: center; 
            gap: 14px;
            padding: 14px 18px; 
            border-bottom: 1px solid var(--border-color); 
            transition: background 0.2s;
        }
        .item:last-child { border-bottom: none; }
        .item:hover { background: #f8f9fa; }

        .group-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            overflow: hidden;
            background-size: cover;
            background-position: center;
        }

        .group-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .group-info {
            flex: 1;
            min-width: 0;
        }

        .group-title {
            color: var(--text);
            font-size: 0.98rem;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .group-desc {
            font-size: 0.82rem;
            color: var(--subtext);
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .group-meta {
            font-size: 0.72rem;
            color: #8696a0;
            margin-top: 3px;
        }

        .btn-action { 
            border: none; 
            cursor: pointer; 
            background: var(--green); 
            color: #fff; 
            padding: 8px 18px; 
            border-radius: 20px; 
            font-weight: 700; 
            text-decoration: none; 
            font-size: 0.78rem; 
            letter-spacing: 0.5px;
            flex-shrink: 0;
            transition: transform 0.1s, opacity 0.2s;
        }
        .btn-action:active { transform: scale(0.96); }
        .btn-enter { background: var(--blue); }
    </style>
</head>
<body>

    <header>
        <span>Flexi Group Hub</span>
    </header>

    <div class="container">
        <div class="create-box">
            <h3>Start a Discussion</h3>
            <input id="new-group-name" type="text" class="modern-input" placeholder="Group Name (e.g., JAMB Mathematics 2027)">
            <textarea id="new-group-desc" class="modern-input" placeholder="Group Description (e.g., Daily practice questions & solutions)"></textarea>
            
            <!-- Group Icon Selection & Preview -->
            <div class="icon-upload-wrapper">
                <label for="group-icon-file" class="file-label">📷 Choose Group Icon</label>
                <input type="file" id="group-icon-file" accept="image/*" style="display: none;" onchange="handleFileSelect(event)">
                <img id="icon-preview" class="preview-img" alt="Preview">
            </div>

            <button id="btn-submit" class="btn-create" onclick="handleCreateGroup()">CREATE GROUP</button>
            
            <div class="nav-tabs">
                <a href="groups.php" class="tab-btn active">GROUPS</a>
                <a href="chat.php" class="tab-btn">CHATS</a>
            </div>
        </div>

        <div id="group-list-container" class="group-list">
            <div style="padding: 24px; text-align: center; color: var(--subtext);">Loading discussion groups...</div>
        </div>
    </div>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
        import { getFirestore, collection, addDoc, doc, getDoc, getDocs, query, orderBy, onSnapshot, serverTimestamp, setDoc } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";
        import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

        const firebaseConfig = { apiKey: "AIzaSyA0bM6pk1T1peGSS7quvFPEMOMuplnNRNM", authDomain: "flexieduconsult.com.ng", projectId: "waec2026jamb2027" };
        const app = initializeApp(firebaseConfig);
        const db = getFirestore(app);
        const auth = getAuth(app);

        // Optional Cloudinary Config (If unset, falls back to Base64 data URLs)
        const CLOUDINARY_UPLOAD_PRESET = "YOUR_UNSIGNED_PRESET"; // Replace if using Cloudinary
        const CLOUDINARY_CLOUD_NAME = "YOUR_CLOUD_NAME";       // Replace if using Cloudinary

        let selectedBase64Icon = "";
        let joinedGroupIds = new Set();

        onAuthStateChanged(auth, async (user) => {
            if (!user) { window.location.href = "login.php"; return; }
            await loadJoinedGroups(user.uid);
            loadGroups();
        });

        // Convert selected image to Base64 / Local Preview
        window.handleFileSelect = (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (event) => {
                selectedBase64Icon = event.target.result;
                const preview = document.getElementById("icon-preview");
                preview.src = selectedBase64Icon;
                preview.style.display = "block";
            };
            reader.readAsDataURL(file);
        };

        // Cloudinary Upload Helper (Falls back to Base64 string if unset)
        async function uploadGroupIcon(fileInput) {
            const file = fileInput.files[0];
            if (!file) return selectedBase64Icon || "";

            // Use Cloudinary if configured
            if (CLOUDINARY_CLOUD_NAME !== "YOUR_CLOUD_NAME" && CLOUDINARY_UPLOAD_PRESET !== "YOUR_UNSIGNED_PRESET") {
                const formData = new FormData();
                formData.append("file", file);
                formData.append("upload_preset", CLOUDINARY_UPLOAD_PRESET);

                const res = await fetch(`https://api.cloudinary.com/v1_1/${CLOUDINARY_CLOUD_NAME}/image/upload`, {
                    method: "POST",
                    body: formData
                });
                const data = await res.json();
                return data.secure_url || selectedBase64Icon;
            }

            // Fallback to compressed Base64 URL
            return selectedBase64Icon;
        }

        async function loadJoinedGroups(uid) {
            joinedGroupIds.clear();
            const snap = await getDocs(collection(db, "groups"));
            for (const g of snap.docs) {
                const memberDoc = await getDoc(doc(db, "groups", g.id, "members", uid));
                if (memberDoc.exists()) joinedGroupIds.add(g.id);
            }
        }

        // Generate consistent background color based on group name
        function getAvatarColor(str) {
            const colors = ['#003366', '#2E8B57', '#6b21a8', '#0284c7', '#d97706', '#be123c', '#0d9488'];
            let hash = 0;
            for (let i = 0; i < str.length; i++) hash = str.charCodeAt(i) + ((hash << 5) - hash);
            return colors[Math.abs(hash) % colors.length];
        }

        // Get 1-2 letter initials from group title
        function getInitials(name) {
            if (!name) return "G";
            const parts = name.trim().split(" ");
            if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase();
            return name.substring(0, 2).toUpperCase();
        }

        function loadGroups() {
            onSnapshot(query(collection(db, "groups"), orderBy("createdAt", "desc")), (snapshot) => {
                const container = document.getElementById("group-list-container");
                if (snapshot.empty) {
                    container.innerHTML = `<div style="padding: 24px; text-align: center; color: var(--subtext);">No active groups yet. Create one above!</div>`;
                    return;
                }
                
                container.innerHTML = "";
                snapshot.forEach((groupDoc) => {
                    const group = groupDoc.data();
                    const groupId = groupDoc.id;
                    const joined = joinedGroupIds.has(groupId);
                    const description = group.description || "No description available.";

                    // Fallback to colored initials avatar if groupIcon is absent
                    let avatarHTML = "";
                    if (group.icon) {
                        avatarHTML = `<div class="group-avatar"><img src="${group.icon}" alt="${group.name}"></div>`;
                    } else {
                        const bgColor = getAvatarColor(group.name);
                        const initials = getInitials(group.name);
                        avatarHTML = `<div class="group-avatar" style="background-color: ${bgColor};">${initials}</div>`;
                    }

                    container.innerHTML += `
                        <div class="item">
                            ${avatarHTML}
                            <div class="group-info">
                                <div class="group-title">${group.name}</div>
                                <div class="group-desc">${description}</div>
                                <div class="group-meta">Admin: ${group.creatorName}</div>
                            </div>
                            <button class="btn-action ${joined ? 'btn-enter' : ''}" onclick="openGroup('${groupId}', '${encodeURIComponent(group.name)}', ${joined})">
                                ${joined ? 'ENTER' : 'JOIN'}
                            </button>
                        </div>
                    `;
                });
            });
        }

        window.handleCreateGroup = async () => {
            const nameInput = document.getElementById("new-group-name");
            const descInput = document.getElementById("new-group-desc");
            const fileInput = document.getElementById("group-icon-file");
            const btnSubmit = document.getElementById("btn-submit");

            const groupName = nameInput.value.trim();
            const groupDesc = descInput.value.trim();

            if (!groupName) return;

            btnSubmit.disabled = true;
            btnSubmit.innerText = "CREATING...";

            try {
                const iconUrl = await uploadGroupIcon(fileInput);

                await addDoc(collection(db, "groups"), {
                    name: groupName,
                    description: groupDesc,
                    icon: iconUrl,
                    creatorName: auth.currentUser.displayName || auth.currentUser.email.split("@")[0],
                    createdAt: serverTimestamp()
                });

                // Reset Form
                nameInput.value = "";
                descInput.value = "";
                fileInput.value = "";
                selectedBase64Icon = "";
                document.getElementById("icon-preview").style.display = "none";
            } catch (err) {
                console.error("Error creating group: ", err);
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.innerText = "CREATE GROUP";
            }
        };

        window.openGroup = async (id, encodedName, isJoined) => {
            if (!isJoined) {
                await setDoc(doc(db, "groups", id, "members", auth.currentUser.uid), {
                    uid: auth.currentUser.uid,
                    joinedAt: serverTimestamp()
                });
            }
            window.location.href = `entergroup.php?id=${id}&name=${encodedName}`;
        };
    </script>
    <script src="/assets/js/disable-copy-paste.js" defer></script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
