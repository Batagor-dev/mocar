<?php

namespace Admin\Menu\Repositories;

use Admin\Menu\Interfaces\MenuRepositoryInterface;
use App\Core\Repositories\BaseRepository;
use Admin\Menu\Entities\Models\Menu;
use Illuminate\Support\Facades\DB;

class MenuRepository extends BaseRepository implements MenuRepositoryInterface
{
    public function __construct(Menu $menu){
        parent::__construct($menu);
    }

    /**
     * Query untuk DataTable
     */
    public function getQueryDataTable()
    {
        $query = $this->query()
            ->select('menus.*','permission_groups.name as permission_name','menu_groups.name as group_name','parent.nama as nama_induk')
            ->leftJoin('menu_groups','menu_groups.id','=','menus.menu_group_id')
            ->leftJoin('menus as parent','parent.id','=','menus.menu_id')
            ->leftJoin('permission_groups','permission_groups.id','=','menus.permission_group_id');
        return $query;
    }
}
