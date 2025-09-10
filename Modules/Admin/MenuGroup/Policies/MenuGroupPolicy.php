<?php

namespace Admin\MenuGroup\Policies;

use Admin\User\Entities\Models\User;
use App\Core\Policies\BasePolicy;

class MenuGroupPolicy extends BasePolicy
{
    public function view(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Menu Group Access');
    }

    public function create(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Menu Group Create');
    }

    public function update(User $user): bool
    {
        // bisa gabungan permission + owner check
        return $this->allowIf($user, ['Menu Group Update'], ['Super Admin','Administrator']);
    }

    public function delete(User $user): bool
    {
        return $this->allowIf($user, ['Menu Group Delete'], ['Super Admin','Administrator']);
    }
}
