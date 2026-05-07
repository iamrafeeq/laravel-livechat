<?php

namespace App\Http\Controllers\Agent;

use App\Events\AgentStatusChanged;
use App\Http\Controllers\Controller;
use App\Models\Conversation;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Re-assert online status after a page refresh

        // (beforeunload sets is_online=false on refresh; login sets it back only on form submit)

        if (!$user->is_online) {
            $user->update(['is_online' => true]);
            try {
                broadcast(new AgentStatusChanged($user, 'online'));
            } catch (\Exception $e) {
                \Log::warning('Broadcasting unavailable (Reverb offline): ' . $e->getMessage());
            }
        }

        $departmentIds = $user->departments()->pluck('departments.id');

        $conversations = Conversation::with(['department', 'assignedAgent'])
            ->withCount(['messages as unread_count' => fn ($q) => $q->where('sender_type', 'guest')->whereNull('read_at')])
            ->whereIn('department_id', $departmentIds)
            ->whereIn('status', ['pending', 'open'])
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('agent.dashboard', compact('conversations'));
    }
}


// i know what the code does but this code is ai genrated 
