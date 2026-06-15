<?php

use App\Enums\UserRole;
use App\Http\Controllers\Livechat\conversatonController;
use App\Http\Controllers\Livechat\GuestController;
use App\Http\Controllers\Livechat\MessageController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// use Symfony\Component\Mime\MessageConverter;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/guests', [GuestController::class, 'createGuest'])->middleware('throttle:guest-register');

Route::post('conversations', [conversatonController::class, 'conversation'])->middleware('throttle:conversation-create');

Route::get('getconversations/{conversation}', [conversatonController::class, 'getConversation']);

Route::get('closeconversations/{closeconversation}', [conversatonController::class, 'closeConversation']);

Route::get('/conversations/{conversation}/messages', [MessageController::class, 'index']);

Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])->middleware('throttle:message-send');

Route::get('/departments/{department}/agents/online', function ($department) {

    $count = User::whereHas('departments', function ($q) use ($department) {

        $q->where('departments.id', $department);

    })->where('is_online', true)->count();

    return response()->json(['online_count' => $count]);
});

Route::post('/broadcasting/auth/guest', function (Request $request) {
    $request->validate([
        'guest_id' => 'required|string',

        'conversation_id' => 'required|integer',

        'guest_token' => 'required|string',

        'channel_name' => 'required|string',

        'socket_id' => 'required|string',
    ]);

    $expected = hash_hmac('sha256', $request->conversation_id . ':' . $request->guest_id, config('app.key'));

    if (! hash_equals($expected, $request->guest_token)) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    $key = config('broadcasting.connections.reverb.key');

    $secret = config('broadcasting.connections.reverb.secret');

    $signature = hash_hmac('sha256', $request->socket_id.':'.$request->channel_name, $secret);

    return response()->json(['auth' => $key.':'.$signature]);
})->middleware('throttle:broadcasting-auth');

Route::get('/agents/online', function () {

    $count = User::where('role', UserRole::Agent)

        ->where('is_online', true)

        ->count();

    return response()->json([

        'online_count' => $count,

        'is_online' => $count > 0,
    ]);
});
