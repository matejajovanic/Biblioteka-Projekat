const API = "http://172.20.10.2/library-system/api/";
let root;
let html5QrCode;

/* ================= INIT ================= */

document.addEventListener("DOMContentLoaded", () => {
    root = document.getElementById("root");
    if (!root) return;

    const user = localStorage.getItem("user");

    if (user) {
        try {
            const parsed = JSON.parse(user);
            parsed.role === "admin"
                ? renderAdminDashboard()
                : renderDashboard();
        } catch (e) {
            localStorage.removeItem("user");
            renderLogin();
        }
    } else {
        renderLogin();
    }
});

/* ================= POMOĆNE FUNKCIJE ================= */

function getDeviceInfo() {
    const ua = navigator.userAgent;
    let os = "Unknown OS";
    if (ua.indexOf("Win") != -1) os = "Windows";
    if (ua.indexOf("Mac") != -1) os = "MacOS";
    if (ua.indexOf("Linux") != -1) os = "Linux";
    if (ua.indexOf("Android") != -1) os = "Android";
    if (ua.indexOf("like Mac") != -1) os = "iOS";

    return {
        os: os,
        device_info: navigator.platform + " (" + os + ")"
    };
}

// UNIVERZALNA FUNKCIJA ZA POVRATAK (Rešava Back dugme svuda)
function goHome() {
    if (window.chatInterval) {
        clearInterval(window.chatInterval);
        window.chatInterval = null;
    }
    
    const user = JSON.parse(localStorage.getItem("user"));
    if (user && user.role === "admin") {
        renderAdminDashboard();
    } else {
        renderDashboard();
    }
}

/* ================= LOGIN & LOGOUT ================= */

function renderLogin() {
    root.innerHTML = `
        <div class="container">
            <h2>Library Login</h2>
            <input id="email" type="email" placeholder="Email">
            <input id="password" type="password" placeholder="Password">
            <button onclick="login()">Login</button>
        </div>
    `;
}

async function login() {
    const emailEl = document.getElementById("email");
    const passEl = document.getElementById("password");
    if (!emailEl || !passEl) return;

    const email = emailEl.value.trim();
    const password = passEl.value.trim();

    if (!email || !password) {
        alert("Molimo unesite podatke.");
        return;
    }

    const deviceData = getDeviceInfo();

    try {
        const res = await fetch(API + "users.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ 
                email, 
                password, 
                action: "login",
                device_info: deviceData.device_info 
            })
        });

        const data = await res.json();

        if (res.status === 200) {
            if (data.data.is_active == 0) {
                alert("Vaš nalog je blokiran. Kontaktirajte administratora.");
                return;
            }

            localStorage.setItem("user", JSON.stringify(data.data));
            data.data.role === "admin" ? renderAdminDashboard() : renderDashboard();
        } else {
            alert(data.message || "Pogrešni podaci.");
        }
    } catch (err) {
        console.error(err);
        alert("Greška pri povezivanju sa serverom.");
    }
}

function logout() {
    localStorage.removeItem("user");
    if (window.chatInterval) clearInterval(window.chatInterval);
    renderLogin();
}

/* ================= USER DASHBOARD ================= */

function renderDashboard() {
    const user = JSON.parse(localStorage.getItem('user'));
    if (!user) { renderLogin(); return; }

    root.innerHTML = `
        <div class="container">
            <div class="card">
                <h2>User Panel</h2>
                <p>Dobrodošli, ${user.first_name || user.email}</p>
                
                <button onclick="renderScanner()" style="background-color: #28a745; color: white; font-weight: bold; margin-bottom: 20px;">
                    🔍 Scan Book QR
                </button>

                <button onclick="renderBooks()">Browse Books</button>
                <button onclick="renderLoans()">My Loans</button>
                <button onclick="renderCard()">My Library Card</button>
                <button onclick="renderChat()">Live Chat</button>
                <button onclick="logout()">Logout</button>
            </div>
        </div>
    `;
}

/* ================= USER: BOOKS & LOANS ================= */

async function renderBooks() {
    if (window.chatInterval) clearInterval(window.chatInterval);
    const res = await fetch(API + "books.php");
    const data = await res.json();

    let html = `<div class="container"><h2>Books</h2>`;
    data.data.forEach(book => {
        const qrUrl = window.location.origin + window.location.pathname + `#book-${book.id}`;
        html += `
        <div class="card">
            <b>${book.title}</b><br>
            Author: ${book.author}<br>
            Available: ${book.available_copies}<br><br>
            <img width="120" src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=${encodeURIComponent(qrUrl)}"><br><br>
            <button onclick="borrowBook(${book.id})">Borrow</button>
        </div>`;
    });
    html += `<button onclick="goHome()">Back</button></div>`;
    root.innerHTML = html;
}

