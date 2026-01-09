<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Trainer;
use Illuminate\Auth\Access\HandlesAuthorization;

class TrainerPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'trainer']);
    }

    public function view(User $user, Trainer $trainer): bool
    {
        return $user->hasRole('admin') ||
               $user->trainer_id === $trainer->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Trainer $trainer): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Trainer $trainer): bool
    {
        return $user->hasRole('admin') &&
               $trainer->courses()->count() === 0 &&
               $trainer->users()->count() === 0;
    }
}
