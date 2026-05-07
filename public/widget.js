(function () {

    // i have tried to write this file but it was too hard so i asked cloud to write it for me and it did in 5 minutes
    // but i i have wrote 40 to 50 % of code and i have given it to cloud and it has completed the rest of code for me

    const API_URL = 'http://127.0.0.1:8000/api';
    const REVERB_HOST = '127.0.0.1';
    const REVERB_PORT = 8080;
    const REVERB_KEY = 'zfrpazvsdtapljwdkbag';


    let guestId = null;
    let conversationId = null;
    let guestToken = null;
    let echoInstance = null;
    let echoReadyPromise = null;
    let isOpen = false;


    function injectStyles() {
        const style = document.createElement('style');
        style.innerHTML = `
            * { box-sizing: border-box; }

            #cw-bubble {
                position: fixed;
                bottom: 24px;
                right: 24px;
                width: auto;
                padding: 0 20px;
                height: 48px;
                border-radius: 24px;
                background: #4f46e5;
                color: white;
                font-size: 14px;
                font-weight: 600;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                border: none;
                cursor: pointer;
                z-index: 999999;
                box-shadow: 0 4px 16px rgba(79, 70, 229, 0.4);
                letter-spacing: 0.3px;
            }

            #cw-bubble:hover {
                background: #4338ca;
            }

            #cw-window {
                position: fixed;
                bottom: 84px;
                right: 24px;
                width: 360px;
                height: 520px;
                background: white;
                border-radius: 16px;
                box-shadow: 0 8px 40px rgba(0,0,0,0.15);
                z-index: 999998;
                display: none;
                flex-direction: column;
                overflow: hidden;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            }

            #cw-window.open {
                display: flex;
            }

            #cw-header {
                background: #4f46e5;
                color: white;
                padding: 16px 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            #cw-header-info {
                display: flex;
                flex-direction: column;
            }

            #cw-header-title {
                font-weight: 700;
                font-size: 15px;
                letter-spacing: 0.2px;
            }

            #cw-header-subtitle {
                font-size: 12px;
                opacity: 0.8;
                margin-top: 2px;
            }

            #cw-close {
                background: rgba(255,255,255,0.15);
                border: none;
                color: white;
                width: 28px;
                height: 28px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                line-height: 1;
            }

            #cw-close:hover {
                background: rgba(255,255,255,0.25);
            }

            #cw-departments {
                padding: 20px;
                display: flex;
                flex-direction: column;
                gap: 10px;
                flex: 1;
            }

            #cw-departments-title {
                font-size: 14px;
                color: #374151;
                margin: 0 0 4px 0;
                font-weight: 500;
            }

            .cw-dept-btn {
                padding: 12px 16px;
                border: 1.5px solid #e5e7eb;
                border-radius: 10px;
                background: white;
                color: #374151;
                cursor: pointer;
                font-size: 14px;
                font-family: inherit;
                text-align: left;
                font-weight: 500;
                transition: all 0.15s ease;
            }

            .cw-dept-btn:hover {
                border-color: #4f46e5;
                color: #4f46e5;
                background: #f5f3ff;
            }

            .cw-dept-label {
                display: block;
                font-size: 13px;
                color: #9ca3af;
                font-weight: 400;
                margin-top: 2px;
            }

            #cw-messages {
                flex: 1;
                overflow-y: auto;
                padding: 16px;
                display: none;
                flex-direction: column;
                gap: 10px;
                background: #f9fafb;
            }

            #cw-messages.active {
                display: flex;
            }

            .cw-msg-wrapper-guest {
                display: flex;
                justify-content: flex-end;
            }

            .cw-msg-wrapper-agent {
                display: flex;
                justify-content: flex-start;
                align-items: flex-end;
                gap: 8px;
            }

            .cw-agent-avatar {
                width: 28px;
                height: 28px;
                border-radius: 50%;
                background: #4f46e5;
                color: white;
                font-size: 12px;
                font-weight: 600;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .cw-msg-guest {
                background: #4f46e5;
                color: white;
                padding: 10px 14px;
                border-radius: 16px 16px 4px 16px;
                max-width: 75%;
                font-size: 14px;
                line-height: 1.5;
            }

            .cw-msg-agent {
                background: white;
                color: #111827;
                padding: 10px 14px;
                border-radius: 16px 16px 16px 4px;
                max-width: 75%;
                font-size: 14px;
                line-height: 1.5;
                box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            }

            .cw-msg-time {
                font-size: 11px;
                color: #9ca3af;
                margin-top: 4px;
                text-align: right;
            }

            #cw-input-area {
                display: none;
                padding: 12px 16px;
                border-top: 1px solid #e5e7eb;
                gap: 8px;
                background: white;
                align-items: center;
            }

            #cw-input-area.active {
                display: flex;
            }

            #cw-input {
                flex: 1;
                padding: 10px 14px;
                border: 1.5px solid #e5e7eb;
                border-radius: 24px;
                font-size: 14px;
                font-family: inherit;
                outline: none;
                color: #111827;
                transition: border-color 0.15s;
            }

            #cw-input:focus {
                border-color: #4f46e5;
            }

            #cw-input::placeholder {
                color: #9ca3af;
            }

            #cw-send {
                width: 36px;
                height: 36px;
                background: #4f46e5;
                color: white;
                border: none;
                border-radius: 50%;
                cursor: pointer;
                font-size: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                transition: background 0.15s;
            }

            #cw-send:hover {
                background: #4338ca;
            }

            #cw-typing {
                display: none;
                padding: 0 16px 8px;
                font-size: 12px;
                color: #9ca3af;
                background: #f9fafb;
            }

            #cw-powered {
                text-align: center;
                font-size: 11px;
                color: #d1d5db;
                padding: 6px;
                background: white;
                border-top: 1px solid #f3f4f6;
            }
        `;
        document.head.appendChild(style);
    }

    // ============================================
    // SECTION 4 — INJECT HTML
    // ============================================
    function injectHTML() {
        const bubble = document.createElement('button');
        bubble.id = 'cw-bubble';
        bubble.textContent = 'Chat with us';
        document.body.appendChild(bubble);

        const win = document.createElement('div');
        win.id = 'cw-window';
        win.innerHTML = `
        <div id="cw-header">
    <div id="cw-header-info">
        <span id="cw-header-title">Support Chat</span>
        <span id="cw-header-subtitle">
            <span id="cw-status-dot" style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#94a3b8;margin-right:4px;"></span>
            <span id="cw-status-text">Checking availability...</span>
        </span>
    </div>
    <button id="cw-close">x</button>
</div>

            <div id="cw-departments">
                <p id="cw-departments-title">Hi there! How can we help you today?</p>
                <button class="cw-dept-btn" data-dept="billing" data-msg="I need help with billing or payments">
                    Billing and Payments
                    <span class="cw-dept-label">Invoices, refunds, charges</span>
                </button>
                <button class="cw-dept-btn" data-dept="technical" data-msg="I have a technical issue">
                    Technical Support
                    <span class="cw-dept-label">Bugs, errors, not working</span>
                </button>
                <button class="cw-dept-btn" data-dept="sales" data-msg="I want to know about pricing and plans">
                    Sales and Pricing
                    <span class="cw-dept-label">Plans, demos, purchases</span>
                </button>
                <button class="cw-dept-btn" data-dept="general" data-msg="I have a general question">
                    General Question
                    <span class="cw-dept-label">Anything else</span>
                </button>
            </div>

            <div id="cw-messages"></div>
            <div id="cw-typing">Agent is typing...</div>

            <div id="cw-input-area">
                <input id="cw-input" type="text" placeholder="Type your message..." />
                <button id="cw-send">-&gt;</button>
            </div>

            <div id="cw-powered">Powered by SupportChat</div>
        `;
        document.body.appendChild(win);
    }

    // ============================================
    // SECTION 5 — GUEST ID
    // ============================================
    function getOrCreateGuestId() {
        let id = localStorage.getItem('cw_guest_id');
        if (!id) {
            id = 'guest_' + crypto.randomUUID();
            localStorage.setItem('cw_guest_id', id);
        }
        return id;
    }

    // ============================================
    // SECTION 6 — API CALLS
    // ============================================
    async function registerGuest() {
        const res = await fetch(`${API_URL}/guests`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ guest_id: guestId })
        });
        return res.json();
    }

    async function startConversation(firstMessage) {
        const res = await fetch(`${API_URL}/conversations`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                guest_id: guestId,
                first_message: firstMessage
            })
        });
        return res.json();
    }

    async function sendMessage(body) {
        const res = await fetch(`${API_URL}/conversations/${conversationId}/messages`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                guest_id: guestId,
                body: body
            })
        });
        if (!res.ok) {
            console.error('[widget] sendMessage failed', res.status);
            return null;
        }
        return res.json();
    }

    async function fetchHistory() {
        const res = await fetch(
            `${API_URL}/conversations/${conversationId}/messages?guest_id=${encodeURIComponent(guestId)}`,
            { headers: { 'Accept': 'application/json' } }
        );
        if (res.status === 404) return null;
        if (!res.ok) return [];
        return res.json();
    }

    // ============================================
    // SECTION 7 — UI HELPERS
    // ============================================
    function formatTime() {
        const now = new Date();
        return now.getHours() + ':' + String(now.getMinutes()).padStart(2, '0');
    }

    function appendMessage(body, type) {
        const messages = document.getElementById('cw-messages');

        const wrapper = document.createElement('div');
        wrapper.className = type === 'guest' ? 'cw-msg-wrapper-guest' : 'cw-msg-wrapper-agent';

        if (type === 'agent') {
            const avatar = document.createElement('div');
            avatar.className = 'cw-agent-avatar';
            avatar.textContent = 'A';
            wrapper.appendChild(avatar);
        }

        const inner = document.createElement('div');

        const msg = document.createElement('div');
        msg.className = type === 'guest' ? 'cw-msg-guest' : 'cw-msg-agent';
        msg.textContent = body;

        const time = document.createElement('div');
        time.className = 'cw-msg-time';
        time.textContent = formatTime();

        inner.appendChild(msg);
        inner.appendChild(time);
        wrapper.appendChild(inner);
        messages.appendChild(wrapper);
        messages.scrollTop = messages.scrollHeight;
    }

    function showChatScreen() {
        document.getElementById('cw-departments').style.display = 'none';
        document.getElementById('cw-messages').classList.add('active');
        document.getElementById('cw-input-area').classList.add('active');
    }

    // ============================================
    // SECTION 8 — AGENT AVAILABILITY
    // ============================================
    async function checkAvailability(departmentId) {
        const dot  = document.getElementById('cw-status-dot');
        const text = document.getElementById('cw-status-text');
        if (!dot || !text) return;

        try {
            const url = departmentId
                ? `${API_URL}/departments/${departmentId}/agents/online`
                : `${API_URL}/agents/online`;

            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) {
                console.error('[widget] availability check HTTP error:', res.status);
                return;
            }

            const data = await res.json();
            const online = departmentId ? (data.online_count > 0) : data.is_online;

            dot.style.background = online ? '#22c55e' : '#94a3b8';
            text.textContent     = online ? 'We are online' : 'Leave a message';
        } catch (e) {
            console.error('[widget] availability check failed:', e);
        }
    }

    // ============================================
    // SECTION 10 — ECHO / WEBSOCKET
    // ============================================

    function loadEchoLibraries() {
        if (echoReadyPromise) return echoReadyPromise;

        echoReadyPromise = new Promise((resolve, reject) => {
            const pusherScript = document.createElement('script');
            pusherScript.src = 'https://cdn.jsdelivr.net/npm/pusher-js@8.3.0/dist/web/pusher.js';
            pusherScript.onerror = () => reject(new Error('Failed to load Pusher'));
            pusherScript.onload = function () {
                const echoScript = document.createElement('script');
                echoScript.src = 'https://cdn.jsdelivr.net/npm/laravel-echo@2.0.0/dist/echo.iife.js';
                echoScript.onerror = () => reject(new Error('Failed to load Laravel Echo'));
                echoScript.onload = function () {
                    try {
                        echoInstance = new Echo({
                            broadcaster: 'reverb',
                            key: REVERB_KEY,
                            wsHost: REVERB_HOST,
                            wsPort: REVERB_PORT,
                            forceTLS: false,
                            enabledTransports: ['ws'],
                            authEndpoint: `${API_URL}/broadcasting/auth/guest`,
                            auth: {
                                headers: {},
                                params: {
                                    guest_id: guestId,
                                    conversation_id: conversationId,
                                    guest_token: guestToken,
                                }
                            }
                        });
                        resolve(echoInstance);
                    } catch (err) {
                        reject(err);
                    }
                };
                document.head.appendChild(echoScript);
            };
            document.head.appendChild(pusherScript);
        });

        return echoReadyPromise;
    }

    async function connectEcho() {
        await loadEchoLibraries();
echoInstance
    .private(`conversation.${conversationId}`)
    .listen('.message.sent', (e) => {
        if (e.sender_type === 'agent') {
            appendMessage(e.body, 'agent');
        }
    });
    }
    // ============================================
    // SECTION 11 — EVENT HANDLERS
    // ============================================
    function bindEvents() {
        document.getElementById('cw-bubble').addEventListener('click', () => {
            isOpen = !isOpen;
            document.getElementById('cw-window').classList.toggle('open', isOpen);
        });

        document.getElementById('cw-close').addEventListener('click', () => {
            isOpen = false;
            document.getElementById('cw-window').classList.remove('open');
        });

        document.querySelectorAll('.cw-dept-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const firstMessage = btn.dataset.msg;

                showChatScreen();
                appendMessage(firstMessage, 'guest');

                const data = await startConversation(firstMessage);
                if (!data || !data.conversation) {
                    console.error('[widget] startConversation failed', data);
                    return;
                }
                conversationId = data.conversation.id;
                guestToken = data.guest_token;
                localStorage.setItem('cw_conversation_id', String(conversationId));
                localStorage.setItem('cw_guest_token', guestToken);

                await connectEcho();
                await checkAvailability(data.conversation.department_id);
            });
        });

        document.getElementById('cw-send').addEventListener('click', sendUserMessage);

        document.getElementById('cw-input').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendUserMessage();
        });
    }

    async function sendUserMessage() {
        const input = document.getElementById('cw-input');
        const body = input.value.trim();
        if (!body) return;

        appendMessage(body, 'guest');
        input.value = '';
        input.focus();

        await sendMessage(body);
    }

    // ============================================
    // SECTION 12 — INIT
    // ============================================
    async function init() {
        injectStyles();
        injectHTML();
        bindEvents();

        guestId = getOrCreateGuestId();
        await registerGuest();
        await checkAvailability();

        const savedConvId = localStorage.getItem('cw_conversation_id');
        if (savedConvId) {
            conversationId = savedConvId;
            guestToken = localStorage.getItem('cw_guest_token');

            const history = await fetchHistory();

            if (history === null) {
                // Conversation no longer exists — clear stale data and start fresh
                localStorage.removeItem('cw_conversation_id');
                conversationId = null;
            } else {
                showChatScreen();
                connectEcho();
                history.forEach(msg => appendMessage(msg.body, msg.sender_type));
            }
        }
        setInterval(checkAvailability, 60000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