async function borrowBook(bookId) {
    const user = JSON.parse(localStorage.getItem("user"));
    const res = await fetch(API + "loans.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ user_id: user.id, book_id: bookId })
    });
    const data = await res.json();
    alert(data.message);
    renderBooks();
}

async function renderLoans() {
    const user = JSON.parse(localStorage.getItem("user"));
    const res = await fetch(API + "loans.php?user_id=" + user.id);
    const data = await res.json();

    let html = `<div class="container"><h2>My Loans</h2>`;
    if (!data.data || data.data.length === 0) {
        html += "<p>No active loans.</p>";
    } else {
        data.data.forEach(l => {
            html += `
            <div class="card">
                <b>${l.title}</b><br>
                Due: ${l.due_date}<br>
                Status: ${l.returned_at ? "Returned" : "Active"}<br>
                ${!l.returned_at ? `<button onclick="returnBook(${l.id})">Return Book</button>` : ""}
            </div>`;
        });
    }
    html += `<button onclick="goHome()">Back</button></div>`;
    root.innerHTML = html;
}

async function returnBook(id) {
    await fetch(API + "loans.php", {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ loan_id: id })
    });
    renderLoans();
}

/* ================= USER: CARD & CHAT ================= */

function renderCard() {
    const user = JSON.parse(localStorage.getItem("user"));
    const qrUrl = window.location.origin + window.location.pathname + `#card-${user.id}`;

    root.innerHTML = `
    <div class="container">
        <h2>My Library Card</h2>
        <div class="card">
            <p><b>Name:</b> ${user.first_name || ''} ${user.last_name || ''}</p>
            <p><b>Email:</b> ${user.email}</p>
            <img width="150" src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(qrUrl)}">
        </div>
        <button onclick="goHome()">Back</button>
    </div>`;
}

function renderChat() {
    if (window.chatInterval) clearInterval(window.chatInterval);

    root.innerHTML = `
    <div class="container">
        <h2>Live Chat</h2>
        <div id="chatBox" class="card" style="height:300px; overflow-y:auto; background:#f9f9f9; padding:10px; border:1px solid #ddd; display:flex; flex-direction:column;"></div>
        <div style="margin-top:10px; display:flex; gap:5px;">
            <input id="chatInput" placeholder="Type a message..." style="flex:1; padding:10px; border-radius:5px; border:1px solid #ccc;">
            <button onclick="sendUserMessage()" style="padding:10px 20px;">Send</button>
        </div>
        <button onclick="goHome()" style="margin-top:15px; width:100%; background:#666; color:white;">Back</button>
    </div>`;

    loadUserMessages();
    window.chatInterval = setInterval(loadUserMessages, 3000);
}

async function loadUserMessages() {
    const user = JSON.parse(localStorage.getItem("user"));
    const box = document.getElementById("chatBox");
    if (!box) {
        if (window.chatInterval) clearInterval(window.chatInterval);
        return;
    }

    try {
        const res = await fetch(API + "chat.php?user_id=" + user.id);
        const data = await res.json();
        if (data && data.data) {
            box.innerHTML = data.data.map(m => `
                <div style="text-align: ${m.sender_role === 'user' ? 'right' : 'left'}; margin-bottom:10px;">
                    <span style="background:${m.sender_role === 'user' ? '#dcf8c6' : '#eee'}; padding:8px 12px; border-radius:12px; display:inline-block; max-width:80%; word-wrap: break-word; color: #333;">
                        ${m.message}
                    </span>
                </div>
            `).join("");
            box.scrollTop = box.scrollHeight;
        }
    } catch (err) { console.error(err); }
}

async function sendUserMessage() {
    const user = JSON.parse(localStorage.getItem("user"));
    const input = document.getElementById("chatInput");
    const msg = input.value.trim();
    if (!msg || !user) return;
    try {
        const response = await fetch(API + "chat.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ user_id: user.id, message: msg, sender_role: "user" })
        });
        if (response.ok) {
            input.value = "";
            loadUserMessages();
        }
    } catch (err) { alert("Neuspešno slanje."); }
}

