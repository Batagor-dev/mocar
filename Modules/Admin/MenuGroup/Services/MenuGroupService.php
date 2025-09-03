<?php

namespace Admin\MenuGroup\Services;

use App\Core\Services\BaseService;
use Admin\MenuGroup\Interfaces\MenuGroupRepositoryInterface;
use Admin\MenuGroup\Interfaces\MenuGroupServiceInterface;

class MenuGroupService extends BaseService implements MenuGroupServiceInterface
{
    public function __construct(MenuGroupRepositoryInterface $repository) {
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
}
