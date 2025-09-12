<?php

namespace Modules\Blog\Interfaces;

use App\Core\Contracts\BaseRepositoryInterface;

interface ArticleRepositoryInterface extends BaseRepositoryInterface
{
    public function getQueryDataTable();
}