/* ================= ADMIN DASHBOARD ================= */

function renderAdminDashboard() {
    root.innerHTML = `
        <div class="container">
            <div class="card">
                <h2>Admin Panel</h2>
                <button onclick="renderUsers()">Manage Users</button>
                <button onclick="renderAllLoans()">All Loans</button>
                <button onclick="renderAdminChatList()">User Messages</button>
                <button onclick="renderDeviceLogs()">Device Logs</button>
                <button onclick="renderScanner()">Scan QR Code</button>
                <button onclick="logout()">Logout</button>
            </div>
        </div>
    `;
}

/* ================= ADMIN: USERS ================= */

async function renderUsers() {
    const res = await fetch(API + "users.php");
    const data = await res.json();

    root.innerHTML = `
        <div class="container">
            <h2>Manage Users</h2>
            <table id="usersTable" class="display" style="width:100%">
                <thead>
                    <tr><th>ID</th><th>Email</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    ${data.data.map(u => {
                        const statusText = u.is_active == 1 ? "Aktivan" : "Blokiran";
                        const nextStatus = u.is_active == 1 ? 0 : 1;
                        const btnText = u.is_active == 1 ? "Blokiraj" : "Odblokiraj";
                        return `
                        <tr>
                            <td>${u.id}</td>
                            <td>${u.email}</td>
                            <td style="color:${u.is_active == 1 ? 'green' : 'red'}">${statusText}</td>
                            <td><button onclick="toggleBlock(${u.id}, ${nextStatus})">${btnText}</button></td>
                        </tr>`;
                    }).join("")}
                </tbody>
            </table>
            <button onclick="goHome()">Back</button>
        </div>
    `;
    $('#usersTable').DataTable();
}

async function toggleBlock(userId, newStatus) {
    if(!confirm("Promeniti status korisnika?")) return;
    const res = await fetch(API + "users.php", {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ user_id: userId, is_active: newStatus })
    });
    if(res.ok) renderUsers();
}

/* ================= ADMIN: LOANS & LOGS ================= */

async function renderAllLoans() {
    const res = await fetch(API + "loans.php");
    const data = await res.json();
    root.innerHTML = `
        <div class="container">
            <h2>All System Loans</h2>
            <table id="loansTable" class="display" style="width:100%">
                <thead>
                    <tr><th>User</th><th>Book</th><th>Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                    ${data.data.map(l => `
                        <tr>
                            <td>${l.user_email || 'N/A'}</td>
                            <td>${l.book_title || 'N/A'}</td>
                            <td>${l.loan_date}</td>
                            <td>${l.returned == 1 ? "Returned" : "Active"}</td>
                        </tr>
                    `).join("")}
                </tbody>
            </table>
            <button onclick="goHome()">Back</button>
        </div>
    `;
    $('#loansTable').DataTable();
}

async function renderDeviceLogs() {
    root.innerHTML = `<div class="container"><h2>Učitavanje logova...</h2></div>`;
    try {
        const res = await fetch(API + "device_logs.php");
        const data = await res.json();
        let html = `
            <div class="container">
                <h2>📱 Device Access Logs</h2>
                <table id="logsTable" class="table table-striped" style="width:100%">
                    <thead>
                        <tr><th>Email</th><th>IP</th><th>Uređaj</th><th>OS</th><th>Datum</th></tr>
                    </thead>
                    <tbody>
                        ${data.data.map(log => `
                            <tr>
                                <td>${log.user_email || 'Sistem'}</td>
                                <td>${log.ip_address || '::1'}</td>
                                <td>${log.device_type || 'Nema info'}</td>
                                <td>${log.os || 'Nema info'}</td>
                                <td>${log.accessed_at || 'Nema datuma'}</td>
                            </tr>
                        `).join("")}
                    </tbody>
                </table>
                <button onclick="goHome()">Back</button>
            </div>`;
        root.innerHTML = html;
        if (window.jQuery) $('#logsTable').DataTable();
    } catch (err) { alert("Greška pri učitavanju!"); }
}

/* ================= ADMIN: CHAT ================= */

async function renderAdminChatList() {
    const res = await fetch(API + "users.php");
    const data = await res.json();
    const users = data.data.filter(u => u.role === "user");

    root.innerHTML = `
        <div class="container">
            <h2>User Messages</h2>
            <ul>
                ${users.map(u => `<li>${u.email} <button onclick="openAdminChat(${u.id})">Open Chat</button></li>`).join("")}
            </ul>
            <button onclick="goHome()">Back</button>
        </div>
    `;
}

