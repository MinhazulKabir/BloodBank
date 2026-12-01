<?php

namespace App\Providers;

use App\Profile;
use App\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    /**
     * Register application authorization gates.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        $adminOnlyGates = [
            'user_management_access',
            'role_access', 'role_create', 'role_edit', 'role_view', 'role_delete',
            'user_access', 'user_create', 'user_edit', 'user_view', 'user_delete',
            'blog_access', 'blog_create', 'blog_edit', 'blog_view', 'blog_delete',
            'message_access', 'message_delete',
        ];

        foreach ($adminOnlyGates as $ability) {
            Gate::define($ability, static fn (User $user): bool => $user->isAdmin());
        }

        Gate::define('profile_access', static fn (User $user): bool => in_array((int) $user->role_id, [User::ROLE_ADMIN, User::ROLE_USER], true));
        Gate::define('profile_create', static fn (User $user): bool => in_array((int) $user->role_id, [User::ROLE_ADMIN, User::ROLE_USER], true));

        foreach (['profile_view', 'profile_edit', 'profile_delete'] as $ability) {
            Gate::define($ability, static function (User $user, ?Profile $profile = null): bool {
                if (! in_array((int) $user->role_id, [User::ROLE_ADMIN, User::ROLE_USER], true)) {
                    return false;
                }

                if ($user->isAdmin() || $profile === null) {
                    return true;
                }

                return (int) $profile->user_id === (int) $user->id;
            });
        }
    }
}
