<?php

namespace Modules\Blog\DataTables;

use App\Core\DataTables\BaseDataTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Modules\Blog\Interfaces\ArticleTagServiceInterface;
use Modules\Blog\Models\ArticleTag;

class ArticleTagDataTable extends BaseDataTable
{
    protected bool $useJoin;

    public function __construct(ArticleTagServiceInterface $articleTagService)
    {
        parent::__construct($articleTagService->getQueryDataTable());
    }

    protected function applyGlobalSearch($query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->where('article_tags.title', 'like', "%{$search}%");
        });
    }

    protected array $columns = [
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'responsivePriority' => 1],
        ['data' => 'title', 'name' => 'article_tags.title', 'title' => 'Tag','responsivePriority' => 1],
        ['data' => 'slug', 'name' => 'article_tags.slug', 'title' => 'Slug','responsivePriority' => 1],
        ['data' => 'created_at', 'name' => 'article_tags.created_at', 'title' => 'Tanggal Dibuat','responsivePriority' => 4],
        ['data' => 'updated_at', 'name' => 'article_tags.updated_at', 'title' => 'Tanggal Dirubah','responsivePriority' => 4],
    ];

    public function getColumns(): array
    {
        $cols = $this->columns;

        if(auth()->user()->canAny(['Article Tag Update','Article Tag Delete'])){
            $cols[] = ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false,'responsivePriority' => 1];
        }

        return $cols;
    }
}
