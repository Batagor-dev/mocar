<?php

namespace Admin\Permission\DataTables;

use App\Core\DataTables\BaseDataTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Admin\Permission\Interfaces\PermissionServiceInterface;
use Admin\Permission\Models\Permission;

class PermissionDataTable extends BaseDataTable
{
    protected bool $useJoin;

    public function __construct(PermissionServiceInterface $permissionService)
    {
        parent::__construct($permissionService->getQueryDataTable());
    }

    protected function applyGlobalSearch($query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->where('permissions.name', 'like', "%{$search}%")
                ->orWhere('permission_groups.name', 'like', "%{$search}%");
        });
    }

    protected array $columns = [
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'responsivePriority' => 1],
        ['data' => 'name', 'name' => 'permissions.name', 'title' => 'Permission','responsivePriority' => 1],
        ['data' => 'group_name', 'name' => 'permission_groups.name', 'title' => 'Permission Group Induk','responsivePriority' => 1],
        ['data' => 'created_at', 'name' => 'permissions.created_at', 'title' => 'Tanggal Dibuat','responsivePriority' => 4],
        ['data' => 'updated_at', 'name' => 'permissions.updated_at', 'title' => 'Tanggal Dirubah','responsivePriority' => 4],
    ];

    public function getColumns(): array
    {
        $cols = $this->columns;

        if(auth()->user()->canAny('Permission Update','Permission Delete')){
            $cols[] = ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false,'responsivePriority' => 1];
        }

        return $cols;
    }
}
