<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Conversation;

class ConversationController extends Controller
{
    public function show(Conversation $conversation)
    {
        $conversation->load(['department', 'assignedAgent', 'messages']);

        $conversation->messages()
            ->where('sender_type', 'guest')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('agent.conversations.show', compact('conversation'));
    }




    public function claim(Conversation $conversation)
    {
        $conversation->update([
            'assigned_agent_id' => auth()->id(),
            'status'            => 'open',
        ]);




        return redirect()->route('agent.conversations.show', $conversation)
            ->with('success', 'Conversation claimed.');
    }



    public function close(Conversation $conversation)
    {
        $conversation->update(['status' => 'closed']);

        return redirect()->route('agent.dashboard')->with('success', 'Conversation closed.');
    }
}


// write by me but  i took help
