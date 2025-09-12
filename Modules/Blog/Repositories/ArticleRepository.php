<?php

namespace Modules\Blog\Repositories;

use Modules\Blog\Interfaces\ArticleRepositoryInterface;
use App\Core\Repositories\BaseRepository;
use Modules\Blog\Entities\Models\Article;
use Illuminate\Support\Facades\DB;

class ArticleRepository extends BaseRepository implements ArticleRepositoryInterface
{
    public function __construct(Article $article){
        parent::__construct($article);
    }

    /**
     * Query untuk DataTable
     */
    public function getQueryDataTable()
    {
        $query = $this->query()
            ->select([
                'articles.uuid',
                'articles.title',
                'articles.published_at',
                'articles.thumbnail',
                'articles.slug',
                'articles.status',
                'articles.created_at',
                'articles.updated_at',
            ]);

        return $query;
    }

}
