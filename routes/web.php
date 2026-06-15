<?php

use App\Enums\UserRole;
use App\Events\AgentStatusChanged;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Agent;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === UserRole::Admin) {
        return redirect()->route('admin.dashboard');
    }
    if ($role === UserRole::Agent) {
        return redirect()->route('agent.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('agents', Admin\AgentController::class);

    Route::get('/conversations', [Admin\ConversationController::class, 'index'])->name('conversations.index');
});

// wrote by me and just fixed  syntex error or etc small changes by cluade

// Agent routes
Route::prefix('agent')->middleware(['auth', 'agent'])->name('agent.')->group(function () {
    Route::get('/dashboard', [Agent\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/conversations/{conversation}', [Agent\ConversationController::class, 'show'])->name('conversations.show');
    Route::post('/conversations/{conversation}/claim', [Agent\ConversationController::class, 'claim'])->name('conversations.claim');
    Route::post('/conversations/{conversation}/close', [Agent\ConversationController::class, 'close'])->name('conversations.close');
    Route::post('/conversations/{conversation}/messages', [Agent\MessageController::class, 'store'])->name('conversations.messages.store');
});

Route::post('/agent/offline', function () {
    if (auth()->check()) {
        $user = auth()->user();
        $user->update(['is_online' => false]);
        broadcast(new AgentStatusChanged($user, 'offline'));
    }

    return response()->json(['ok' => true]);
})->middleware('auth');

require __DIR__.'/auth.php';
