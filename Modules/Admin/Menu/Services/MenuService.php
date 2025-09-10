<?php

namespace Admin\Menu\Services;

use App\Core\Services\BaseService;
use Admin\Menu\Interfaces\MenuRepositoryInterface;
use Admin\Menu\Interfaces\MenuServiceInterface;

use Admin\PermissionGroup\Interfaces\PermissionGroupServiceInterface;
use Admin\Permission\Interfaces\PermissionServiceInterface;
use Admin\MenuGroup\Interfaces\MenuGroupServiceInterface;

class MenuService extends BaseService implements MenuServiceInterface
{
    protected PermissionGroupServiceInterface $permissionGroupService;
    protected MenuGroupServiceInterface $menuGroupService;
    protected PermissionServiceInterface $permissionService;
    public function __construct(MenuRepositoryInterface $repository, PermissionGroupServiceInterface $permissionGroupService, MenuGroupServiceInterface $menuGroupService, PermissionServiceInterface $permissionService) {
        parent::__construct($repository);
        $this->permissionGroupService = $permissionGroupService;
        $this->menuGroupService = $menuGroupService;
        $this->permissionService = $permissionService;
    }

    /**
     * Hook sebelum menyimpan user baru
     */
    protected function beforeStore(array $data)
    {
        if(isset($data['permission_group_id']) && $data['permission_group_id']){
            $data['permission_group_id'] = $this->permissionGroupService->find($data['permission_group_id'])->id;
        }
        if(isset($data['menu_group_id']) && $data['menu_group_id']){
            $data['menu_group_id'] = $this->menuGroupService->find($data['menu_group_id'])->id;
        }
        if(isset($data['menu_id']) && $data['menu_id']){
            $data['menu_id'] = $this->find($data['menu_id'])->id;
        }
        return $data;
    }

    /**
     * Hook sebelum update user
     */
    protected function beforeUpdate(array $data, $id)
    {
        if(isset($data['permission_group_id']) && $data['permission_group_id']){
            $data['permission_group_id'] = $this->permissionGroupService->find($data['permission_group_id'])->id;
        }
        if(isset($data['menu_group_id']) && $data['menu_group_id']){
            $data['menu_group_id'] = $this->menuGroupService->find($data['menu_group_id'])->id;
        }
        if(isset($data['menu_id']) && $data['menu_id']){
            $data['menu_id'] = $this->find($data['menu_id'])->id;
        }
        return $data;
    }

    public function getQueryDataTable()
    {
        $query = $this->repository->getQueryDataTable();
        return $query;
    }

    public function searchByName(array $filters = [])
    {
        $data = [];
        foreach($filters as $key => $val){
            if (is_null($val) || $val === '') {
                continue; // skip kalau null/empty
            }
            switch($key){
                case'ids':
                    $data[] = ['uuid', 'in', $filters[$key]];
                    break;
                case'search':
                    $data[] = ['nama','like',"%{$val}%"];
                    break;
                case'group' :
                    $menu_group_id = $this->menuGroupService->find($val)->id;
                    $data[] = ['menu_group_id','=',$menu_group_id];
                    break;
                case'parent' :
                    if($filters[$key] == true){
                        $data[] = ['route','is_null'];
                    }else{
                        $data[] = ['route','is_not_null'];
                    }
                    break;
                default:
                    $data[] = ['nama','is_null'];
                    break;
            }
        }

        return $this->repository->all($data)
            ->map(fn($item) => [
                'id'   => $item->uuid,
                'text' => $item->nama,
            ]);
    }

    public function findMenuWithPermissionGroupMenuGroupMenuParent(string|int $id)
    {
        $menu = $this->find($id);
        $menu->setRelation('permission_group',null);
        if(!is_null($menu->permission_group_id)){
            $menu->setRelation('permission_group',$this->permissionGroupService->find($menu->permission_group_id));
        }
        $menu->setRelation('menu_group',null);
        if(!is_null($menu->menu_group_id)){
            $menu->setRelation('menu_group',$this->menuGroupService->find($menu->menu_group_id));
        }
        $menu->setRelation('parent',null);
        if(!is_null($menu->menu_id)){
            $menu->setRelation('parent',$this->find($menu->menu_id));
        }
        return $menu;
    }

    public function searchPermissionGroupByName(array $filters = [])
    {
        return $this->permissionGroupService->searchByName($filters);
    }
    public function searchMenuGroupByName(array $filters = [])
    {
        return $this->menuGroupService->searchByName($filters);
    }

    public function getSidebarMenusUser($user): Array
    {
        $menuGroups = $this->menuGroupService->all();
        $menu = $menuGroups->map(function ($group) use ($user) {
            $tree = $this->getListMenu($user, $group->id);
            return [
                'group'   => $group->name,
                'details' => $tree,
            ];
        })
        ->toArray();
        return $menu;
    }

    private function getListMenu($user, $menu_group_id = null, $menu_id = null)
    {
        $menu_array = array();

        if(!is_null($menu_id)){
            $menus = $this->all([
                ['menu_id','=',$menu_id],
                ['menu_group_id','=',$menu_group_id],
                ['sort','order','ASC'],
                ['status','=','Active'],
            ]);
        }else{
            $menus = $this->all([
                ['menu_id','is_null'],
                ['menu_group_id','=',$menu_group_id],
                ['sort','order','ASC'],
                ['status','=','Active'],
            ]);
        }
        foreach($menus as $menu){

            $data = array();

            if(!is_null($menu->permission_group_id)){

                $permissions = $this->permissionService->all([
                    ['permission_group_id','=',$menu->permission_group_id]
                ])->pluck('name')->toArray();
                if($user->canAny($permissions)){
                    \Log::info('Masuk');
                    $data['id']     = $menu->uuid;
                    $data['label']  = $menu->nama;
                    $data['icon']   = $menu->icon;
                    $data['route']  = $menu->route;
                    $data['child']  = null;

                }
                \Log::info('Tidak');
            } else {

                $data_child = array();
                if (isset($menu->children)) {

                    $data_array = $this->getListMenu($user, $menu->menu_group_id, $menu->id);
                    if (!is_null($data_array)) {

                        $data_child = $this->getListMenu($user, $menu->menu_group_id, $menu->id);

                    }

                }
                if (!empty($data_child)) {

                    $data['id']     = $menu->uuid;
                    $data['label']  = $menu->nama;
                    $data['icon']   = $menu->icon;
                    $data['route']  = $menu->route;
                    $data['child']  = $data_child;

                }

            }
            if (!empty($data)) {

                $menu_array[] = $data;
                $data = array();

            }
        }

        if (!empty($menu_array)) {

            return $menu_array;

        } else {

            return [];

        }
    }
}
