@php
    $chatHistory = session('chat_history', []);
    $chatGreeting = 'Hi '.Str::of(auth()->user()->name)->explode(' ')->first().'! I can check which rooms are free, show your schedule and help you '
        .(auth()->user()->role === 'admin' ? 'book rooms' : 'request rooms').'. What do you need?';
    $chatSuggestions = auth()->user()->role === 'admin'
        ? ['Which rooms are free right now?', 'Book a room for tomorrow', "What's on today?", 'How do booking requests work?']
        : ['Which rooms are free right now?', 'Request a room for tomorrow', "What's on my schedule today?", 'How do booking requests work?'];
@endphp

<style>
    #chat-widget .chat-suggestions { display: flex; flex-wrap: wrap; gap: 6px; }
    #chat-widget .chat-suggestion {
        padding: 5px 10px; font-size: 0.72rem; font-family: inherit; cursor: pointer;
        color: var(--text-color); background: var(--bg-color);
        border: 1px solid var(--lined-color); border-radius: 14px;
    }
    #chat-widget .chat-suggestion:hover { border-color: var(--main-color); color: #fff; }
    #chat-widget .chat-typing { align-self: flex-start; display: flex; gap: 4px; padding: 10px 12px; background: var(--bg-color); border-radius: 4px; }
    #chat-widget .chat-typing span { width: 6px; height: 6px; border-radius: 50%; background: var(--muted-color); animation: chat-typing 1.2s infinite ease-in-out; }
    #chat-widget .chat-typing span:nth-child(2) { animation-delay: 0.15s; }
    #chat-widget .chat-typing span:nth-child(3) { animation-delay: 0.3s; }
    @keyframes chat-typing { 0%, 80%, 100% { opacity: 0.3; transform: translateY(0); } 40% { opacity: 1; transform: translateY(-3px); } }
    #chat-widget .chat-header-button { cursor: pointer; background: none; border: none; color: inherit; padding: 0; line-height: 1; display: flex; align-items: center; opacity: 0.85; }
    #chat-widget .chat-header-button:hover { opacity: 1; }
    #chat-widget .chat-counter { font-size: 0.65rem; color: var(--muted-color); text-align: right; padding: 0 10px 6px; }
</style>

<!-- Floating Chat Button -->
<button type="button" aria-label="Open AI assistant" onclick="openChatWidget()" style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; border-radius: 50%; background: var(--main-color); color: white; border: none; font-size: 24px; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 9998; display: flex; align-items: center; justify-content: center;">
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
</button>

<!-- AI Chat Widget -->
<div id="chat-widget" role="dialog" aria-label="LATARSMART AI assistant" style="position: fixed; bottom: 20px; right: 20px; width: 340px; background: var(--sec-bg-color); border: 1px solid var(--lined-color); border-radius: 8px; display: none; flex-direction: column; z-index: 9999; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
    <div style="padding: 12px; background: var(--main-color); color: white; font-weight: bold; border-radius: 8px 8px 0 0; display: flex; justify-content: space-between; align-items: center; gap: 10px;">
        <span>LATARSMART AI</span>
        <span style="display: flex; gap: 12px; align-items: center;">
            <button type="button" class="chat-header-button" aria-label="Clear chat" title="Clear chat" onclick="clearChat()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
            </button>
            <button type="button" class="chat-header-button" aria-label="Close AI assistant" style="font-size: 1.2rem;" onclick="document.getElementById('chat-widget').style.display='none'">&times;</button>
        </span>
    </div>
    <div id="chat-messages" aria-live="polite" style="height: 300px; overflow-y: auto; padding: 12px; display: flex; flex-direction: column; gap: 8px; font-size: 0.85rem; color: var(--text-color);"></div>
    <div style="padding: 10px 10px 4px; border-top: 1px solid var(--lined-color); display: flex;">
        <input type="text" id="chat-input" maxlength="{{ \App\Http\Controllers\ApiChatController::MESSAGE_MAX_LENGTH }}" placeholder="Ask about rooms or bookings..." autocomplete="off" style="flex: 1; min-width: 0; background: var(--bg-color); border: 1px solid var(--lined-color); color: var(--text-color); padding: 8px; border-radius: 4px; outline: none;">
        <button type="button" onclick="sendChatMessage()" style="margin-left: 8px; background: var(--main-color); color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer;">Send</button>
    </div>
    <div class="chat-counter" id="chat-counter"></div>
</div>

