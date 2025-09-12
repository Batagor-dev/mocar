<?php

namespace Modules\Blog\Interfaces;

use App\Core\Contracts\BaseServiceInterface;

interface ArticleServiceInterface extends BaseServiceInterface
{
    public function getQueryDataTable();
    public function searchByName(array $filters = []);
    public function findCategory(array $filters = []);
    public function findTag(array $filters = []);
    public function articleWithAuthor(string|int $id);
}
