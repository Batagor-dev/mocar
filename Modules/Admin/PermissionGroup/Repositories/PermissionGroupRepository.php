<?php

namespace Admin\PermissionGroup\Repositories;

use Admin\PermissionGroup\Interfaces\PermissionGroupRepositoryInterface;
use App\Core\Repositories\BaseRepository;
use Admin\PermissionGroup\Entities\Models\PermissionGroup;
use Illuminate\Support\Facades\DB;

class PermissionGroupRepository extends BaseRepository implements PermissionGroupRepositoryInterface
{
    public function __construct(PermissionGroup $permissionGroup){
        parent::__construct($permissionGroup);
    }

    /**
     * Query untuk DataTable
     */
    public function getQueryDataTable()
    {
        $query = $this->query()
            ->leftJoin('permission_groups as permission_group_parent','permission_group_parent.id','=','permission_groups.permission_group_id')
            ->select([
                'permission_groups.uuid',
                'permission_groups.name',
                'permission_group_parent.name as parent_name',
                'permission_groups.created_at',
                'permission_groups.updated_at',
            ]);
        return $query;
    }
}
