<?php

namespace Admin\PermissionGroup\Interfaces;

use App\Core\Contracts\BaseServiceInterface;

interface PermissionGroupServiceInterface extends BaseServiceInterface
{
    public function getQueryDataTable();
    public function searchByName(array $filters = []);
    public function findWithParent(string|int $id);
}
