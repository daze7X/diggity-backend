<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserLicense;

class UserLicensePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function view(User $user, UserLicense $userLicense): bool
    {
        return $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, UserLicense $userLicense): bool
    {
        return $user->isSuperAdmin();
    }

    public function delete(User $user, UserLicense $userLicense): bool
    {
        return $user->isSuperAdmin();
    }
}
