<?php

namespace Admin\Menu\Policies;

use Admin\User\Entities\Models\User;
use App\Core\Policies\BasePolicy;

class MenuPolicy extends BasePolicy
{
    public function view(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Menu Access');
    }

    public function create(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Menu Create');
    }

    public function update(User $user): bool
    {
        // bisa gabungan permission + owner check
        return $this->allowIf($user, ['Menu Update'], ['Super Admin','Administrator']);
    }

    public function delete(User $user): bool
    {
        return $this->allowIf($user, ['Menu Delete'], ['Super Admin','Administrator']);
    }
}
