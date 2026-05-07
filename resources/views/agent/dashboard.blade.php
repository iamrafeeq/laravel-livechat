@extends('dashboard')
@section('title', 'My Dashboard')
@section('page-title', 'My Conversations')

@section('content')
<div class="space-y-5" x-data="teamPresence()" x-init="init()">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Active Conversations</h2>
            <p class="text-sm text-slate-500 mt-0.5">{{ $conversations->total() }} conversation(s) in your departments</p>
        </div>
    </div>

    @if($conversations->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm py-20 flex flex-col items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center">
                <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-slate-600">No active conversations</p>
            <p class="text-xs text-slate-400">New chats from your departments will appear here.</p>
        </div>
    @else
        <div class="grid gap-3">
            @foreach($conversations as $convo)
                <a href="{{ route('agent.conversations.show', $convo) }}"
                   class="group relative bg-white rounded-xl border border-slate-200 shadow-sm p-5
                          hover:border-blue-300 hover:shadow-md transition-all">
                    @if(($convo->unread_count ?? 0) > 0)
                        <span data-conversation-badge="{{ $convo->id }}"
                              class="absolute -top-2 -right-2 flex items-center justify-center min-w-[1.25rem] h-5 px-1
                                     bg-red-500 text-white text-xs font-bold rounded-full leading-none">
                            {{ $convo->unread_count }}
                        </span>
                    @else
                        <span data-conversation-badge="{{ $convo->id }}"
                              class="hidden absolute -top-2 -right-2 flex items-center justify-center min-w-[1.25rem] h-5 px-1
                                     bg-red-500 text-white text-xs font-bold rounded-full leading-none">
                            0
                        </span>
                    @endif
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">

                            {{-- Tags row --}}
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-mono text-xs text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                                    {{ Str::limit($convo->guest_id, 18) }}
                                </span>

                                @if($convo->department)
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700">
                                        {{ $convo->department->name }}
                                    </span>
                                @endif

                                @if($convo->status === 'pending')
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                                @elseif($convo->status === 'open')
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-green-100 text-green-700">Open</span>
                                @else
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-500">Closed</span>
                                @endif
                            </div>

                            {{-- Meta --}}
                            <div class="mt-2.5 flex items-center gap-4 text-xs text-slate-500">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    {{ $convo->assignedAgent?->name ?? 'Unassigned' }}
                                </span>
                                @if($convo->last_message_at)
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $convo->last_message_at->diffForHumans() }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <svg class="w-5 h-5 text-slate-300 group-hover:text-blue-500 transition-colors flex-shrink-0 mt-1"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    @if($conversations->hasPages())
        <div>{{ $conversations->links() }}</div>
    @endif

    {{-- Team online --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <h2 class="text-sm font-semibold text-slate-700 mb-3">Team Online</h2>
        <template x-if="members.length === 0">
            <p class="text-xs text-slate-400">No other agents online right now.</p>
        </template>
        <div class="flex flex-wrap gap-2">
            <template x-for="member in members" :key="member.id">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-50 text-green-700 text-xs font-semibold rounded-full border border-green-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                    <span x-text="member.name"></span>
                </span>
            </template>
        </div>
    </div>

</div>
@endsection

@push('scripts')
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

// Subscribe to each visible conversation channel for live badge + notifications

// i have tried to write this code but it was too hard so i asked cloud to write it for me
@if($conversations->isNotEmpty())

const conversationIds = @json($conversations->pluck('id'));

document.addEventListener('DOMContentLoaded', () => {

    if (!window.Echo) return;

    conversationIds.forEach(id => {

        window.Echo.private(`conversation.${id}`)

            .listen('.message.sent', (data) => {

                if (data.sender_type !== 'guest') return;


                const badge = document.querySelector(`[data-conversation-badge="${id}"]`);

                if (badge) {

                    const current = parseInt(badge.textContent.trim()) || 0;

                    badge.textContent = current + 1;

                    badge.classList.remove('hidden');

                }

                NotificationManager.notify(data);
            });
    });
});
@endif

function teamPresence() {
    return {
        members: [],
        init() {
            if (!window.Echo) return;

            const currentId = {{ auth()->id() }};

            @foreach(auth()->user()->departments as $department)

            window.Echo.join('department.{{ $department->id }}')

                .here((users) => {

                    users.forEach(u => {

                        if (u.id !== currentId && !this.members.find(m => m.id === u.id)) {

                            this.members.push(u);
                        }

                    });
                })
                .joining((user) => {

                    if (user.id !== currentId && !this.members.find(m => m.id === user.id)) {

                        this.members.push(user);
                    }

                })
                .leaving((user) => {
                    this.members = this.members.filter(m => m.id !== user.id);
                });
            @endforeach

            const csrfToken = document.head.querySelector('meta[name="csrf-token"]')?.content ?? '';
            window.addEventListener('beforeunload', function () {
                const fd = new FormData();
                fd.append('_token', csrfToken);
                navigator.sendBeacon('/agent/offline', fd);
            });
        }
    };
}
</script>
@endpush



