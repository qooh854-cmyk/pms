<?php
session_start();
if(!isset($_SESSION['username'])){ header("location:index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Analytics Dashboard - Aryan Health</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Cyberpunk / Modern Medical Theme */
        body { background-color: #0f172a; color: #e2e8f0; font-family: 'Segoe UI', sans-serif; display: flex; height: 100vh; margin: 0; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: #1e293b; padding: 20px; display: flex; flex-direction: column; border-right: 1px solid #334155; }
        .sidebar h2 { color: #38bdf8; font-size: 22px; margin-bottom: 40px; }
        .sidebar a { color: #94a3b8; text-decoration: none; padding: 15px; margin-bottom: 10px; border-radius: 8px; transition: 0.3s; display: flex; align-items: center; }
        .sidebar a:hover, .sidebar a.active { background: #334155; color: #fff; }
        .sidebar i { margin-right: 10px; width: 20px; }

        /* Main Chat Area */
        .main { flex: 1; display: flex; flex-direction: column; position: relative; }
        .chat-container { flex: 1; padding: 30px; overflow-y: auto; display: flex; flex-direction: column; gap: 20px; }
        
        /* Messages */
        .message { max-width: 80%; padding: 15px 20px; border-radius: 15px; line-height: 1.6; font-size: 15px; animation: fadeIn 0.3s ease; }
        .bot-msg { align-self: flex-start; background: #1e293b; border-left: 4px solid #38bdf8; color: #e2e8f0; }
        .user-msg { align-self: flex-end; background: #3b82f6; color: white; border-bottom-right-radius: 2px; }
        
        /* Input Area */
        .input-area { padding: 20px; background: #1e293b; border-top: 1px solid #334155; display: flex; gap: 10px; }
        input { flex: 1; padding: 15px; border-radius: 30px; border: 1px solid #475569; background: #0f172a; color: white; outline: none; }
        button { background: #38bdf8; border: none; padding: 0 25px; border-radius: 30px; cursor: pointer; color: #0f172a; font-weight: bold; transition: 0.2s; }
        button:hover { background: #0ea5e9; transform: scale(1.05); }

        /* Suggested Chips */
        .chips { display: flex; gap: 10px; padding: 0 30px 10px; overflow-x: auto; }
        .chip { background: #334155; color: #cbd5e1; padding: 8px 15px; border-radius: 20px; font-size: 13px; cursor: pointer; white-space: nowrap; border: 1px solid #475569; }
        .chip:hover { background: #475569; color: white; border-color: #38bdf8; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2><i class="fas fa-brain"></i> Aryan AI Brain</h2>
        <a href="admin.php"><i class="fas fa-arrow-left"></i> Back to Admin</a>
        <a href="#" class="active"><i class="fas fa-robot"></i> AI Analysis</a>
        <a href="stock.php"><i class="fas fa-boxes"></i> Live Stock</a>
        
        <div style="margin-top: auto; padding: 15px; background: #334155; border-radius: 10px; font-size: 12px;">
            <p style="margin:0; color:#94a3b8;">Status:</p>
            <p style="margin:5px 0 0; color:#4ade80;">● System Online</p>
            <p style="margin:5px 0 0; color:#4ade80;">● Database Connected</p>
        </div>
    </div>

    <div class="main">
        <div class="chat-container" id="chatBox">
            <div class="message bot-msg">
                <strong><i class="fas fa-robot"></i> Aryan AI:</strong><br>
                Hello! I have analyzed your entire Pharmacy Database.<br>
                I can see Sales, Expiry Dates, and Low Stock levels.<br><br>
                What would you like to know?
            </div>
        </div>

        <div class="chips">
            <div class="chip" onclick="askAI('Analyze today\'s sales performance')">💰 Analyze Sales</div>
            <div class="chip" onclick="askAI('Which medicines are expiring soon?')">⚠️ Check Expiry</div>
            <div class="chip" onclick="askAI('What stock do I need to buy urgently?')">📉 Low Stock Report</div>
            <div class="chip" onclick="askAI('Give me a business growth strategy')">🚀 Growth Tips</div>
        </div>

        <div class="input-area">
            <input type="text" id="userInput" placeholder="Ask anything about your pharmacy business..." onkeypress="handleEnter(event)">
            <button onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <script>
        function handleEnter(e) { if(e.key === 'Enter') sendMessage(); }

        function askAI(question) {
            document.getElementById('userInput').value = question;
            sendMessage();
        }

        function sendMessage() {
            var input = document.getElementById('userInput');
            var msg = input.value;
            if(msg.trim() === "") return;

            // 1. Add User Message
            var chatBox = document.getElementById('chatBox');
            chatBox.innerHTML += `<div class="message user-msg">${msg}</div>`;
            input.value = "";
            chatBox.scrollTop = chatBox.scrollHeight;

            // 2. Add Loading Indicator
            var loadingId = "load_" + Date.now();
            chatBox.innerHTML += `<div class="message bot-msg" id="${loadingId}"><i class="fas fa-spinner fa-spin"></i> Analyzing Database...</div>`;
            chatBox.scrollTop = chatBox.scrollHeight;

            // 3. Call Backend AI
            fetch('ai_engine.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ question: msg })
            })
            .then(response => response.json())
            .then(data => {
                // Remove loader and show answer
                document.getElementById(loadingId).remove();
                chatBox.innerHTML += `<div class="message bot-msg"><strong><i class="fas fa-robot"></i> Aryan AI:</strong><br>${data.reply}</div>`;
                chatBox.scrollTop = chatBox.scrollHeight;
            })
            .catch(error => {
                document.getElementById(loadingId).innerHTML = "Error connecting to AI Brain.";
            });
        }
    </script>
</body>
</html>