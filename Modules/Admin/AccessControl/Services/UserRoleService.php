<?php

namespace Admin\AccessControl\Services;

use Admin\AccessControl\Interfaces\UserRoleRepositoryInterface;
use Admin\AccessControl\Interfaces\UserRoleServiceInterface;

use Admin\User\Interfaces\UserServiceInterface;
use Admin\Role\Interfaces\RoleServiceInterface;

use Admin\User\Entities\Models\User;

class UserRoleService implements UserRoleServiceInterface
{
    protected UserRoleRepositoryInterface $repository;
    protected UserServiceInterface $userService;
    protected RoleServiceInterface $roleService;
    public function __construct(UserRoleRepositoryInterface $repository, UserServiceInterface $userService, RoleServiceInterface $roleService)
    {
        $this->repository = $repository;
        $this->userService = $userService;
        $this->roleService = $roleService;
    }

    public function assignRole(User $user, string|array $roles): void
    {
        $this->repository->assignRole($user, $roles);
    }

    public function syncRoles(User $user, string|array $roles): void
    {
        $roles = $this->roleService->all([['uuid', 'in', $roles['roles']]])->pluck('name')->toArray();
        $this->repository->syncRoles($user, $roles);
    }

    public function removeRole(User $user, string $role): void
    {
        $this->repository->removeRole($user, $role);
    }

    public function hasRole(User $user, string $role): bool
    {
        return in_array($role, $this->repository->getRoles($user));
    }

    public function getRoles(User $user): array
    {
        return $this->repository->getRoles($user);
    }

    public function getRoleUuids(User $user): array
    {
        return $this->repository->getRoleUuids($user);
    }
}
