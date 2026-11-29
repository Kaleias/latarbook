<!-- Floating Chat Button -->
<button type="button" aria-label="Open AI assistant" onclick="document.getElementById('chat-widget').style.display='flex'" style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; border-radius: 50%; background: var(--main-color); color: white; border: none; font-size: 24px; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 9998; display: flex; align-items: center; justify-content: center;">
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
</button>

<!-- AI Chat Widget -->
<div id="chat-widget" style="position: fixed; bottom: 20px; right: 20px; width: 320px; background: var(--sec-bg-color); border: 1px solid var(--lined-color); border-radius: 8px; display: none; flex-direction: column; z-index: 9999; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
    <div style="padding: 12px; background: var(--main-color); color: white; font-weight: bold; border-radius: 8px 8px 0 0; display: flex; justify-content: space-between;">
        <span>LATARSMART AI</span>
        <button type="button" aria-label="Close AI assistant" style="cursor: pointer; background: none; border: none; color: inherit; font-size: 1.1rem; line-height: 1; padding: 0;" onclick="document.getElementById('chat-widget').style.display='none'">&times;</button>
    </div>
    <div id="chat-messages" style="height: 250px; overflow-y: auto; padding: 12px; display: flex; flex-direction: column; gap: 8px; font-size: 0.85rem; color: var(--text-color);">
        <div style="background: var(--bg-color); padding: 8px; border-radius: 4px;">Hi! How can I help you with your booking today?</div>
    </div>
    <div style="padding: 10px; border-top: 1px solid var(--lined-color); display: flex;">
        <input type="text" id="chat-input" placeholder="Ask me anything..." style="flex: 1; background: var(--bg-color); border: 1px solid var(--lined-color); color: var(--text-color); padding: 8px; border-radius: 4px; outline: none;">
        <button type="button" onclick="sendChatMessage()" style="margin-left: 8px; background: var(--main-color); color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer;">Send</button>
    </div>
</div>

<script>
    let chatIsBusy = false;

    const warningIconSvg = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink: 0; margin: 2px 6px 0 0;"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';

    // Adds a chat bubble. Message text is set with textContent, so it is always shown as plain text.
    // An optional icon (a fixed SVG string from this file) is placed before the text.
    function appendChatBubble(text, styleText, id, iconSvg) {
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
        if (id) bubble.id = id;
        messages.appendChild(bubble);
        messages.scrollTop = messages.scrollHeight;
        return bubble;
    }

    async function sendChatMessage() {
        const input = document.getElementById('chat-input');
        const text = input.value.trim();
        if (!text || chatIsBusy) return;

        // Prevent duplicate sends while waiting for a reply
        chatIsBusy = true;
        input.disabled = true;

        // Show user message
        appendChatBubble(text, 'align-self: flex-end; background: var(--main-color); color: white; padding: 8px; border-radius: 4px;');
        input.value = '';

        // Show Loading Indicator
        const loadingId = 'loading-' + Date.now();
        appendChatBubble('AI is processing...', 'align-self: flex-start; color: var(--muted-color); font-size: 0.8rem; font-style: italic;', loadingId);

        // Give up after 65 seconds
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 65000);

        try {
            const res = await fetch('{{ route('chat') }}', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: text }),
                signal: controller.signal
            });

            clearTimeout(timeoutId);

            // Check if the server crashed (500 error)
            if (res.status === 429) {
                throw new Error('rate-limited');
            }
            if (!res.ok) {
                throw new Error(`Server returned ${res.status}`);
            }

            const data = await res.json();
            
            // Remove loading indicator safely
            const loadingEl = document.getElementById(loadingId);
            if (loadingEl) loadingEl.remove();

            // Show AI message
            appendChatBubble(data.reply, 'align-self: flex-start; background: var(--bg-color); padding: 8px; border-radius: 4px;');

        } catch (error) {
            // Remove loading indicator safely
            const loadingEl = document.getElementById(loadingId);
            if (loadingEl) loadingEl.remove();

            let errorMsg = "Connection lost. Please try again.";
            if (error.message === 'rate-limited') {
                errorMsg = "Too many messages. Please wait a minute and try again.";
            } else if (error.name === 'AbortError') {
                errorMsg = "The AI took too long to respond. Please try again.";
            }

            // Show a user-friendly error message
            appendChatBubble(errorMsg, 'align-self: flex-start; background: rgba(248, 81, 73, 0.1); border: 1px solid var(--error-color); color: var(--error-color); padding: 8px; border-radius: 4px; font-size: 0.8rem; margin-top: 5px;', null, warningIconSvg);
        } finally {
            chatIsBusy = false;
            input.disabled = false;
            input.focus();
        }
    }
        
    document.getElementById('chat-input').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendChatMessage();
        }
    });
</script>