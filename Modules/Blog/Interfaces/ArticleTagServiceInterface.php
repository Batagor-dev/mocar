<?php

namespace Modules\Blog\Interfaces;

use App\Core\Contracts\BaseServiceInterface;

interface ArticleTagServiceInterface extends BaseServiceInterface
{
    public function getQueryDataTable();
    public function searchByName(array $filters = []);
}
