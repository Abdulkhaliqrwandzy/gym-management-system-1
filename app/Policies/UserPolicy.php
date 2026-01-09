<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function view(User $user, User $model): bool
    {
        return $user->id === $model->id || $user->hasRole('admin');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, User $model): bool
    {
        if ($user->id === $model->id) {
            return !request()->has('role') || $user->hasRole('admin');
        }
        return $user->hasRole('admin');
    }

    public function delete(User $user, User $model): bool
    {
        return $user->hasRole('admin') &&
               $user->id !== $model->id &&
               $model->canBeDeleted();
    }

    public function activate(User $user, User $model): bool
    {
        return $user->hasRole('admin') && $user->id !== $model->id;
    }

    public function assignRole(User $user, User $model, string $role): bool
    {
        if ($role === 'admin') {
            return $user->hasRole('admin') && User::canCreateAdmin();
        }
        return $user->hasRole('admin');
    }
}
