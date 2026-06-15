<?php

use App\Enums\UserRole;
use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {

    $conversation = Conversation::find($conversationId);

    if (! $conversation) {
        return false;
    }

    if ($user->role === UserRole::Admin) {
        return true;
    }

    if ($user->role === UserRole::Agent) {

        $agentDepartmentIds = $user->departments->pluck('id');

        return $agentDepartmentIds->contains($conversation->department_id);
    }

    return false;
});

// department presence channel
Broadcast::channel('department.{departmentId}', function ($user, $departmentId) {

    if ($user->role === UserRole::Admin) {

        return ['id' => $user->id, 'name' => $user->name, 'role' => $user->role->value];
    }

    if (! $user->departments->pluck('id')->contains((int) $departmentId)) {
        return false;
    }

    return ['id' => $user->id, 'name' => $user->name, 'role' => $user->role->value];
});

// private channel for admin real-time agent status updates
Broadcast::channel('admin.status', function ($user) {
    return $user->role === UserRole::Admin;
});
