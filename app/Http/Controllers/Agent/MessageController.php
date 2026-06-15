<?php

namespace App\Http\Controllers\Agent;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Http\Resources\MessageResource;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request, Conversation $conversation)
    {
        $request->validate(['body' => 'required|string']);

        // wrote by me but cluade fix bugs

        $message = Message::create([

            'conversation_id' => $conversation->id,

            'sender_type' => 'agent',

            'sender_id' => auth()->id(),

            'body' => $request->body,
        ]);

        $conversation->update(['last_message_at' => now()]);

        try {
            broadcast(new MessageSent($message));
        } catch (\Exception $e) {
            \Log::warning('Broadcasting unavailable (Reverb offline): '.$e->getMessage());
        }

        if ($request->expectsJson()) {
            return new MessageResource($message);
        }

        return redirect()->route('agent.conversations.show', $conversation);
    }
}