<script>
    const chatSavedHistory = {{ Js::from($chatHistory) }};
    const chatSuggestions = {{ Js::from($chatSuggestions) }};
    const chatGreeting = {{ Js::from($chatGreeting) }};
    const chatMaxLength = {{ \App\Http\Controllers\ApiChatController::MESSAGE_MAX_LENGTH }};
    const chatBubbleStyles = {
        user: 'align-self: flex-end; background: var(--main-color); color: white; padding: 8px; border-radius: 4px; max-width: 85%;',
        assistant: 'align-self: flex-start; background: var(--bg-color); padding: 8px; border-radius: 4px; max-width: 85%;',
        error: 'align-self: flex-start; background: rgba(248, 81, 73, 0.1); border: 1px solid var(--error-color); color: var(--error-color); padding: 8px; border-radius: 4px; font-size: 0.8rem; margin-top: 5px;',
    };
    const warningIconSvg = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink: 0; margin: 2px 6px 0 0;"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
    let chatIsBusy = false;

    // Adds a chat bubble. Message text is set with textContent, so it is always shown as plain text.
    // An optional icon (a fixed SVG string from this file) is placed before the text.
    function appendChatBubble(text, styleText, iconSvg) {
        const messages = document.getElementById('chat-messages');
        const bubble = document.createElement('div');
        bubble.style.cssText = styleText + ' white-space: pre-wrap; word-break: break-word;';
        if (iconSvg) {
            bubble.style.display = 'flex';
            bubble.style.alignItems = 'flex-start';
            bubble.insertAdjacentHTML('afterbegin', iconSvg);
            const textSpan = document.createElement('span');
            textSpan.textContent = text;
            bubble.appendChild(textSpan);
        } else {
            bubble.textContent = text;
        }
        messages.appendChild(bubble);
        messages.scrollTop = messages.scrollHeight;
        return bubble;
    }

    // Greeting plus suggestion buttons, shown when the chat is empty
    function showChatWelcome() {
        const messages = document.getElementById('chat-messages');
        messages.innerHTML = '';
        appendChatBubble(chatGreeting, chatBubbleStyles.assistant);

        const suggestions = document.createElement('div');
        suggestions.className = 'chat-suggestions';
        chatSuggestions.forEach(text => {
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.className = 'chat-suggestion';
            chip.textContent = text;
            chip.addEventListener('click', () => sendChatMessage(text));
            suggestions.appendChild(chip);
        });
        messages.appendChild(suggestions);
    }

    function renderChatHistory() {
        if (!chatSavedHistory.length) {
            showChatWelcome();
            return;
        }
        document.getElementById('chat-messages').innerHTML = '';
        chatSavedHistory.forEach(entry => appendChatBubble(entry.content, entry.role === 'user' ? chatBubbleStyles.user : chatBubbleStyles.assistant));
    }

    function openChatWidget() {
        document.getElementById('chat-widget').style.display = 'flex';
        document.getElementById('chat-input').focus();
        const messages = document.getElementById('chat-messages');
        messages.scrollTop = messages.scrollHeight;
    }

    function showTypingIndicator() {
        const messages = document.getElementById('chat-messages');
        const typing = document.createElement('div');
        typing.className = 'chat-typing';
        typing.setAttribute('aria-label', 'Assistant is typing');
        typing.innerHTML = '<span></span><span></span><span></span>';
        messages.appendChild(typing);
        messages.scrollTop = messages.scrollHeight;
        return typing;
    }

    async function sendChatMessage(presetText) {
        const input = document.getElementById('chat-input');
        const text = (typeof presetText === 'string' ? presetText : input.value).trim().slice(0, chatMaxLength);
        if (!text || chatIsBusy) return;

        chatIsBusy = true;
        input.disabled = true;
        document.querySelectorAll('#chat-widget .chat-suggestions').forEach(el => el.remove());

        appendChatBubble(text, chatBubbleStyles.user);
        input.value = '';
        updateChatCounter();

        const typing = showTypingIndicator();
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 65000);

        try {
            const res = await fetch('{{ route('chat') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: text }),
                signal: controller.signal
            });
            clearTimeout(timeoutId);

            if (res.status === 429) throw new Error('rate-limited');
            if (res.status === 422) throw new Error('invalid');
            if (!res.ok) throw new Error(`Server returned ${res.status}`);

            const data = await res.json();
            typing.remove();
            appendChatBubble(data.reply, chatBubbleStyles.assistant);
        } catch (error) {
            typing.remove();
            let errorMsg = 'Connection lost. Please try again.';
            if (error.message === 'rate-limited') {
                errorMsg = 'Too many messages. Please wait a minute and try again.';
            } else if (error.message === 'invalid') {
                errorMsg = `Messages can be up to ${chatMaxLength} characters.`;
            } else if (error.name === 'AbortError') {
                errorMsg = 'The assistant took too long to respond. Please try again.';
            }
            appendChatBubble(errorMsg, chatBubbleStyles.error, warningIconSvg);
        } finally {
            chatIsBusy = false;
            input.disabled = false;
            input.focus();
        }
    }

    async function clearChat() {
        if (chatIsBusy) return;
        try {
            await fetch('{{ route('chat.clear') }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            });
        } catch (error) {
            // Clearing the screen still works; the server copy is cleared on the next successful request.
        }
        chatSavedHistory.length = 0;
        showChatWelcome();
    }

    function updateChatCounter() {
        const length = document.getElementById('chat-input').value.length;
        document.getElementById('chat-counter').textContent = length > chatMaxLength - 100 ? `${length}/${chatMaxLength}` : '';
    }

    document.getElementById('chat-input').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendChatMessage();
        }
    });
    document.getElementById('chat-input').addEventListener('input', updateChatCounter);

    renderChatHistory();
</script>
