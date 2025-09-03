<?php

namespace Admin\User\Interfaces;

use App\Core\Contracts\BaseRepositoryInterface;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function getQueryDataTable();
}
