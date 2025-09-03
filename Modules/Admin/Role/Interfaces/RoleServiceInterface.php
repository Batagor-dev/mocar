<?php

namespace Admin\Role\Interfaces;

use App\Core\Contracts\BaseServiceInterface;

interface RoleServiceInterface extends BaseServiceInterface
{
    public function getQueryDataTable();
    public function getTreePermission(array $roles = []);
    public function permissions($id, array $data);
    public function searchRoleByName(array $filters = []);
}
