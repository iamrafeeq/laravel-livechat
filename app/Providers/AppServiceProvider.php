<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        RateLimiter::for('guest-register', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('conversation-create', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('message-send', function (Request $request) {
            return Limit::perMinute(30)->by($request->input('guest_id') ?? $request->ip());
        });

        RateLimiter::for('broadcasting-auth', function (Request $request) {
            return Limit::perMinute(20)->by($request->ip());
        });
    }
}
