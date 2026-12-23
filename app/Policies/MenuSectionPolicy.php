<?php

namespace App\Policies;

use App\Models\MenuSection;
use App\Models\User;

class MenuSectionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, MenuSection $menuSection): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, MenuSection $menuSection): bool
    {
        return true;
    }

    public function delete(User $user, MenuSection $menuSection): bool
    {
        return false;
    }
}

