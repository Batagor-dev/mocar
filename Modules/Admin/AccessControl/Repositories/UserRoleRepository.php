<?php

namespace Admin\AccessControl\Repositories;

use Admin\AccessControl\Interfaces\UserRoleRepositoryInterface;
use Admin\User\Entities\Models\User;

class UserRoleRepository implements UserRoleRepositoryInterface
{
    public function assignRole(User $user, string|array $roles): void
    {
        $user->assignRole($roles);
    }

    public function syncRoles(User $user, string|array $roles): void
    {
        $user->syncRoles($roles);
    }

    public function removeRole(User $user, string $role): void
    {
        $user->removeRole($role);
    }

    public function getRoles(User $user): array
    {
        return $user->getRoleNames()->toArray();
    }

    public function getRoleUuids(User $user): array
    {
       return $user->roles->pluck('uuid')->toArray();
    }
}
