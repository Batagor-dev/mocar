<?php

namespace Admin\Permission\Repositories;

use Admin\Permission\Interfaces\PermissionRepositoryInterface;
use App\Core\Repositories\BaseRepository;
use Admin\Permission\Entities\Models\Permission;
use Illuminate\Support\Facades\DB;

class PermissionRepository extends BaseRepository implements PermissionRepositoryInterface
{
    public function __construct(Permission $permission){
        parent::__construct($permission);
    }

    /**
     * Query untuk DataTable
     */
    public function getQueryDataTable()
    {
        $query = $this->query()
            ->leftJoin('permission_groups','permission_groups.id','=','permissions.permission_group_id')
            ->select([
                'permissions.uuid',
                'permissions.name',
                'permission_groups.name as group_name',
                'permissions.created_at',
                'permissions.updated_at',
            ]);
        return $query;
    }
}
