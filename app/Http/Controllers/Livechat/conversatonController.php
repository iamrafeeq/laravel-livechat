<?php

namespace App\Http\Controllers\Livechat;

use App\Http\Controllers\Controller;
use App\Http\Resources\ConversationResource;
use App\Models\Conversation;
use App\Models\Department;
use App\Models\Guest;
use App\Services\MessageRouter;
use Illuminate\Http\Request;

// use App\Models\Department;
class conversatonController extends Controller
{
    // wrote by me and just some error solved by cluade

    public function conversation(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|string|exists:guests,guest_id',
            'first_message' => 'required|string|max:5000',
        ]);

        $router = new MessageRouter;
        $slug = $router->detectDepartment($request->first_message);

        $department = Department::where('slug', $slug)->first();
        $existing = Conversation::where('guest_id', $request->guest_id)

            ->where('status', '!=', 'closed')
            ->first();

        if ($existing) {
            $token = hash_hmac('sha256', $existing->id . ':' . $request->guest_id, config('app.key'));

            return response()->json([
                'conversation' => new ConversationResource($existing),
                'message'      => null,
                'guest_token'  => $token,
            ], 200);
        }

        $conversation = Conversation::create([
            'guest_id'          => $request->guest_id,
            'department_id'     => $department->id,
            'status'            => 'pending',
            'assigned_agent_id' => null,
            'last_message_at'   => now(),
        ]);

        $message = $conversation->messages()->create([
            'sender_type' => 'guest',
            'sender_id'   => $request->guest_id,
            'body'        => $request->first_message,
        ]);

        $token = hash_hmac('sha256', $conversation->id . ':' . $request->guest_id, config('app.key'));

        return response()->json([
            'conversation' => new ConversationResource($conversation),
            'message'      => $message,
            'guest_token'  => $token,
        ], 201);

    }

    public function getConversation(Request $request, Conversation $conversation)
    {
        $request->validate([
            'guest_id' => 'required|string|exists:guests,guest_id',
        ]);

        $guest = Guest::where('guest_id', $request->guest_id)->first();

        if ($conversation->guest_id !== $guest->id) {
            return response()->json([
                'message' => 'Unauthorized access to conversation',
            ], 403);
        }

        return new ConversationResource($conversation->load('department', 'assignedAgent'));
    }

    public function closeConversation(Request $request, Conversation $closeconversation)
    {
        $request->validate([
            'guest_id' => 'required|string|exists:guests,guest_id',
        ]);

        $guest = Guest::where('guest_id', $request->guest_id)->first();

        if ($closeconversation->guest_id !== $guest->id) {

            return response()->json([

                'message' => 'Unauthorized access to conversation',
            ], 403);
        }

        $closeconversation->update(['status' => 'closed']);

        return response()->json([
            'message' => 'Conversation closed successfully',
        ], 200);
    }
}
