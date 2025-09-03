<?php

namespace Admin\Role\Interfaces;

use App\Core\Contracts\BaseRepositoryInterface;

interface RoleRepositoryInterface extends BaseRepositoryInterface
{
    public function getQueryDataTable();
    public function permissions($id, array $data);
}
