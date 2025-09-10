<?php

namespace App\Core\Policies;

use Admin\User\Entities\Models\User;

abstract class BasePolicy
{
    /**
     * Cek global super admin
     */
    protected function isSuperAdmin(User $user): bool
    {
        return $user->hasRole('Super Admin'); // pakai Spatie Role
    }

    /**
     * Cek permission berdasarkan string
     */
    protected function allowIfHasPermission(User $user, string $permission): bool
    {
        if ($this->isSuperAdmin($user)) {
            return true;
        }

        return $user->can($permission);
    }

    /**
     * Cek role user
     */
    protected function allowIfHasRole(User $user, string|array $roles): bool
    {
        if ($this->isSuperAdmin($user)) {
            return true;
        }

        return $user->hasRole($roles);
    }

    /**
     * Cek apakah user adalah pemilik resource (misal by user_id)
     */
    protected function allowIfOwner(User $user, $model, string $column = 'user_id'): bool
    {
        if ($this->isSuperAdmin($user)) {
            return true;
        }

        return $model->{$column} === $user->id;
    }

    /**
     * Kombinasi role atau permission
     */
    protected function allowIf(User $user, array $permissions = [], array $roles = []): bool
    {
        if ($this->isSuperAdmin($user)) {
            return true;
        }

        if (!empty($permissions)) {
            foreach ($permissions as $perm) {
                if ($user->can($perm)) {
                    return true;
                }
            }
        }

        if (!empty($roles)) {
            return $user->hasAnyRole($roles);
        }

        return false;
    }
}
