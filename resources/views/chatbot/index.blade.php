@extends('layouts.app')
@section('title', 'AI Chatbot Workspace')

@section('content')
<style>
    .chatbot-wrapper-card {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: var(--radius, 16px);
        box-shadow: var(--shadow-card, 0 4px 16px rgba(0, 0, 0, 0.03));
        overflow: hidden;
    }
    .chat-msg {
        display: flex;
        margin-bottom: 16px;
    }
    .chat-msg.bot {
        justify-content: flex-start;
    }
    .chat-msg.user {
        justify-content: flex-end;
    }
    .chat-bubble {
        max-width: 80%;
        padding: 12px 18px;
        border-radius: 16px;
        font-size: 0.88rem;
        line-height: 1.5;
        white-space: pre-wrap;
        word-break: break-word;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }
    .chat-msg.bot .chat-bubble {
        background: #f8fafc;
        color: var(--text-primary, #1e293b);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-bottom-left-radius: 4px;
    }
    .chat-msg.user .chat-bubble {
        background: linear-gradient(135deg, var(--primary, #4f46e5), #6366f1);
        color: #ffffff;
        border-bottom-right-radius: 4px;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }
    .prompt-btn {
        background: #f8fafc;
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 10px;
        color: var(--text-primary, #1e293b);
        padding: 10px 14px;
        font-size: 0.82rem;
        text-align: left;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .prompt-btn:hover {
        background: rgba(79, 70, 229, 0.06);
        border-color: rgba(79, 70, 229, 0.3);
        color: var(--primary, #4f46e5);
        transform: translateY(-1px);
    }
</style>

<div class="row g-4 animate-in" style="height: calc(100vh - 170px); min-height: 500px;">
    <!-- Left Column: Preset Prompts -->
    <div class="col-lg-4 d-none d-lg-block">
        <div class="chatbot-wrapper-card h-100 d-flex flex-column">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: var(--primary, #4f46e5); display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                        <i class="bi bi-robot"></i>
                    </div>
                    <div>
                        <h5 style="font-weight: 800; margin: 0; color: var(--text-primary, #1e293b); font-size: 1.1rem;">AI Library Assistant</h5>
                        <small class="text-muted">Powered by NLP & Vector Search</small>
                    </div>
                </div>
                <p class="text-secondary" style="font-size: 0.84rem; line-height: 1.5;">This assistant helps you quickly discover catalog positions, active deadlines, research citations, and library policies in English or नेपाली.</p>
                
                <h6 style="font-weight: 750; margin-top: 24px; margin-bottom: 12px; font-size: 0.84rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted, #64748b);">Recommended Prompts:</h6>
                <div class="d-flex flex-column gap-2">
                    <button class="prompt-btn" onclick="applyPrompt('Where is the book Introduction to Algorithms?')">
                        🔍 "Where is the book Introduction to Algorithms?"
                    </button>
                    <button class="prompt-btn" onclick="applyPrompt('Do I have any overdue books?')">
                        📅 "Do I have any overdue books?"
                    </button>
                    <button class="prompt-btn" onclick="applyPrompt('जरिवाना विवरण के छ?')">
                        💵 "जरिवाना विवरण के छ?" (Nepal/Fine)
                    </button>
                    <button class="prompt-btn" onclick="applyPrompt('सिफारिस गरिएका अनुसन्धान पत्रहरू के के हुन्?')">
                        📄 "सिफारिस गरिएका अनुसन्धान पत्रहरू के के हुन्?"
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Interactive Chat Space -->
    <div class="col-lg-8 col-md-12 h-100">
        <div class="chatbot-wrapper-card h-100 d-flex flex-column">
            <!-- Header -->
            <div class="p-3 border-bottom d-flex align-items-center justify-content-between" style="border-color: var(--border-subtle, #e2e8f0) !important; background: #ffffff;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 10px; height: 10px; border-radius: 50%; background-color: #10b981; box-shadow: 0 0 10px #10b981;"></div>
                    <span style="font-weight: 750; font-size: 0.95rem; color: var(--text-primary, #1e293b);">Interactive Assistant Session</span>
                </div>
                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1" style="font-size: 0.72rem; font-weight: 600;">Library AI & Database Online</span>
            </div>

            <!-- Messages List -->
            <div class="chatbot-messages flex-grow-1 p-4" id="pageChatMessages" style="max-height: none; overflow-y: auto; background: #fafafa;">
                <div class="chat-msg bot">
                    <div class="chat-bubble">Hello! 👋 I am your Smart Academic Library NLP Assistant. Ask me anything about book catalog locations, active borrowing deadlines, research recommendations, or overdue fines!</div>
                </div>
            </div>

            <!-- Voice Recognition State Alert -->
            <div id="voiceAlert" class="alert alert-success py-2 px-3 mx-4 mb-2 animate-in" style="display: none; font-size: 0.8rem; border-radius: 10px;">
                <i class="bi bi-mic-fill text-danger me-2"></i> Listening... speak into your microphone.
            </div>

            <!-- Input area -->
            <div class="p-3 border-top" style="border-color: var(--border-subtle, #e2e8f0) !important; background: #ffffff;">
                <div class="d-flex gap-2 align-items-center">
                    <button class="btn btn-light border" id="micBtn" onclick="toggleSpeech()" title="Speech to Text" style="border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; padding: 0; color: var(--text-muted, #64748b);">
                        <i class="bi bi-mic" id="micIcon" style="font-size: 1.2rem;"></i>
                    </button>
                    <input type="text" class="form-control flex-grow-1" id="pageChatInput" placeholder="Write library query or book title..." style="border-radius: 24px !important; padding: 10px 20px !important; border: 1px solid var(--border-subtle, #e2e8f0); background: #f8fafc; font-size: 0.88rem;" onkeydown="if(event.key==='Enter') sendPageChat()">
                    <button class="btn btn-primary" onclick="sendPageChat()" style="border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; padding: 0; background: linear-gradient(135deg, var(--primary, #4f46e5), #6366f1); border: none; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);">
                        <i class="bi bi-send-fill" style="font-size: 1rem; color: #ffffff;"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Web Speech API configuration
    let recognition = null;
    let isListening = false;

    if ('webkitSpeechRecognition' in window || 'speechRecognition' in window) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        recognition = new SpeechRecognition();
        recognition.continuous = false;
        recognition.interimResults = false;
        recognition.lang = 'en-US'; // Default

        recognition.onstart = function() {
            isListening = true;
            document.getElementById('micIcon').className = 'bi bi-mic-mute-fill text-danger';
            document.getElementById('voiceAlert').style.display = 'block';
        };

        recognition.onresult = function(event) {
            const resultText = event.results[0][0].transcript;
            document.getElementById('pageChatInput').value = resultText;
        };

        recognition.onerror = function(event) {
            console.error(event.error);
            stopListening();
        };

        recognition.onend = function() {
            stopListening();
        };
    }

    function toggleSpeech() {
        if (!recognition) {
            alert("Speech recognition is not supported in this browser.");
            return;
        }

        if (isListening) {
            recognition.stop();
        } else {
            // Detect if nepali characters are present in previous queries to help direct language
            recognition.start();
        }
    }

    function stopListening() {
        isListening = false;
        document.getElementById('micIcon').className = 'bi bi-mic';
        document.getElementById('voiceAlert').style.display = 'none';
    }

    function applyPrompt(text) {
        document.getElementById('pageChatInput').value = text;
        sendPageChat();
    }

    function sendPageChat() {
        const input = document.getElementById('pageChatInput');
        const msg = input.value.trim();
        if (!msg) return;

        appendPageChat('user', msg);
        input.value = '';

        const typingId = 'page-typing-' + Date.now();
        appendPageChat('bot', '...', typingId);

        fetch('{{ route("chatbot.query") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message: msg })
        })
        .then(r => r.json())
        .then(data => {
            removePageChat(typingId);
            appendPageChat('bot', data.reply || 'Apologies, my intelligence core returned an error.');
        })
        .catch(() => {
            removePageChat(typingId);
            appendPageChat('bot', 'Connection error. Please check your network and try again.');
        });
    }

    function appendPageChat(type, text, id) {
        const container = document.getElementById('pageChatMessages');
        const div = document.createElement('div');
        div.className = 'chat-msg ' + type;
        if (id) div.id = id;
        div.innerHTML = '<div class="chat-bubble">' + escapePageHtml(text) + '</div>';
        container.appendChild(div);
        container.scrollTop = container.scrollHeight;
    }

    function removePageChat(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }

    function escapePageHtml(text) {
        const div = document.createElement('div');
        div.innerText = text;
        return div.innerHTML;
    }
</script>
@endsection
