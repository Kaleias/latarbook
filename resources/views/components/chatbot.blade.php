<!-- Floating Chat Button -->
<button onclick="document.getElementById('chat-widget').style.display='flex'" style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; border-radius: 50%; background: var(--main-color); color: white; border: none; font-size: 24px; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 9998;">
    💬
</button>

<!-- AI Chat Widget -->
<div id="chat-widget" style="position: fixed; bottom: 20px; right: 20px; width: 320px; background: var(--sec-bg-color); border: 1px solid var(--lined-color); border-radius: 8px; display: none; flex-direction: column; z-index: 9999; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
    <div style="padding: 12px; background: var(--main-color); color: white; font-weight: bold; border-radius: 8px 8px 0 0; display: flex; justify-content: space-between;">
        <span>LATARSMART AI</span>
        <span style="cursor: pointer;" onclick="document.getElementById('chat-widget').style.display='none'">&times;</span>
    </div>
    <div id="chat-messages" style="height: 250px; overflow-y: auto; padding: 12px; display: flex; flex-direction: column; gap: 8px; font-size: 0.85rem; color: var(--text-color);">
        <div style="background: var(--bg-color); padding: 8px; border-radius: 4px;">Hi! How can I help you with your booking today?</div>
    </div>
    <div style="padding: 10px; border-top: 1px solid var(--lined-color); display: flex;">
        <input type="text" id="chat-input" placeholder="Ask me anything..." style="flex: 1; background: var(--bg-color); border: 1px solid var(--lined-color); color: var(--text-color); padding: 8px; border-radius: 4px; outline: none;">
        <button onclick="sendChatMessage()" style="margin-left: 8px; background: var(--main-color); color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer;">Send</button>
    </div>
</div>

<script>
    async function sendChatMessage() {
        const input = document.getElementById('chat-input');
        const messages = document.getElementById('chat-messages');
        const text = input.value.trim();
        if (!text) return;

        // Show user message
        messages.innerHTML += `<div style="align-self: flex-end; background: var(--main-color); color: white; padding: 8px; border-radius: 4px;">${text}</div>`;
        input.value = '';
        messages.scrollTop = messages.scrollHeight;

        // Show Loading Indicator
        const loadingId = 'loading-' + Date.now();
        messages.innerHTML += `<div id="${loadingId}" style="align-self: flex-start; color: var(--muted-color); font-size: 0.8rem; font-style: italic;">AI is processing...</div>`;
        messages.scrollTop = messages.scrollHeight;

        // 65-second timeout just in case the server hangs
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
            if (!res.ok) {
                throw new Error(`Server returned ${res.status}`);
            }

            const data = await res.json();
            
            // Remove loading indicator safely
            const loadingEl = document.getElementById(loadingId);
            if (loadingEl) loadingEl.remove();

            // Show AI message
            messages.innerHTML += `<div style="align-self: flex-start; background: var(--bg-color); padding: 8px; border-radius: 4px;">${data.reply}</div>`;
            messages.scrollTop = messages.scrollHeight;

        } catch (error) {
            // Remove loading indicator safely
            const loadingEl = document.getElementById(loadingId);
            if (loadingEl) loadingEl.remove();

            let errorMsg = "⚠️ Connection lost. Please try again.";
            if (error.name === 'AbortError') {
                errorMsg = "⚠️ The AI took too long to respond. Please try again.";
            }

            // Show a user-friendly error message
            messages.innerHTML += `
                <div style="align-self: flex-start; background: rgba(248, 81, 73, 0.1); border: 1px solid var(--error-color); color: var(--error-color); padding: 8px; border-radius: 4px; font-size: 0.8rem; margin-top: 5px;">
                    ${errorMsg}
                </div>`;
            messages.scrollTop = messages.scrollHeight;
        }
    }
        
    document.getElementById('chat-input').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendChatMessage();
        }
    });
</script>