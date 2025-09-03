<?php

namespace Admin\Profile\Interfaces;

use App\Core\Contracts\BaseRepositoryInterface;

interface ProfileRepositoryInterface extends BaseRepositoryInterface
{
    public function findProfileByUser(int $userId);
}