function openAdminChat(userId) {
    root.innerHTML = `
        <div class="container">
            <h2>Admin Chat</h2>
            <div id="chatBox" class="card" style="height:300px;overflow:auto;padding:10px;background:#f1f1f1;"></div>
            <input id="chatInput" style="width:70%">
            <button onclick="sendAdminMessage(${userId})">Send</button>
            <button onclick="renderAdminChatList()">Back</button>
        </div>
    `;
    loadAdminMessages(userId);
}

async function loadAdminMessages(userId) {
    const res = await fetch(API + "chat.php?user_id=" + userId);
    const data = await res.json();
    const box = document.getElementById("chatBox");
    if(!box) return;
    box.innerHTML = data.data.map(m => `<p><b>${m.sender_role}:</b> ${m.message}</p>`).join("");
    box.scrollTop = box.scrollHeight;
}

async function sendAdminMessage(userId) {
    const input = document.getElementById("chatInput");
    const msg = input.value.trim();
    if (!msg) return;
    await fetch(API + "chat.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ user_id: userId, message: msg, sender_role: "admin" })
    });
    input.value = "";
    loadAdminMessages(userId);
}

/* ================= QR SCANNER LOGIKA ================= */

function renderScanner() {
    if (window.chatInterval) clearInterval(window.chatInterval);
    root.innerHTML = `
        <div class="container">
            <div class="card" style="text-align:center;">
                <h2>QR Scanner</h2>
                <div id="reader" style="width:100%; max-width:400px; margin:20px auto; border: 2px solid #333; background: #000; border-radius: 10px; overflow: hidden;"></div>
                <p id="scan-status">Inicijalizacija kamere...</p>
                <button onclick="stopScanner()">Back to Menu</button>
            </div>
        </div>
    `;
    setTimeout(startScanner, 500);
}

function startScanner() {
    const statusEl = document.getElementById("scan-status");
    
    // Provera da li biblioteka postoji
    if (typeof Html5Qrcode === "undefined") {
        statusEl.innerText = "Greška: Biblioteka nije učitana!";
        return;
    }

    // Ako skener već postoji, prvo ga očisti da ne bi došlo do konflikta
    if (html5QrCode) {
        try {
            html5QrCode.clear();
        } catch (e) {
            console.log("Skener već čist.");
        }
    }

    html5QrCode = new Html5Qrcode("reader");
    const config = { fps: 10, qrbox: { width: 250, height: 250 } };

    const handleScanSuccess = (decodedText) => {
        console.log("Skenirano original:", decodedText);

        // LOGIKA ZA KORISNIKA
        if (decodedText.includes("#card-") || decodedText.startsWith("user:")) {
            const userId = decodedText.includes("#card-") 
                ? decodedText.split("#card-")[1].trim() 
                : decodedText.split(":")[1].trim();
            
            stopScanner(false); 
            fetchUserInfo(userId);
        } 
        // LOGIKA ZA KNJIGU
        else if (decodedText.includes("#book-")) {
            // Uzimamo ID i čistimo ga od razmaka
            const bookId = decodedText.split("#book-")[1].trim();
            
            // OVO JE KLJUČNO ZA TEST: Da vidimo šta šalje bazi
            console.log("Šaljem ID bazi:", bookId);

            stopScanner(false); 
            if (typeof fetchBookInfo === "function") {
                fetchBookInfo(bookId);
            } else {
                alert("Greška: Funkcija fetchBookInfo nije definisana!");
                goHome();
            }
        } 
        else {
            alert("Nepoznat format: " + decodedText);
            stopScanner(true);
        }
    };

    html5QrCode.start({ facingMode: "environment" }, config, handleScanSuccess)
        .catch(() => html5QrCode.start({ facingMode: "user" }, config, handleScanSuccess))
        .catch((err) => { 
            statusEl.innerText = "Greška sa kamerom. Proverite dozvole."; 
            console.error(err);
        });
}

function stopScanner(shouldGoHome = true) {
    if (html5QrCode) {
        // Ako kamera snima, prvo je ugasi pa uradi ostalo
        if (html5QrCode.isScanning) {
            html5QrCode.stop().then(() => {
                html5QrCode.clear();
                if (shouldGoHome) goHome();
            }).catch(err => {
                console.warn("Skener stopiran sa greškom, ali nastavljam...", err);
                html5QrCode.clear();
                if (shouldGoHome) goHome();
            });
        } else {
            // Ako kamera ne snima, samo očisti i idi kući ako treba
            html5QrCode.clear();
            if (shouldGoHome) goHome();
        }
    } else {
        if (shouldGoHome) goHome();
    }
}

