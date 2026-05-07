<?php

use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;


Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {


    $conversation = Conversation::find($conversationId);

    if (!$conversation) return false;


    if ($user->role === 'admin') return true;


    if ($user->role === 'agent') {


        $agentDepartmentIds = $user->departments->pluck('id');


        return $agentDepartmentIds->contains($conversation->department_id);
    }

    return false;
});

// department presence channel
Broadcast::channel('department.{departmentId}', function ($user, $departmentId) {

    if ($user->role === 'admin') {


        return ['id' => $user->id, 'name' => $user->name, 'role' => $user->role];
    }

    if (!$user->departments->pluck('id')->contains((int)$departmentId)) {
        return false;
    }

    return ['id' => $user->id, 'name' => $user->name, 'role' => $user->role];
});

// private channel for admin real-time agent status updates
Broadcast::channel('admin.status', function ($user) {
    return $user->role === 'admin';
});
