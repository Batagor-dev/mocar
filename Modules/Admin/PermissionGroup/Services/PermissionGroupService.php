<?php

namespace Admin\PermissionGroup\Services;

use App\Core\Services\BaseService;
use Admin\PermissionGroup\Interfaces\PermissionGroupRepositoryInterface;
use Admin\PermissionGroup\Interfaces\PermissionGroupServiceInterface;

class PermissionGroupService extends BaseService implements PermissionGroupServiceInterface
{
    public function __construct(PermissionGroupRepositoryInterface $repository) {
        parent::__construct($repository);
    }

    /**
     * Hook sebelum menyimpan user baru
     */
    protected function beforeStore(array $data)
    {
        // Hash password jika ada
        return $data;
    }

    /**
     * Hook sebelum update user
     */
    protected function beforeUpdate(array $data, $id)
    {
        if (isset($data['permission_group_id']) && $data['permission_group_id']) {
            $data['permission_group_id'] = $this->find($data['permission_group_id'])->id;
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

    public function findWithParent(string|int $id)
    {
        $permission_group = $this->find($id);
        if(!is_null($permission_group->permission_group_id)){
            $permission_group->setRelation('parent',$this->find($permission_group->permission_group_id));
        }else{
            $permission_group->setRelation('parent',null);
        }
        return $permission_group;
    }
}
