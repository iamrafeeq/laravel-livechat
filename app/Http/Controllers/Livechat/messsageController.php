<?php

namespace App\Http\Controllers\Livechat;

use App\Http\Controllers\Controller;
use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Guest;
use Illuminate\Http\Request;

class messsageController extends Controller
{

// wrote by me 80% cluade solved the error 



    public function store(Request $request, Conversation $conversation)
    {
        $request->validate([
            'guest_id' => 'required|string|exists:guests,guest_id',
            'body'     => 'required|string|max:5000',
        ]);

        $guest = Guest::where('guest_id', $request->guest_id)->first();

        if ($conversation->guest_id !== $guest->guest_id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $message = $conversation->messages()->create([
            'sender_type' => 'guest',
            'sender_id'   => $guest->id,
            'body'        => $request->body,
        ]);

        try {
            broadcast(new MessageSent($message));
        } catch (\Exception $e) {
            \Log::warning('Broadcasting unavailable (Reverb offline): ' . $e->getMessage());
        }

        return response()->json([
            'message' => $message,
        ], 201);
    }


    public function index(Request $request , Conversation $conversation){
        $request->validate([
             'guest_id' => 'required|string|exists:guests,guest_id',
        ]);

        $guest = Guest::where('guest_id', $request->guest_id)->first();

        if ($conversation->guest_id !== $guest->guest_id) {
            return response()->json([
             'message' => 'Unauthorized'
            ],403);
        }


       $messages = $conversation->messages()
        ->orderBy('created_at', 'asc')
        ->get();

         return response()->json($messages, 200);
    }
}
