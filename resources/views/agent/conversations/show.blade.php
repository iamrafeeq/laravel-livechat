@extends('dashboard')
@section('title', 'Conversation')
@section('page-title', 'Conversation')

@section('content')
<div class="max-w-3xl mx-auto space-y-4"
     x-data="chatRoom({{ $conversation->id }})">

    {{-- Meta bar --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
        <div class="flex items-center justify-between flex-wrap gap-3">

            <div class="flex items-center gap-2 flex-wrap">
                <span class="font-mono text-xs text-slate-500 bg-slate-100 px-2.5 py-1 rounded">
                    {{ $conversation->guest_id }}
                </span>

                @if($conversation->department)
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-100 text-blue-700">
                        {{ $conversation->department->name }}
                    </span>
                @endif

                @if($conversation->status === 'pending')


                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                @elseif($conversation->status === 'open')
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-green-100 text-green-700">Open</span>
                @else
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-500">Closed</span>
                @endif

                @if($conversation->assignedAgent)
                    <span class="text-xs text-slate-500">
                        Agent: <span class="font-semibold text-slate-700">{{ $conversation->assignedAgent->name }}</span>
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-2">
                @if($conversation->status === 'pending')
                    <form method="POST" action="{{ route('agent.conversations.claim', $conversation) }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Claim
                        </button>
                    </form>
                @elseif($conversation->status === 'open')
                    <form method="POST" action="{{ route('agent.conversations.close', $conversation) }}"
                          onsubmit="return confirm('Mark this conversation as closed?')">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Close
                        </button>
                    </form>
                @endif

                <a href="{{ route('agent.dashboard') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-slate-900 text-sm font-semibold rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
            </div>

        </div>
    </div>

    {{-- Chat window --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm flex flex-col" style="height: 540px;">

        {{-- Messages --}}
        <div class="flex-1 overflow-y-auto p-5 space-y-4" x-ref="messageList">

            @forelse($conversation->messages as $msg)
                <div class="flex {{ $msg->sender_type === 'agent' ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[72%]">
                        <p class="text-xs font-semibold mb-1 px-1
                                  {{ $msg->sender_type === 'agent' ? 'text-right text-blue-700' : 'text-left text-slate-500' }}">
                            {{ $msg->sender_type === 'agent' ? ($msg->sender?->name ?? 'Agent') : 'Guest' }}
                        </p>
                        <div class="px-4 py-2.5 rounded-2xl text-sm leading-relaxed
                                    {{ $msg->sender_type === 'agent'
                                        ? 'bg-blue-600 text-white rounded-tr-sm'
                                        : 'bg-slate-100 text-slate-800 rounded-tl-sm' }}">
                            {{ $msg->body }}
                        </div>
                        <p class="text-xs text-slate-400 mt-1 px-1 {{ $msg->sender_type === 'agent' ? 'text-right' : 'text-left' }}">
                            {{ $msg->created_at->format('H:i') }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="h-full flex items-center justify-center">
                    <div class="text-center">
                        <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <p class="text-sm text-slate-400">No messages yet.</p>
                    </div>
                </div>
            @endforelse

            {{-- Real-time messages --}}
            <template x-for="msg in newMessages" :key="msg.id">
                <div :class="msg.sender_type === 'agent' ? 'flex justify-end' : 'flex justify-start'">
                    <div class="max-w-[72%]">
                        <p :class="msg.sender_type === 'agent' ? 'text-right text-blue-700' : 'text-left text-slate-500'"
                           class="text-xs font-semibold mb-1 px-1"
                           x-text="msg.sender_type === 'agent' ? 'You' : 'Guest'"></p>
                        <div :class="msg.sender_type === 'agent'
                                        ? 'bg-blue-600 text-white rounded-tr-sm'
                                        : 'bg-slate-100 text-slate-800 rounded-tl-sm'"
                             class="px-4 py-2.5 rounded-2xl text-sm leading-relaxed"
                             x-text="msg.body"></div>
                        <p class="text-xs text-slate-400 mt-1 px-1"
                           :class="msg.sender_type === 'agent' ? 'text-right' : 'text-left'"
                           x-text="new Date(msg.created_at).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})"></p>
                    </div>
                </div>
            </template>

        </div>

    {{-- write the reply form only if conversation is not closed this is ai code  --}}
        @if($conversation->status !== 'closed')
            <div class="border-t border-slate-200 p-4 bg-slate-50 rounded-b-xl">
                <form @submit.prevent="send()" class="flex gap-3 items-end">
                    <textarea x-model="body"
                              @keydown.enter.prevent="!$event.shiftKey && send()"
                              rows="2"
                              placeholder="Type your reply and press Enter or Send…"
                              class="flex-1 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 resize-none
                                     focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white"></textarea>
                    <button type="submit"
                            :disabled="sending"
                            class="flex-shrink-0 inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <span x-text="sending ? 'Sending…' : 'Send'">Send</span>
                    </button>
                </form>
            </div>
        @else
            <div class="border-t border-slate-200 px-5 py-4 bg-slate-50 rounded-b-xl text-center text-sm text-slate-400">
                This conversation is closed and cannot receive new messages.
            </div>
        @endif

    </div>

</div>

<script>
const NotificationManager = {
    originalTitle: document.title,
    flashInterval: null,

    init() {
        if (Notification.permission === 'default') {
            Notification.requestPermission();
        }
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) this.stopTitleFlash();
        });
    },

    notify(event) {
        this.playSound();
        if (document.hidden) this.startTitleFlash();
        this.showBrowserNotification(event);
    },

    playSound() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.value = 800;
            osc.type = 'sine';
            gain.gain.setValueAtTime(0.3, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.3);
            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + 0.3);
        } catch (_) {}
    },

    startTitleFlash() {
        if (this.flashInterval) return;
        let show = true;
        this.flashInterval = setInterval(() => {
            document.title = show ? 'New Message!' : this.originalTitle;
            show = !show;
        }, 1000);
    },

    stopTitleFlash() {
        clearInterval(this.flashInterval);
        this.flashInterval = null;
        document.title = this.originalTitle;
    },

    showBrowserNotification(event) {
        if (Notification.permission !== 'granted') return;
        const n = new Notification('New Message', {
            body: event.body,
            icon: '/favicon.ico',
        });
        n.onclick = () => window.focus();
    },
};

NotificationManager.init();

function chatRoom(conversationId) {
    return {
        newMessages: [],

        body: '',

        sending: false,

        init() {
            this.$nextTick(() => this.scrollToBottom());

            if (!window.Echo) return;

            window.Echo.private('conversation.{{ $conversation->id }}')
                .listen('.message.sent', (data) => {
                    if (data.sender_type === 'guest') {
                        this.newMessages.push(data);
                        this.$nextTick(() => this.scrollToBottom());
                        NotificationManager.notify(data);
                    }
                });
        },

        async send() {
            const text = this.body.trim();
            if (!text || this.sending) return;

            this.sending = true;
            this.body = '';

            try {
                const response = await fetch(`/agent/conversations/${conversationId}/messages`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ body: text }),
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Message could not be sent.');
                }

                this.newMessages.push(data.data);
                this.$nextTick(() => this.scrollToBottom());
            } catch (error) {
                this.body = text;
                alert(error.message || 'Message could not be sent.');
            } finally {
                this.sending = false;
            }
        },

        scrollToBottom() {
            const el = this.$refs.messageList;
            if (el) el.scrollTop = el.scrollHeight;
        }
    };
}
</script>
@endsection
