<?php

namespace Admin\MenuGroup\Repositories;

use Admin\MenuGroup\Interfaces\MenuGroupRepositoryInterface;
use App\Core\Repositories\BaseRepository;
use Admin\MenuGroup\Entities\Models\MenuGroup;
use Illuminate\Support\Facades\DB;

class MenuGroupRepository extends BaseRepository implements MenuGroupRepositoryInterface
{
    public function __construct(MenuGroup $menuGroup){
        parent::__construct($menuGroup);
    }

    /**
     * Query untuk DataTable
     */
    public function getQueryDataTable()
    {
        $query = $this->query()
            ->select([
                'menu_groups.uuid',
                'menu_groups.name',
                'menu_groups.created_at',
                'menu_groups.updated_at',
            ]);
        return $query;
    }
}
