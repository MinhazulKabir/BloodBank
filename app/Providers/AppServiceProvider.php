<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\User;
use App\Policies\ProfilePolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        Gate::policy(Profile::class, ProfilePolicy::class);
        Gate::define('admin', static fn (User $user): bool => $user->isAdmin());

        RateLimiter::for('login', static fn (Request $request): Limit => Limit::perMinute(10)->by(
            strtolower((string) $request->input('email')) . '|' . $request->ip()
        ));

        RateLimiter::for('public-forms', static fn (Request $request): Limit => Limit::perMinute(10)->by($request->ip()));

        View::composer('layouts.app', static function (\Illuminate\View\View $view): void {
            $user = Auth::user();
            $unreadMessagesCount = $user?->isAdmin()
                ? ContactMessage::query()->where('is_read', false)->count()
                : 0;

            $view->with('unreadMessagesCount', $unreadMessagesCount);
        });
    }
}
