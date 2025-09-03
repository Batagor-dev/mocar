<?php

namespace Admin\Permission\Services;

use App\Core\Services\BaseService;
use Admin\Permission\Interfaces\PermissionRepositoryInterface;
use Admin\Permission\Interfaces\PermissionServiceInterface;
use Admin\PermissionGroup\Interfaces\PermissionGroupServiceInterface;

class PermissionService extends BaseService implements PermissionServiceInterface
{
    protected PermissionGroupServiceInterface $permissionGroupService;
    public function __construct(PermissionRepositoryInterface $repository, PermissionGroupServiceInterface $permissionGroupService) {
        parent::__construct($repository);
        $this->permissionGroupService = $permissionGroupService;
    }

    /**
     * Hook sebelum menyimpan user baru
     */
    protected function beforeStore(array $data)
    {
        if (isset($data['permission_group_id']) && $data['permission_group_id']) {
            $data['permission_group_id'] = $this->permissionGroupService->find($data['permission_group_id'])->id;
        }
        return $data;
    }

    /**
     * Hook sebelum update user
     */
    protected function beforeUpdate(array $data, $id)
    {
        if (isset($data['permission_group_id']) && $data['permission_group_id']) {
            $data['permission_group_id'] = $this->permissionGroupService->find($data['permission_group_id'])->id;
        }
        return $data;
    }

    public function getQueryDataTable()
    {
        $query = $this->repository->getQueryDataTable();
        return $query;
    }

    public function getPermissionGroups(array $filters = [])
    {
        return $this->permissionGroupService->searchByName($filters);
    }

    public function findWithParent(string|int $id)
    {
        $permission = $this->find($id);
        if(!is_null($permission->permission_group_id)){
            $permission->setRelation('permission_group',$this->permissionGroupService->find($permission->permission_group_id));
        }else{
            $permission->setRelation('permission_group',null);
        }
        return $permission;
    }

    public function getTreePermission(array $rolePermissions): array
    {
        $permissionGroup = $this->permissionGroupService->all();
        $permissionGroupWithPermission = $permissionGroup->map(function($item) use($rolePermissions){
            $permissions = $this->all([['permission_group_id', '=',  $item->id]]);
            return [
                'text'      => $item->name,
                'id'        => $item->name,
                'children'  => $permissions->map(function($permission) use($rolePermissions){
                    return [
                        'text'  => $permission->name,
                        'id'    => $permission->name,
                        'state' => [
                            'selected' => in_array($permission->name, $rolePermissions)
                        ]
                    ];
                })->toArray(),
            ];
        })->toArray();
        return $permissionGroupWithPermission;
    }
}
