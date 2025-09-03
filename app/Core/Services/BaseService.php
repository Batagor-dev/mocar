<?php
namespace App\Core\Services;

use App\Core\Contracts\BaseRepositoryInterface;
use App\Core\Contracts\BaseServiceInterface;

abstract class BaseService implements BaseServiceInterface
{
    protected BaseRepositoryInterface $repository;

    public function __construct(BaseRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function all(array $filters = [], array $columns = ['*'], array $with = []) {
        return $this->repository->all($filters, $columns, $with);
    }

    public function find(int|string $id, array $columns = ['*']) {
        return $this->repository->find($id);
    }

    public function create(array $data) {
        // Hook sebelum data disimpan
        if (method_exists($this, 'beforeStore')) {
            $data = $this->beforeStore($data);
        }
        $model = $this->repository->create($data);

        if(method_exists($this, 'afterStore')){
            $this->afterStore($model, $data);
        }

        return $model;
    }

    public function update(int|string $id, array $data) {
        // Hook sebelum update
        if (method_exists($this, 'beforeUpdate')) {
            $data = $this->beforeUpdate($data, $id);
        }

        $model =  $this->repository->update($id, $data);

        if(method_exists($this, 'afterUpdate')){
            $this->afterUpdate($model, $data);
        }

        return $model;
    }

    public function delete(int|string $id) {
        return $this->repository->delete($id);
    }

    public function query() {
        return $this->repository->query();
    }
}
