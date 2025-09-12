<?php

namespace Modules\Blog\Interfaces;

use App\Core\Contracts\BaseRepositoryInterface;

interface ArticleCategoryRepositoryInterface extends BaseRepositoryInterface
{
    public function getQueryDataTable();
}
