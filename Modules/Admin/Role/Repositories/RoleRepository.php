<?php

namespace Admin\Role\Repositories;

use Admin\Role\Interfaces\RoleRepositoryInterface;
use App\Core\Repositories\BaseRepository;
use Admin\Role\Entities\Models\Role;
use Illuminate\Support\Facades\DB;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    public function __construct(Role $role){
        parent::__construct($role);
    }

    /**
     * Query untuk DataTable
     */
    public function getQueryDataTable()
    {
        $query = $this->query()
            ->select([
                'roles.uuid',
                'roles.name',
                'roles.created_at',
                'roles.updated_at',
            ]);
        return $query;
    }

    public function permissions($id, array $data)
    {
        $role = $this->find($id);
        return DB::transaction(function () use ($role, $data) {
            return tap($role)->syncPermissions($data);
        });
    }
}
