<?php

namespace Admin\MenuGroup\Interfaces;

use App\Core\Contracts\BaseServiceInterface;

interface MenuGroupServiceInterface extends BaseServiceInterface
{
    public function getQueryDataTable();
    public function searchByName(array $filters = []);
}
