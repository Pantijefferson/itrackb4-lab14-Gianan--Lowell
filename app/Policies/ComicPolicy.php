<?php

namespace App\Policies;

use App\Models\Comic;
use App\Models\User;

class ComicPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Comic $comic): bool
    {
        return true;
    }

   public function create(User $user): bool
{
    return $user->role === 'admin';
}

    public function update(User $user, Comic $comic): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Comic $comic): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Comic $comic): bool
    {
        return false;
    }

    public function forceDelete(User $user, Comic $comic): bool
    {
        return false;
    }
}