<style>
    /* Floating Button */
    .chat-btn {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 60px;
        height: 60px;
        background: #2563eb; /* Blue */
        color: white;
        border-radius: 50%;
        text-align: center;
        line-height: 60px;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        z-index: 9999;
        transition: transform 0.3s;
    }
    .chat-btn:hover { transform: scale(1.1); background: #1d4ed8; }

    /* Chat Window */
    .chat-window {
        display: none; /* Hidden by default */
        position: fixed;
        bottom: 90px;
        right: 20px;
        width: 320px;
        height: 450px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 30px rgba(0,0,0,0.2);
        z-index: 9999;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        font-family: 'Segoe UI', sans-serif;
    }

    /* Header */
    .chat-header {
        background: #2563eb;
        color: white;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: bold;
    }
    
    /* Messages Area */
    .chat-body {
        flex: 1;
        padding: 15px;
        overflow-y: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .msg { padding: 10px 15px; border-radius: 10px; font-size: 14px; max-width: 80%; line-height: 1.4; }
    .bot { background: #e2e8f0; color: #333; align-self: flex-start; border-bottom-left-radius: 2px; }
    .user { background: #2563eb; color: white; align-self: flex-end; border-bottom-right-radius: 2px; }

    /* Input Area */
    .chat-input {
        padding: 10px;
        border-top: 1px solid #ddd;
        background: white;
        display: flex;
        gap: 5px;
    }
    .chat-input input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 20px; outline: none; }
    .chat-input button { background: #2563eb; color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; }
    
    /* Loading Dots */
    .typing { font-style: italic; color: #888; font-size: 12px; margin-left: 10px; display: none; }
</style>

<div class="chat-btn" onclick="toggleChat()">
    <i class="fas fa-robot"></i>
</div>

<div class="chat-window" id="aiChatWindow">
    <div class="chat-header">
        <span><i class="fas fa-brain"></i> Aryan AI Assistant</span>
        <span style="cursor:pointer;" onclick="toggleChat()">×</span>
    </div>
    <div class="chat-body" id="chatBody">
        <div class="msg bot">Hello! I am connected to your Pharmacy Database. Ask me about Sales, Stock, or Medicines!</div>
    </div>
    <div class="typing" id="typingInd">AI is thinking...</div>
    <div class="chat-input">
        <input type="text" id="aiInput" placeholder="Ask here..." onkeypress="handleKey(event)">
        <button onclick="sendAI()"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>

<script>
    function toggleChat() {
        var chat = document.getElementById("aiChatWindow");
        if (chat.style.display === "none" || chat.style.display === "") {
            chat.style.display = "flex";
        } else {
            chat.style.display = "none";
        }
    }

    function handleKey(e) { if(e.key === 'Enter') sendAI(); }

    function sendAI() {
        var input = document.getElementById("aiInput");
        var msg = input.value;
        if(msg.trim() === "") return;

        var chatBody = document.getElementById("chatBody");
        
        // Add User Message
        chatBody.innerHTML += `<div class="msg user">${msg}</div>`;
        input.value = "";
        chatBody.scrollTop = chatBody.scrollHeight;
        
        // Show Loading
        document.getElementById("typingInd").style.display = "block";

        // AJAX Request
        fetch('ai_engine.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ question: msg })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById("typingInd").style.display = "none";
            chatBody.innerHTML += `<div class="msg bot">${data.reply}</div>`;
            chatBody.scrollTop = chatBody.scrollHeight;
        })
        .catch(error => {
            document.getElementById("typingInd").style.display = "none";
            chatBody.innerHTML += `<div class="msg bot" style="color:red">Error connecting to brain.</div>`;
        });
    }
</script>