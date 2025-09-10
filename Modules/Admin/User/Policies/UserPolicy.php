<?php

namespace Admin\User\Policies;

use Admin\User\Entities\Models\User;
use App\Core\Policies\BasePolicy;

class UserPolicy extends BasePolicy
{
    public function view(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'User Access');
    }

    public function create(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'User Create');
    }

    public function update(User $user): bool
    {
        // bisa gabungan permission + owner check
        return $this->allowIf($user, ['User Update'], ['Super Admin','Administrator']);
    }

    public function status(User $user): bool
    {
        return $this->allowIf($user, ['User Status'], ['Super Admin','Administrator']);
    }

    public function delete(User $user): bool
    {
        return $this->allowIf($user, ['User Delete'], ['Super Admin','Administrator']);
    }

    public function role(User $user): bool
    {
        return $this->allowIf($user, ['User Role'], ['Super Admin','Administrator']);
    }
}
