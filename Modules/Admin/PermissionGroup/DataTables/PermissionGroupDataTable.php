<?php

namespace Admin\PermissionGroup\DataTables;

use App\Core\DataTables\BaseDataTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Admin\PermissionGroup\Interfaces\PermissionGroupServiceInterface;
use Admin\PermissionGroup\Models\PermissionGroup;

class PermissionGroupDataTable extends BaseDataTable
{
    protected bool $useJoin;

    public function __construct(PermissionGroupServiceInterface $permissionGroupService)
    {
        parent::__construct($permissionGroupService->getQueryDataTable());
    }

    protected function applyGlobalSearch($query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->where('permission_groups.name', 'like', "%{$search}%")
                ->orWhere('permission_group_parent.name', 'like', "%{$search}%");
        });
    }

    protected array $columns = [
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'responsivePriority' => 1],
        ['data' => 'name', 'name' => 'permission_groups.name', 'title' => 'Permission Group','responsivePriority' => 1],
        ['data' => 'parent_name', 'name' => 'permission_group_parent.name', 'title' => 'Permission Group Induk','responsivePriority' => 1],
        ['data' => 'created_at', 'name' => 'permission_groups.created_at', 'title' => 'Tanggal Dibuat','responsivePriority' => 4],
        ['data' => 'updated_at', 'name' => 'permission_groups.updated_at', 'title' => 'Tanggal Dirubah','responsivePriority' => 4],
    ];

    public function getColumns(): array
    {
        $cols = $this->columns;

        if(auth()->user()->canAny('Permission Group Update','Permission Group Delete')){
            $cols[] = ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false,'responsivePriority' => 1];
        }

        return $cols;
    }
}
