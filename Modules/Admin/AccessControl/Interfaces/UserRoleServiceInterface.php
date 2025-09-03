<?php

namespace Admin\AccessControl\Interfaces;

use Admin\User\Entities\Models\User;

interface UserRoleServiceInterface
{
    public function assignRole(User $user, string|array $roles): void;
    public function syncRoles(User $user, string|array $roles): void;
    public function removeRole(User $user, string $role): void;
    public function hasRole(User $user, string $role): bool;
    public function getRoles(User $user): array;
    public function getRoleUuids(User $user): array;
}
