<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureRateLimiting();
        $this->shareSidebarBoards();
    }

    private function shareSidebarBoards(): void
    {
        View::composer('layouts.app', function ($view): void {
            $user = Auth::user();

            $view->with('sidebarBoards', $user === null ? collect() : $user->boards()
                ->withCount(['tasks' => fn (Builder $query) => $query->active()])
                ->get());
        });
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('google-redirect', fn (Request $request) => Limit::perMinutes(10, 20)
            ->by($request->ip()));

        RateLimiter::for('google-callback', fn (Request $request) => Limit::perMinutes(10, 20)
            ->by($request->ip()));

        RateLimiter::for('boards-store', fn (Request $request) => Limit::perHour(10)
            ->by((string) $request->user()?->getKey()));
    }
}
