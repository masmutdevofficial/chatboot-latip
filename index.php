<!DOCTYPE html>
<html lang="id">
<head>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Title Halaman -->
    <title>AI Chat – SMK Islam Ulul Albab</title>

    <!-- Favicon (Logo SMK di tab browser) -->
    <link rel="icon" type="image/png" href="logo-smk.png">
</head>


<style>
/* ====== GLOBAL ====== */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #d4ffda, #b2ffb9, #d9ffe0);
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* ====== CARD CHAT ====== */
.chat-wrapper {
    width: 95%;
    max-width: 420px;
    background: rgba(255, 255, 255, 0.55);
    border-radius: 26px;
    overflow: hidden;
    box-shadow: 0 10px 35px rgba(0,0,0,0.15);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.4);
}

/* ====== HEADER ====== */
.chat-header {
    padding: 18px;
    background: linear-gradient(90deg, #00c853, #00e676);
    font-size: 21px;
    font-weight: 700;
    color: white;
    text-align: center;
    letter-spacing: 0.5px;
    border-bottom: 2px solid rgba(255,255,255,0.25);
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
}

.chat-header img {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: white;
    padding: 2px;
}

/* ====== CHAT BODY ====== */
.chat-body {
    padding: 18px;
    height: 470px;
    overflow-y: auto;
    background: linear-gradient(180deg, #e9ffe9, #dafee2);
}

/* ====== BUBBLE ====== */
.bubble-user, .bubble-bot {
    max-width: 78%;
    padding: 14px 18px;
    margin-bottom: 14px;
    border-radius: 18px;
    font-size: 15px;
    line-height: 1.45;
    animation: fadeIn 0.3s ease;
}

/* USER */
.bubble-user {
    margin-left: auto;
    background: #00c853;
    color: white;
    border-radius: 18px 18px 0 18px;
    box-shadow: 0 2px 8px rgba(0,200,83,0.4);
}

/* BOT */
.bubble-bot {
    background: rgba(255,255,255,0.75);
    border-radius: 18px 18px 18px 0;
    backdrop-filter: blur(12px);
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
}

/* Bot label */
.bot-title {
    font-weight: 600;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.bot-title img {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: white;
    padding: 2px;
}

/* ====== PILIHAN ====== */
.options {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 14px;
}

.option-item {
    padding: 8px 16px;
    border-radius: 18px;
    background: white;
    font-size: 14px;
    border: 1px solid #00e676;
    cursor: pointer;
    transition: 0.25s;
    box-shadow: 0 2px 5px rgba(0,0,0,0.08);
}

.option-item:hover {
    background: #00e676;
    color: white;
    border-color: #00c853;
    box-shadow: 0 3px 8px rgba(0,230,118,0.4);
}

/* ====== INPUT ====== */
.chat-input {
    padding: 14px;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    display: flex;
    gap: 12px;
    border-top: 1px solid #d9ffd9;
}

.chat-input input {
    flex: 1;
    padding: 12px;
    border-radius: 20px;
    border: 1px solid #bbb;
    font-size: 15px;
    background: #ffffffcc;
}

.chat-input input:focus {
    outline: none;
    border-color: #00e676;
    box-shadow: 0 0 6px rgba(0,230,118,0.5);
}

.chat-input button {
    background: #00c853;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: none;
    color: white;
    font-size: 20px;
    cursor: pointer;
    transition: 0.25s;
    box-shadow: 0 3px 10px rgba(0,200,83,0.4);
}

.chat-input button:hover {
    background: #00e676;
    box-shadow: 0 5px 14px rgba(0,230,118,0.6);
}

/* ====== LOGO ====== */
.icon-logo {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    object-fit: cover;
    background: white;
    padding: 3px;
    box-shadow: 0 0 4px rgba(0,0,0,0.2);
}

/* Animasi */
@keyframes fadeIn {
    from { opacity:0; transform: translateY(6px); }
    to { opacity:1; transform: translateY(0); }
}

@media (max-width: 480px) {
    body {
        padding: 0;
        height: auto;
    }

    .chat-wrapper {
        border-radius: 0; 
        height: 100vh;
        max-height: 100vh;
    }

    .chat-body {
        height: calc(100vh - 150px);
    }

    .chat-header {
        font-size: 18px;
    }

    .bubble-user, .bubble-bot {
        font-size: 14px;
    }
}



</style>
</head>
<body>

<div class="chat-wrapper">

    <div class="chat-header">
        CHATBOT SMK ISLAM ULUL ALBAB
    </div>

    <div class="chat-body" id="chatArea">

        <div class="bubble-bot">
            <div class="bot-title">
               <img src="logo-smk.png" class="icon-logo"> Chatbot SMK Ulul Albab

            </div>
            Halo! 👋 Selamat datang di layanan bantuan SMK Islam Ulul Albab.<br>
            Silakan pilih layanan di bawah ini:
        </div>

        <div class="options">
            <div class="option-item" onclick="sendOption('Pendaftaran Siswa Baru')">Pendaftaran Siswa Baru</div>
            <div class="option-item" onclick="sendOption('Jadwal Mata Pelajaran')">Jadwal Mata Pelajaran</div>
            <div class="option-item" onclick="sendOption('Administrasi')">Administrasi</div>
            <div class="option-item" onclick="sendOption('Jurusan')">Jurusan</div>
            <div class="option-item" onclick="sendOption('Guru Piket')">Guru Piket</div>
        </div>

    </div>

    <div class="chat-input">
        <input type="text" id="inputUser" placeholder="Tulis pesanmu…" onkeypress="if(event.key==='Enter') sendMessage()">
        <button onclick="sendMessage()">➤</button>
    </div>

</div>

<script>
function addUserMessage(text) {
    chatArea.innerHTML += `<div class="bubble-user">${text}</div>`;
    chatArea.scrollTop = chatArea.scrollHeight;
}

function addBotMessage(text) {
    chatArea.innerHTML += `
        <div class="bubble-bot">
            <div class="bot-title">
                <span class="icon">★</span> Chatbot SMK Ulul Albab
            </div>
            ${text}
        </div>
    `;
    chatArea.scrollTop = chatArea.scrollHeight;
}

function sendOption(text) {
    addUserMessage(text);
    fetchResponse(text);
}

function sendMessage() {
    let text = document.getElementById("inputUser").value.trim();
    if (!text) return;

    addUserMessage(text);
    document.getElementById("inputUser").value = "";

    fetchResponse(text);
}

function fetchResponse(text) {
    fetch("proses.php?input=" + encodeURIComponent(text))
        .then(res => res.text())
        .then(data => {
            addBotMessage(data);
        })
        .catch(() => {
            addBotMessage("⚠️ Terjadi kesalahan pada server.");
        });
}

let chatArea = document.getElementById("chatArea");
</script>

</body>
</html>
