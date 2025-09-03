<?php

namespace Admin\Role\DataTables;

use App\Core\DataTables\BaseDataTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Admin\Role\Interfaces\RoleServiceInterface;
use Admin\Role\Entities\Models\Role;

class RoleDataTable extends BaseDataTable
{
    protected bool $useJoin;

    public function __construct(RoleServiceInterface $roleService)
    {
        parent::__construct($roleService->getQueryDataTable());
    }

    protected function applyGlobalSearch($query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->where('roles.name', 'like', "%{$search}%");
        });
    }

    protected array $columns = [
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'responsivePriority' => 1],
        ['data' => 'name', 'name' => 'roles.name', 'title' => 'Role','responsivePriority' => 1],
        ['data' => 'created_at', 'name' => 'roles.created_at', 'title' => 'Tanggal Dibuat','responsivePriority' => 4],
        ['data' => 'updated_at', 'name' => 'roles.updated_at', 'title' => 'Tanggal Dirubah','responsivePriority' => 4],
    ];

    public function getColumns(): array
    {
        $cols = $this->columns;

        if(auth()->user()->canAny('Role Update','Role Delete')){
            $cols[] = ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false,'responsivePriority' => 1];
        }

        return $cols;
    }
}
