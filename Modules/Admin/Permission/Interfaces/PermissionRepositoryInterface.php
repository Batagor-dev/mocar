<?php

namespace Admin\Permission\Interfaces;

use App\Core\Contracts\BaseRepositoryInterface;

interface PermissionRepositoryInterface extends BaseRepositoryInterface
{
    public function getQueryDataTable();
}
