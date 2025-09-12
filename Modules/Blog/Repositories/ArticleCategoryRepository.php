<?php

namespace Modules\Blog\Repositories;

use Modules\Blog\Interfaces\ArticleCategoryRepositoryInterface;
use App\Core\Repositories\BaseRepository;
use Modules\Blog\Entities\Models\ArticleCategory;
use Illuminate\Support\Facades\DB;

class ArticleCategoryRepository extends BaseRepository implements ArticleCategoryRepositoryInterface
{
    public function __construct(ArticleCategory $article_category){
        parent::__construct($article_category);
    }

    /**
     * Query untuk DataTable
     */
    public function getQueryDataTable()
    {
        $query = $this->query()
            ->select([
                'article_categories.uuid',
                'article_categories.title',
                'article_categories.description',
                'article_categories.slug',
                'article_categories.created_at',
                'article_categories.updated_at',
            ]);
        return $query;
    }
}
