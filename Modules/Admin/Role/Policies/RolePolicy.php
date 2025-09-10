<?php

namespace Admin\Role\Policies;

use Admin\User\Entities\Models\User;
use App\Core\Policies\BasePolicy;

class RolePolicy extends BasePolicy
{
    public function view(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Role Access');
    }

    public function create(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Role Create');
    }

    public function update(User $user): bool
    {
        // bisa gabungan permission + owner check
        return $this->allowIf($user, ['Role Update'], ['Super Admin','Administrator']);
    }

    public function delete(User $user): bool
    {
        return $this->allowIf($user, ['Role Delete'], ['Super Admin','Administrator']);
    }

    public function permission(User $user): bool
    {
        return $this->allowIf($user, ['Role Permission'], ['Super Admin','Administrator']);
    }
}
