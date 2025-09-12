<?php

namespace Modules\Blog\Repositories;

use Modules\Blog\Interfaces\ArticleTagRepositoryInterface;
use App\Core\Repositories\BaseRepository;
use Modules\Blog\Entities\Models\ArticleTag;
use Illuminate\Support\Facades\DB;

class ArticleTagRepository extends BaseRepository implements ArticleTagRepositoryInterface
{
    public function __construct(ArticleTag $article_tag){
        parent::__construct($article_tag);
    }

    /**
     * Query untuk DataTable
     */
    public function getQueryDataTable()
    {
        $query = $this->query()
            ->select([
                'article_tags.uuid',
                'article_tags.title',
                'article_tags.slug',
                'article_tags.created_at',
                'article_tags.updated_at',
            ]);
        return $query;
    }
}
