<?php

namespace Modules\Blog\Policies;

use Admin\User\Entities\Models\User;
use App\Core\Policies\BasePolicy;

class ArticleCategoryPolicy extends BasePolicy
{
    public function view(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Article Category Access');
    }

    public function create(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Article Category Create');
    }

    public function update(User $user): bool
    {
        // bisa gabungan permission + owner check
        return $this->allowIf($user, ['Article Category Update'], ['Super Admin','Administrator']);
    }

    public function delete(User $user): bool
    {
        return $this->allowIf($user, ['Article Category Delete'], ['Super Admin','Administrator']);
    }
}
