<?php

namespace Admin\Menu\DataTables;

use App\Core\DataTables\BaseDataTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Admin\Menu\Interfaces\MenuServiceInterface;
use Admin\Menu\Models\Menu;

class MenuDataTable extends BaseDataTable
{
    protected bool $useJoin;

    public function __construct(MenuServiceInterface $MenuService)
    {
        parent::__construct($MenuService->getQueryDataTable());
    }

    protected function applyGlobalSearch($query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->where('menus.nama', 'like', "%{$search}%")
                ->orWhere('permission_groups.name', 'like', "%{$search}%")
                ->orWhere('parent.nama', 'like', "%{$search}%")
                ->orWhere('menu_groups.name', 'like', "%{$search}%");
        });
    }

    protected array $columns = [
        [
            'name'=> 'DT_RowIndex',
            'data' => 'DT_RowIndex',
            'title'=>'#',
            'orderable'=> false,
            'searchable'=> false,
            'responsivePriority' => 1
        ],
        [
            'name'  => 'menus.nama',
            'data'  => 'nama',
            'title' => 'Nama Menu',
            'responsivePriority' => 1
        ],
        [
            'name' => 'permission_groups.name',
            'data'  => 'permission_name',
            'title' => 'Group Hak Akses',
            'responsivePriority' => 2
        ],
        [
            'name'=> 'parent.nama' ,
            'data'=>'nama_induk',
            'title'=>'Menu Induk',
            'responsivePriority' => 2
        ],
        [
            'name'=> 'menu_groups.name' ,
            'data'=>'group_name',
            'title'=>'Menu Group',
            'responsivePriority' => 2
        ],
        [
            'name'=> 'menus.route' ,
            'data'=>'route',
            'title'=>'Menu Route',
            'responsivePriority' => 2
        ],
        [
            'name'=> 'menus.icon' ,
            'data'=>'icon',
            'title'=>'Menu Icon',
            'responsivePriority' => 2
        ],
        [
            'name'=> 'menus.created_at' ,
            'data'=>'created_at',
            'title'=>'Tanggal Dibuat',
            'responsivePriority' => 3
        ],
        [
            'name'=> 'menus.status' ,
            'data'=>'status',
            'title'=>'Active',
            'responsivePriority' => 4
        ],
    ];

    public function getColumns(): array
    {
        $cols = $this->columns;

        if(auth()->user()->canAny('Menu Update','Menu Delete')){
            $cols[] = ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false,'responsivePriority' => 1];
        }

        return $cols;
    }
}
