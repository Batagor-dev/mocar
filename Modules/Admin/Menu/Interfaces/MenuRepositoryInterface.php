<?php

namespace Admin\Menu\Interfaces;

use App\Core\Contracts\BaseRepositoryInterface;

interface MenuRepositoryInterface extends BaseRepositoryInterface
{
    public function getQueryDataTable();
}
