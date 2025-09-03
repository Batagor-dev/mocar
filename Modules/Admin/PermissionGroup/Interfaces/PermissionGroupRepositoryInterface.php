<?php

namespace Admin\PermissionGroup\Interfaces;

use App\Core\Contracts\BaseRepositoryInterface;

interface PermissionGroupRepositoryInterface extends BaseRepositoryInterface
{
    public function getQueryDataTable();
}
