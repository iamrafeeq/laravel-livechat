<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Events\AgentStatusChanged;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $request->user()->update(['is_online' => true]);
        try {
            broadcast(new AgentStatusChanged($request->user(), 'online'));
        } catch (\Exception $e) {
            \Log::warning('Broadcasting unavailable (Reverb offline): '.$e->getMessage());
        }

        $role = $request->user()->role;

        if ($role === UserRole::Admin) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($role === UserRole::Agent) {
            return redirect()->intended(route('agent.dashboard'));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            $user->update(['is_online' => false]);
            try {
                broadcast(new AgentStatusChanged($user, 'offline'));
            } catch (\Exception $e) {
                \Log::warning('Broadcasting unavailable (Reverb offline): '.$e->getMessage());
            }
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
