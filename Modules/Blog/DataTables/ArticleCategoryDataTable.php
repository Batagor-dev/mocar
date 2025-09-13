<?php

namespace Modules\Blog\DataTables;

use App\Core\DataTables\BaseDataTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Modules\Blog\Interfaces\ArticleCategoryServiceInterface;
use Modules\Blog\Models\ArticleCategory;

class ArticleCategoryDataTable extends BaseDataTable
{
    protected bool $useJoin;

    public function __construct(ArticleCategoryServiceInterface $articleCategoryService)
    {
        parent::__construct($articleCategoryService->getQueryDataTable());
    }

    protected function applyGlobalSearch($query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->where('article_categories.title', 'like', "%{$search}%");
        });
    }

    protected array $columns = [
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'responsivePriority' => 1],
        ['data' => 'title', 'name' => 'article_categories.title', 'title' => 'Category','responsivePriority' => 1],
        ['data' => 'slug', 'name' => 'article_categories.slug', 'title' => 'Slug','responsivePriority' => 1],
        ['data' => 'description', 'name' => 'article_categories.description', 'title' => 'Deskripsi','responsivePriority' => 3],
        ['data' => 'created_at', 'name' => 'article_categories.created_at', 'title' => 'Tanggal Dibuat','responsivePriority' => 4],
        ['data' => 'updated_at', 'name' => 'article_categories.updated_at', 'title' => 'Tanggal Dirubah','responsivePriority' => 4],
    ];

    public function getColumns(): array
    {
        $cols = $this->columns;

        if(auth()->user()->canAny(['Article Category Update','Article Category Delete'])){
            $cols[] = ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false,'responsivePriority' => 1];
        }

        return $cols;
    }
}
