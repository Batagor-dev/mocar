<?php

namespace Modules\Blog\Policies;

use Admin\User\Entities\Models\User;
use App\Core\Policies\BasePolicy;

class ArticleTagPolicy extends BasePolicy
{
    public function view(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Article Tag Access');
    }

    public function create(User $user): bool
    {
        return $this->allowIfHasPermission($user, 'Article Tag Create');
    }

    public function update(User $user): bool
    {
        // bisa gabungan permission + owner check
        return $this->allowIf($user, ['Article Tag Update'], ['Super Admin','Administrator']);
    }

    public function delete(User $user): bool
    {
        return $this->allowIf($user, ['Article Tag Delete'], ['Super Admin','Administrator']);
    }
}
