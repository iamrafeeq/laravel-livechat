<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');


        $query = Conversation::with(['department', 'assignedAgent'])

            ->orderByDesc('last_message_at');


        if (in_array($status, ['pending', 'open', 'closed'])) {


// code by me with help of the cluade 
            $query->where('status', $status);

        }

        $conversations = $query->paginate(25)->withQueryString();


        return view('admin.conversations.index', compact('conversations', 'status'));
    }
}
