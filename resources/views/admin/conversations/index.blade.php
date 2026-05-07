@extends('dashboard')
@section('title', 'Conversations')
@section('page-title', 'Conversations')

@section('content')
<div class="space-y-5">

    <div>
        <h2 class="text-lg font-semibold text-slate-800">All Conversations</h2>
        <p class="text-sm text-slate-500 mt-0.5">{{ $conversations->total() }} total conversations</p>
    </div>

    {{-- Status filter tabs --}}
    <div class="flex gap-1 bg-white border border-slate-200 rounded-xl p-1 w-fit shadow-sm">
        @foreach(['all' => 'All', 'pending' => 'Pending', 'open' => 'Open', 'closed' => 'Closed'] as $key => $label)
            <a href="{{ route('admin.conversations.index', ['status' => $key]) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors
                      {{ $status === $key
                          ? 'bg-blue-600 text-white shadow-sm'
                          : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="min-w-full">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50">
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Guest ID</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Department</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Assigned Agent</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Last Message</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($conversations as $convo)
                    <tr class="{{ $loop->even ? 'bg-slate-50/50' : 'bg-white' }} hover:bg-blue-50/30 transition-colors">

                        <td class="px-6 py-4">
                            <span class="font-mono text-xs text-slate-500 bg-slate-100 px-2 py-1 rounded">
                                {{ Str::limit($convo->guest_id, 20) }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            @if($convo->department)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                    {{ $convo->department->name }}
                                </span>
                            @else
                                <span class="text-slate-400 text-sm">—</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if($convo->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Pending
                                </span>
                            @elseif($convo->status === 'open')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Open
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Closed
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if($convo->assignedAgent)
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($convo->assignedAgent->name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm text-slate-700">{{ $convo->assignedAgent->name }}</span>
                                </div>
                            @else
                                <span class="text-slate-400 text-sm">Unassigned</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ $convo->last_message_at?->diffForHumans() ?? '—' }}
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-slate-400 text-sm">
                            No conversations found for this filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($conversations->hasPages())
        <div>{{ $conversations->links() }}</div>
    @endif

</div>
@endsection
