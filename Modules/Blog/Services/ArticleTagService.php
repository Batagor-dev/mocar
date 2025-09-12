<?php

namespace Modules\Blog\Services;

use App\Core\Services\BaseService;
use Modules\Blog\Interfaces\ArticleTagRepositoryInterface;
use Modules\Blog\Interfaces\ArticleTagServiceInterface;

class ArticleTagService extends BaseService implements ArticleTagServiceInterface
{
    public function __construct(
        ArticleTagRepositoryInterface $repository,
    ) {
        parent::__construct($repository);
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
                    $filters = [['title','like',"%{$val}%"]];
                    break;
                default:
                    $filters = [['title','is_null']];
                    break;
            }
        }

        return $this->repository->all($filters)
            ->map(fn($item) => [
                'id'   => $item->uuid,
                'text' => $item->title,
            ]);
    }
}
