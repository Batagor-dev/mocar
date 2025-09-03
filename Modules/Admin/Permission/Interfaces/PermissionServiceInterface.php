<?php

namespace Admin\Permission\Interfaces;

use App\Core\Contracts\BaseServiceInterface;

interface PermissionServiceInterface extends BaseServiceInterface
{
    public function getQueryDataTable();
    public function getPermissionGroups(array $filters = []);
    public function findWithParent(string|int $id);
    public function getTreePermission(array $rolePermissions);
}
