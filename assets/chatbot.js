class CareConnectChatbot {
    constructor() {
        this.isOpen = false;
        this.messages = [];
        this.init();
    }

    init() {
        // Create chatbot elements
        this.createChatbotElements();

        // Add event listeners
        this.addEventListeners();

        // Add welcome message
        this.addWelcomeMessage();
    }

    // Fixed: Removed 'function' keyword and added 'async'
    async callOpenAI(message) {
        try {
            const response = await fetch("../chatbot_api.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ message })
            });

            const data = await response.json();
            return data.choices[0].message.content;
        } catch (error) {
            console.error("Error:", error);
            return "Désolé, je rencontre un problème technique. Veuillez réessayer plus tard.";
        }
    }

    createChatbotElements() {
        // Check if chatbot already exists
        if (document.getElementById('care-connect-chatbot')) return;

        // Create chatbot container
        const chatbotContainer = document.createElement('div');
        chatbotContainer.id = 'care-connect-chatbot';
        chatbotContainer.className = 'chatbot-container';
        chatbotContainer.innerHTML = `
            <div class="chatbot-toggle" id="chatbotToggle">
                <i class="fas fa-comments"></i>
            </div>
            <div class="chatbot-window" id="chatbotWindow">
                <div class="chatbot-header">
                    <h3>Assistant Virtuel</h3>
                    <button class="chatbot-close" id="chatbotClose">&times;</button>
                </div>
                <div class="chatbot-messages" id="chatbotMessages">
                    <div class="chatbot-typing" id="chatbotTyping">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <div class="chatbot-input">
                    <input type="text" id="chatbotInput" placeholder="Posez votre question..." />
                    <button id="chatbotSend">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        `;

        // Add to body
        document.body.appendChild(chatbotContainer);
    }

    addEventListeners() {
        const toggleBtn = document.getElementById('chatbotToggle');
        const closeBtn = document.getElementById('chatbotClose');
        const sendBtn = document.getElementById('chatbotSend');
        const input = document.getElementById('chatbotInput');
        const window = document.getElementById('chatbotWindow');

        // Toggle chatbot
        toggleBtn.addEventListener('click', () => {
            this.toggleChatbot();
        });

        // Close chatbot
        closeBtn.addEventListener('click', () => {
            this.closeChatbot();
        });

        // Send message on button click
        sendBtn.addEventListener('click', () => {
            this.sendMessage();
        });

        // Send message on Enter key
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.sendMessage();
            }
        });

        // Close chatbot when clicking outside
        document.addEventListener('click', (e) => {
            if (!window.contains(e.target) &&
                !toggleBtn.contains(e.target) &&
                this.isOpen) {
                this.closeChatbot();
            }
        });
    }

    toggleChatbot() {
        const window = document.getElementById('chatbotWindow');
        this.isOpen = !this.isOpen;

        if (this.isOpen) {
            window.classList.add('active');
        } else {
            window.classList.remove('active');
        }
    }

    openChatbot() {
        const window = document.getElementById('chatbotWindow');
        this.isOpen = true;
        window.classList.add('active');
    }

    closeChatbot() {
        const window = document.getElementById('chatbotWindow');
        this.isOpen = false;
        window.classList.remove('active');
    }

    addWelcomeMessage() {
        setTimeout(() => {
            this.addBotMessage(`
                Bonjour !\n
                Je suis votre assistant virtuel Care Connect.
                Comment puis-je vous aider?
                `
            );
        }, 150);
    }

    addUserMessage(text) {
        const messagesContainer = document.getElementById('chatbotMessages');
        const typingIndicator = document.getElementById('chatbotTyping');

        const messageElement = document.createElement('div');
        messageElement.className = 'chatbot-message user';
        messageElement.innerHTML = text;

        // Insert before typing indicator
        messagesContainer.insertBefore(messageElement, typingIndicator);

        // Clear input
        document.getElementById('chatbotInput').value = '';

        // Scroll to bottom
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    addBotMessage(text) {
        const messagesContainer = document.getElementById('chatbotMessages');
        const typingIndicator = document.getElementById('chatbotTyping');

        // Show typing indicator
        typingIndicator.style.display = 'block';
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        // Simulate typing delay
        setTimeout(() => {
            typingIndicator.style.display = 'none';

            const messageElement = document.createElement('div');
            messageElement.className = 'chatbot-message bot';
            messageElement.innerHTML = text;

            // Insert before typing indicator
            messagesContainer.insertBefore(messageElement, typingIndicator);

            // Scroll to bottom
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }, 300);
    }

    sendMessage() {
        const input = document.getElementById('chatbotInput');
        const text = input.value.trim();

        if (text) {
            // Add user message
            this.addUserMessage(text);

            // Process message and get response
            this.processMessage(text);
        }
    }

    // Fixed: Added 'async' to method declaration
    async processMessage(userMessage) {
        // Convert to lowercase for easier matching
        const message = userMessage.toLowerCase();

        // Define responses based on keywords
        let response = await this.callOpenAI(userMessage); 
        // Add bot response
        this.addBotMessage(marked.parse(response).trim());
    }
} // Fixed: Removed extra brace

// Initialize chatbot when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.careConnectChatbot = new CareConnectChatbot();
});

// Export for global use
window.CareConnectChatbot = CareConnectChatbot;