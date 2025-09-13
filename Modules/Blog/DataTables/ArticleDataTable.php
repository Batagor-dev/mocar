<?php

namespace Modules\Blog\DataTables;

use App\Core\DataTables\BaseDataTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Modules\Blog\Interfaces\ArticleServiceInterface;
use Modules\Blog\Models\Article;

class ArticleDataTable extends BaseDataTable
{
    protected bool $useJoin;

    public function __construct(ArticleServiceInterface $articleService)
    {
        parent::__construct($articleService->getQueryDataTable());
    }

    protected function applyGlobalSearch($query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->where('articles.title', 'like', "%{$search}%");
        });
    }

    protected array $columns = [
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'responsivePriority' => 1],
        ['data' => 'thumbnail', 'name' => 'articles.thumbnail', 'title' => 'Thumbnail','responsivePriority' => 4, 'orderable' => false, 'searchable' => false],
        ['data' => 'title', 'name' => 'articles.title', 'title' => 'Title','responsivePriority' => 1],
        ['data' => 'slug', 'name' => 'articles.slug', 'title' => 'Slug','responsivePriority' => 1],
        ['data' => 'status', 'name' => 'articles.status', 'title' => 'Status','responsivePriority' => 2],
        ['data' => 'published_at', 'name' => 'articles.published_at', 'title' => 'Publish','responsivePriority' => 3],
        ['data' => 'created_at', 'name' => 'articles.created_at', 'title' => 'Tanggal Dibuat','responsivePriority' => 4],
        ['data' => 'updated_at', 'name' => 'articles.updated_at', 'title' => 'Tanggal Dirubah','responsivePriority' => 4],
    ];

    public function getColumns(): array
    {
        $cols = $this->columns;

        if(auth()->user()->canAny(['Article Update','Article Delete'])){
            $cols[] = ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false,'responsivePriority' => 1];
        }

        return $cols;
    }
}
