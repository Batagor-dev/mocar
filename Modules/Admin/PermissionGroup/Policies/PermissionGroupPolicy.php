<?php

namespace Admin\PermissionGroup\Policies;

use Admin\User\Entities\Models\User;
use App\Core\Policies\BasePolicy;

class PermissionGroupPolicy extends BasePolicy
{
    public function view(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Permission Group Access');
    }

    public function create(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Permission Group Create');
    }

    public function update(User $user): bool
    {
        // bisa gabungan permission + owner check
        return $this->allowIf($user, ['Permission Group Update'], ['Super Admin','Administrator']);
    }

    public function delete(User $user): bool
    {
        return $this->allowIf($user, ['Permission Group Delete'], ['Super Admin','Administrator']);
    }
}
