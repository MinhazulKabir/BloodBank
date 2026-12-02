<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Profile;
use App\Models\User;

class ProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->hasStandardAccess($user);
    }

    public function create(User $user): bool
    {
        return $this->hasStandardAccess($user);
    }

    public function view(User $user, Profile $profile): bool
    {
        return $this->ownsOrIsAdmin($user, $profile);
    }

    public function update(User $user, Profile $profile): bool
    {
        return $this->ownsOrIsAdmin($user, $profile);
    }

    public function delete(User $user, Profile $profile): bool
    {
        return $this->ownsOrIsAdmin($user, $profile);
    }

    public function restore(User $user, Profile $profile): bool
    {
        return $this->ownsOrIsAdmin($user, $profile);
    }

    public function forceDelete(User $user, Profile $profile): bool
    {
        return $this->ownsOrIsAdmin($user, $profile);
    }

    private function hasStandardAccess(User $user): bool
    {
        return in_array((int) $user->role_id, [UserRole::Admin->value, UserRole::User->value], true);
    }

    private function ownsOrIsAdmin(User $user, Profile $profile): bool
    {
        if (! $this->hasStandardAccess($user)) {
            return false;
        }

        return $user->isAdmin() || (int) $profile->user_id === (int) $user->id;
    }
}
