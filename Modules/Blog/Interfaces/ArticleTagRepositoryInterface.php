<?php

namespace Modules\Blog\Interfaces;

use App\Core\Contracts\BaseRepositoryInterface;

interface ArticleTagRepositoryInterface extends BaseRepositoryInterface
{
    public function getQueryDataTable();
}
