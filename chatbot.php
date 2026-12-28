
<style>
#lenora-chat-button {
    position: fixed;
    bottom: 25px;
    right: 25px;
    background: #580017;
    color: white;
    border: none;
    border-radius: 50px;
    padding: 16px 23px;
    cursor: pointer;
    z-index: 9999;
    font-size: 15px;
    box-shadow: 0 4px 15px #0003;
}

#lenora-chat-box {
    display: none;
    position: fixed;
    bottom: 90px;
    right: 25px;
    width: 340px;
    max-width: calc(100vw - 35px);
    height: 450px;
    background: #fdf8f3;
    border: 1px solid #c7a66a;
    border-radius: 15px;
    overflow: hidden;
    z-index: 9999;
    box-shadow: 0 5px 25px #0003;
    flex-direction: column;
}

#lenora-chat-header {
    background: #580017;
    color: white;
    padding: 17px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

#lenora-chat-header h3 {
    margin: 0;
    font-size: 17px;
}

#lenora-chat-close {
    background: none;
    border: none;
    color: white;
    font-size: 23px;
    cursor: pointer;
}

#lenora-chat-messages {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
}

.lenora-message {
    padding: 11px 13px;
    margin-bottom: 12px;
    border-radius: 12px;
    max-width: 85%;
    font-size: 14px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.lenora-bot {
    background: white;
    color: #333;
    border: 1px solid #eee;
}

.lenora-user {
    background: #580017;
    color: white;
    margin-left: auto;
}

#lenora-chat-form {
    display: flex;
    padding: 12px;
    gap: 8px;
    border-top: 1px solid #e5d8cc;
}

#lenora-chat-input {
    flex: 1;
    min-width: 0;
    padding: 11px;
    border: 1px solid #d6c4b5;
    border-radius: 20px;
    outline: none;
    background: white;
}

#lenora-chat-form button {
    background: #580017;
    color: white;
    border: none;
    border-radius: 20px;
    padding: 0 16px;
    cursor: pointer;
}

#lenora-chat-form button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>

<button id="lenora-chat-button">💬 Chat with Lenora AI</button>

<div id="lenora-chat-box">
    <div id="lenora-chat-header">
        <h3>Lenora AI Assistant</h3>
        <button id="lenora-chat-close" type="button">&times;</button>
    </div>

    <div id="lenora-chat-messages">
        <div class="lenora-message lenora-bot">
            Welcome to Lenora ✨

Your beauty journey starts here.
I'm your personal beauty assistant. How may I help you today? 💕
        </div>
    </div>

    <form id="lenora-chat-form">
        <input
            type="text"
            id="lenora-chat-input"
            placeholder="Ask me anything..."
            autocomplete="off"
            required
        >
        <button type="submit" id="lenora-send-button">Send</button>
    </form>
</div>

<script>
const chatButton = document.getElementById("lenora-chat-button");
const chatBox = document.getElementById("lenora-chat-box");
const closeButton = document.getElementById("lenora-chat-close");
const chatForm = document.getElementById("lenora-chat-form");
const chatInput = document.getElementById("lenora-chat-input");
const chatMessages = document.getElementById("lenora-chat-messages");
const sendButton = document.getElementById("lenora-send-button");

chatButton.addEventListener("click", function () {
    chatBox.style.display = "flex";
    chatButton.style.display = "none";
});

closeButton.addEventListener("click", function () {
    chatBox.style.display = "none";
    chatButton.style.display = "block";
});

function addMessage(message, sender) {
    const messageDiv = document.createElement("div");
    messageDiv.className = "lenora-message " + sender;
    messageDiv.textContent = message;
    chatMessages.appendChild(messageDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

chatForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const message = chatInput.value.trim();
    if (!message) return;

    addMessage(message, "lenora-user");
    chatInput.value = "";
    sendButton.disabled = true;
    sendButton.textContent = "...";
    const typingMessage = document.createElement("div");
    typingMessage.className = "lenora-message lenora-bot";
    typingMessage.textContent = "Lenora AI is typing...";
    chatMessages.appendChild(typingMessage);
    chatMessages.scrollTop = chatMessages.scrollHeight;
    
    try {
        const formData = new FormData();
        formData.append("message", message);

        const response = await fetch("chat-api.php", {
            method: "POST",
            body: formData
        });

        const rawResponse = await response.text();

        let data;

        try {
            data = JSON.parse(rawResponse);
        } catch {
            throw new Error(rawResponse.replace(/<[^>]*>/g, " ").trim().substring(0, 500));
        }

        if (!response.ok) {
            throw new Error(data.error || "Something went wrong.");
        }

        typingMessage.remove();
        addMessage(data.reply, "lenora-bot");

    } catch (error) {
        typingMessage.remove();
        addMessage(error.message, "lenora-bot");
        console.error(error);
    }

    sendButton.disabled = false;
    sendButton.textContent = "Send";
    chatInput.focus();
});
</script>
