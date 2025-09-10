<?php

namespace Admin\Permission\Policies;

use Admin\User\Entities\Models\User;
use App\Core\Policies\BasePolicy;

class PermissionPolicy extends BasePolicy
{
    public function view(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Permission Access');
    }

    public function create(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Permission Create');
    }

    public function update(User $user): bool
    {
        // bisa gabungan permission + owner check
        return $this->allowIf($user, ['Permission Update'], ['Super Admin','Administrator']);
    }

    public function delete(User $user): bool
    {
        return $this->allowIf($user, ['Permission Delete'], ['Super Admin','Administrator']);
    }
}
