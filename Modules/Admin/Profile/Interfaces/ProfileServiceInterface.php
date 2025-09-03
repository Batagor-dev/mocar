<?php

namespace Admin\Profile\Interfaces;

use App\Core\Contracts\BaseServiceInterface;

interface ProfileServiceInterface extends BaseServiceInterface
{
    public function findProfileByUser(int $userId);
     public function updateProfileByUser(int|string $id, $data);
}
