<?php

namespace Admin\MenuGroup\Interfaces;

use App\Core\Contracts\BaseRepositoryInterface;

interface MenuGroupRepositoryInterface extends BaseRepositoryInterface
{
    public function getQueryDataTable();
}
