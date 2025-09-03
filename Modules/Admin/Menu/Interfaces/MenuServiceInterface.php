<?php

namespace Admin\Menu\Interfaces;

use App\Core\Contracts\BaseServiceInterface;

interface MenuServiceInterface extends BaseServiceInterface
{
    public function getQueryDataTable();
    public function searchByName(array $filters = []);
    public function findMenuWithPermissionGroupMenuGroupMenuParent(string|int $id);
    public function searchPermissionGroupByName(array $filters = []);
    public function searchMenuGroupByName(array $filters = []);
}
