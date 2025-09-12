<?php

namespace Modules\Blog\Policies;

use Admin\User\Entities\Models\User;
use App\Core\Policies\BasePolicy;

class ArticlePolicy extends BasePolicy
{
    public function view(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Article Access');
    }

    public function create(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Article Create');
    }

    public function update(User $user): bool
    {
        // bisa gabungan permission + owner check
        return $this->allowIf($user, ['Article Update'], ['Super Admin','Administrator']);
    }

    public function delete(User $user): bool
    {
        return $this->allowIf($user, ['Article Delete'], ['Super Admin','Administrator']);
    }
}
