<?php

namespace Admin\MenuGroup\DataTables;

use App\Core\DataTables\BaseDataTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Admin\MenuGroup\Interfaces\MenuGroupServiceInterface;
use Admin\MenuGroup\Models\MenuGroup;

class MenuGroupDataTable extends BaseDataTable
{
    protected bool $useJoin;

    public function __construct(MenuGroupServiceInterface $MenuGroupService)
    {
        parent::__construct($MenuGroupService->getQueryDataTable());
    }

    protected function applyGlobalSearch($query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->where('menu_groups.name', 'like', "%{$search}%");
        });
    }

    protected array $columns = [
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'responsivePriority' => 1],
        ['data' => 'name', 'name' => 'menu_groups.name', 'title' => 'Menu Group','responsivePriority' => 1],
        ['data' => 'created_at', 'name' => 'menu_groups.created_at', 'title' => 'Tanggal Dibuat','responsivePriority' => 4],
        ['data' => 'updated_at', 'name' => 'menu_groups.updated_at', 'title' => 'Tanggal Dirubah','responsivePriority' => 4],
    ];

    public function getColumns(): array
    {
        $cols = $this->columns;

        if(auth()->user()->canAny('Menu Group Update','Menu Group Delete')){
            $cols[] = ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false,'responsivePriority' => 1];
        }

        return $cols;
    }
}
