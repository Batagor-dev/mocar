<?php

namespace Admin\Role\Services;

use App\Core\Services\BaseService;
use Admin\Role\Interfaces\RoleRepositoryInterface;
use Admin\Role\Interfaces\RoleServiceInterface;

use Admin\Permission\Interfaces\PermissionServiceInterface;

class RoleService extends BaseService implements RoleServiceInterface
{
    protected PermissionServiceInterface $permissionService;
    public function __construct(RoleRepositoryInterface $repository, PermissionServiceInterface $permissionService) {
        parent::__construct($repository);
        $this->permissionService = $permissionService;
    }

    /**
     * Hook sebelum menyimpan user baru
     */
    protected function beforeStore(array $data)
    {
        return $data;
    }

    /**
     * Hook sebelum update user
     */
    protected function beforeUpdate(array $data, $id)
    {
        return $data;
    }

    public function getQueryDataTable()
    {
        $query = $this->repository->getQueryDataTable();
        return $query;
    }

    public function getTreePermission(array $roles = [])
    {
        return $this->permissionService->getTreePermission($roles);
    }

    public function permissions($id, array $data)
    {
        $permissions = explode(',', $data['permissions']);
        return $this->repository->permissions($id, $permissions);
    }

    public function searchRoleByName(array $filters = [])
    {
        foreach($filters as $key => $val){
            if (is_null($val) || $val === '') {
                continue; // skip kalau null/empty
            }
            switch($key){
                case'ids':
                    $filters = [['uuid', 'in', $filters[$key]]];
                    break;
                case'search':
                    $filters = [['name','like',"%{$val}%"]];
                    break;
                default:
                    $filters = [['name','is_null']];
                    break;
            }
        }
        return $this->repository->all($filters)
            ->map(fn($item) => [
                'id'   => $item->uuid,
                'text' => $item->name,
            ]);
    }
}
