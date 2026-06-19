@extends('layouts.app')
@section('title', 'AI Chatbot Workspace')

@section('content')
<div class="row g-4 animate-in" style="height: calc(100vh - 170px); min-height: 500px;">
    <!-- Left Column: Preset Prompts -->
    <div class="col-lg-4 d-none d-lg-block">
        <div class="glass-card h-100 d-flex flex-column">
            <div class="card-body p-4">
                <h5 style="font-weight: 800; margin-bottom: 20px; color: var(--text-primary);">
                    <i class="bi bi-robot" style="color: var(--accent);"></i> AI Library Assistant
                </h5>
                <p class="text-secondary" style="font-size: 0.85rem; line-height: 1.5;">This chatbot is equipped with natural language understanding (NLP) and vector similarities. You can inquire in English or नेपाली.</p>
                
                <h6 style="font-weight: 750; margin-top: 24px; margin-bottom: 12px; font-size: 0.88rem;">Try asking about:</h6>
                <div class="d-flex flex-column gap-2">
                    <button class="btn btn-ghost text-start" onclick="applyPrompt('Where is the book Introduction to Algorithms?')" style="font-size: 0.8rem;">
                        🔍 "Where is the book Introduction to Algorithms?"
                    </button>
                    <button class="btn btn-ghost text-start" onclick="applyPrompt('Do I have any overdue books?')" style="font-size: 0.8rem;">
                        📅 "Do I have any overdue books?"
                    </button>
                    <button class="btn btn-ghost text-start" onclick="applyPrompt(' जरिवाना विवरण के छ?')" style="font-size: 0.8rem;">
                        💵 "जरिवाना विवरण के छ?" (Nepal/Fine)
                    </button>
                    <button class="btn btn-ghost text-start" onclick="applyPrompt('सिफारिस गरिएका अनुसन्धान पत्रहरू के के हुन्?')" style="font-size: 0.8rem;">
                        📄 "सिफारिस गरिएका अनुसन्धान पत्रहरू के के हुन्?"
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Interactive Chat Space -->
    <div class="col-lg-8 col-md-12 h-100">
        <div class="glass-card h-100 d-flex flex-column" style="overflow: hidden;">
            <!-- Header -->
            <div class="p-3 border-bottom d-flex align-items-center justify-content-between" style="border-color: var(--border-subtle) !important; background: rgba(255,255,255,0.01);">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 10px; height: 10px; border-radius: 50%; background-color: var(--accent); box-shadow: 0 0 10px var(--accent);"></div>
                    <span style="font-weight: 750; font-size: 0.95rem;">Interactive Session</span>
                </div>
                <small class="text-muted" style="font-size: 0.75rem;">Connected to NLP Engine</small>
            </div>

            <!-- Messages List -->
            <div class="chatbot-messages flex-grow-1 p-4" id="pageChatMessages" style="max-height: none; overflow-y: auto;">
                <div class="chat-msg bot">
                    <div class="chat-bubble">Hello! 👋 I am your Smart Academic Library NLP Assistant. Ask me anything about book catalog locations, active borrowing deadlines, research recommendations, or overdue fines!</div>
                </div>
            </div>

            <!-- Voice Recognition State Alert -->
            <div id="voiceAlert" class="alert-glass success py-2 px-3 mx-4 mb-2 animate-in" style="display: none; font-size: 0.8rem;">
                <i class="bi bi-mic-fill text-danger me-2"></i> Listening... speak into your microphone.
            </div>

            <!-- Input area -->
            <div class="p-3 border-top" style="border-color: var(--border-subtle) !important; background: rgba(0,0,0,0.15);">
                <div class="d-flex gap-2">
                    <button class="btn btn-ghost" id="micBtn" onclick="toggleSpeech()" title="Speech to Text" style="border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; padding: 0;">
                        <i class="bi bi-mic" id="micIcon" style="font-size: 1.2rem;"></i>
                    </button>
                    <input type="text" class="form-control flex-grow-1" id="pageChatInput" placeholder="Write library query..." style="border-radius: 24px !important; padding: 10px 20px !important;" onkeydown="if(event.key==='Enter') sendPageChat()">
                    <button class="btn-primary-glow" onclick="sendPageChat()" style="border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; padding: 0;">
                        <i class="bi bi-send-fill" style="font-size: 1rem;"></i>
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
            appendPageChat('bot', 'Failed to communicate with FastAPI NLP routing.');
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
