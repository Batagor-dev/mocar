<?php

namespace Admin\Pengaturan\Policies;

use Admin\User\Entities\Models\User;
use App\Core\Policies\BasePolicy;

class PengaturanPolicy extends BasePolicy
{
    public function seo_view(User $user): bool
    {
        // bisa gabungan permission + owner check
        return $this->allowIf($user, ['Pengaturan SEO Access'], ['Super Admin','Administrator']);
    }

    public function seo_create(User $user): bool
    {
        return $this->allowIf($user, ['Pengaturan SEO Create'], ['Super Admin','Administrator']);
    }

    public function umum_view(User $user): bool
    {
        // bisa gabungan permission + owner check
        return $this->allowIf($user, ['Pengaturan Umum Access'], ['Super Admin','Administrator']);
    }

    public function umum_create(User $user): bool
    {
        return $this->allowIf($user, ['Pengaturan Umum Create'], ['Super Admin','Administrator']);
    }
}