async function fetchUserInfo(userId) {
    try {
        const res = await fetch(API + "get_user_details.php?id=" + userId);
        const result = await res.json();
        if (result.status === 200) {
            const user = result.data;
            const modalHtml = `
                <div id="userModal" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); display:flex; align-items:center; justify-content:center; z-index:9999;">
                    <div style="background:white; padding:25px; border-radius:15px; width:90%; max-width:400px; text-align:center;">
                        <h3>🪪 Članska Kartica</h3>
                        <p><b>Ime:</b> ${user.first_name} ${user.last_name}</p>
                        <p><b>Email:</b> ${user.email}</p>
                        <p><b>Status:</b> ${user.is_active == 1 ? 'Aktivan' : 'Blokiran'}</p>
                        <button onclick="document.getElementById('userModal').remove(); goHome();" style="width:100%; padding:10px; background:#333; color:white; border:none; border-radius:5px;">Zatvori</button>
                    </div>
                </div>`;
            document.body.insertAdjacentHTML('beforeend', modalHtml);
        } else { alert("Korisnik nije pronađen."); goHome(); }
    } catch (err) { goHome(); }
}

async function fetchBookInfo(bookId) {
    // Provera da ne otvorimo dva modala istovremeno
    if (document.getElementById('bookModal')) return;

    try {
        const res = await fetch(API + "get_book_details.php?id=" + bookId);
        const result = await res.json();

        if (result.status === 200) {
            const book = result.data;
            const modalHtml = `
                <div id="bookModal" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); display:flex; align-items:center; justify-content:center; z-index:9999; padding:20px;">
                    <div style="background:white; padding:25px; border-radius:15px; width:100%; max-width:400px; text-align:center; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                        <h3 style="margin-top:0;">📖 Informacije o knjizi</h3>
                        <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
                        
                        <div style="text-align:left; font-size: 0.95em; line-height: 1.5;">
                            <p><b>Naslov:</b> ${book.title}</p>
                            <p><b>Autor:</b> ${book.author}</p>
                            <p><b>Opis:</b> ${book.description || 'Nema dostupnog opisa.'}</p>
                            <p><b>Dostupno:</b> ${book.available_copies} primeraka</p>
                        </div>

                        <div style="margin-top:20px; display:flex; gap:10px;">
                            <button onclick="borrowBookFromScanner(${book.id})" style="flex:1; padding:12px; background:#28a745; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:bold;">Pozajmi</button>
                            <button onclick="document.getElementById('bookModal').remove(); goHome();" style="flex:1; padding:12px; background:#666; color:white; border:none; border-radius:8px; cursor:pointer;">Zatvori</button>
                        </div>
                    </div>
                </div>`;
            document.body.insertAdjacentHTML('beforeend', modalHtml);
        } else { 
            alert("Knjiga nije pronađena.");
            goHome(); 
        }
    } catch (err) { 
        console.error("Greška:", err);
        goHome(); 
    }
}

// Pomoćna funkcija da automatski zatvori modal nakon pozajmice
async function borrowBookFromScanner(bookId) {
    await borrowBook(bookId); // Pozivamo tvoju postojeću funkciju
    const modal = document.getElementById('bookModal');
    if (modal) modal.remove();
    goHome();
}
/* ================= GLOBAL EXPORT ================= */
window.login = login;
window.logout = logout;
window.renderBooks = renderBooks;
window.renderLoans = renderLoans;
window.renderCard = renderCard;
window.renderChat = renderChat;
window.sendUserMessage = sendUserMessage;
window.renderAdminDashboard = renderAdminDashboard;
window.renderUsers = renderUsers;
window.toggleBlock = toggleBlock;
window.renderAllLoans = renderAllLoans;
window.renderDeviceLogs = renderDeviceLogs;
window.renderAdminChatList = renderAdminChatList;
window.openAdminChat = openAdminChat;
window.sendAdminMessage = sendAdminMessage;
window.renderScanner = renderScanner;
window.stopScanner = stopScanner;
window.borrowBook = borrowBook;
window.returnBook = returnBook;
window.renderDashboard = renderDashboard;
window.goHome = goHome;