<?php

namespace App\Policies;

use App\Models\StaticPageSeo;
use App\Models\User;

class StaticPageSeoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function view(User $user, StaticPageSeo $staticPageSeo): bool
    {
        return $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, StaticPageSeo $staticPageSeo): bool
    {
        return $user->isSuperAdmin();
    }

    public function delete(User $user, StaticPageSeo $staticPageSeo): bool
    {
        return $user->isSuperAdmin();
    }
}
