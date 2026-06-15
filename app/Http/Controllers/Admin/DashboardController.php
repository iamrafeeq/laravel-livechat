<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_agents' => User::where('role', UserRole::Agent)->count(),
            'open_conversations' => Conversation::where('status', 'open')->count(),
            'pending_conversations' => Conversation::where('status', 'pending')->count(),
            'closed_today' => Conversation::where('status', 'closed')
                ->whereDate('updated_at', Carbon::today())
                ->count(),
            'total_conversations' => Conversation::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}

// cluade just fix syntax error
