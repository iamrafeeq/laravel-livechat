@extends('dashboard')
@section('title', 'Agents')
@section('page-title', 'Agents')

@section('content')
<div class="space-y-5" x-data="agentStatusData()" x-init="init()">

    {{-- Header row --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">All Agents</h2>
            <p class="text-sm text-slate-500 mt-0.5">{{ $agents->total() }} agent(s) registered</p>
        </div>
        <a href="{{ route('admin.agents.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            New Agent
        </a>
    </div>

    {{-- Table card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="min-w-full">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50">
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Agent</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Departments</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($agents as $agent)
                    <tr class="{{ $loop->even ? 'bg-slate-50/50' : 'bg-white' }} hover:bg-blue-50/40 transition-colors">

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                    {{ strtoupper(substr($agent->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $agent->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $agent->email }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                         {{ $agent->role->value === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($agent->role->value) }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1.5">
                                @forelse($agent->departments as $dept)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600">
                                        {{ $dept->name }}
                                    </span>
                                @empty
                                    <span class="text-slate-400 text-xs">No departments</span>
                                @endforelse
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold"
                                  :class="statuses[{{ $agent->id }}] ? 'text-green-700' : 'text-slate-400'">
                                <span class="w-1.5 h-1.5 rounded-full"
                                      :class="statuses[{{ $agent->id }}] ? 'bg-green-500' : 'bg-slate-300'"></span>
                                <span x-text="statuses[{{ $agent->id }}] ? 'Online' : 'Offline'"></span>
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.agents.edit', $agent) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.agents.destroy', $agent) }}"
                                      onsubmit="return confirm('Delete {{ $agent->name }}? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold rounded-lg transition-colors border border-red-200 hover:border-red-300">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-slate-600">No agents yet</p>
                                <a href="{{ route('admin.agents.create') }}"
                                   class="text-sm text-blue-600 hover:text-blue-700 font-medium">Create your first agent →</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($agents->hasPages())
        <div>{{ $agents->links() }}</div>
    @endif

</div>
@endsection

@push('scripts')
<script>
function agentStatusData() {
    return {
        statuses: @json($agents->getCollection()->pluck('is_online', 'id')->toArray()),
        init() {
            if (!window.Echo) return;
            window.Echo.private('admin.status')
                .listen('.agent.status', (e) => {
                    this.statuses[e.id] = (e.status === 'online');
                });
        }
    };
}
</script>
@endpush
