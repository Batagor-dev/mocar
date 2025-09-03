<?php
namespace App\Core\Contracts;

interface BaseRepositoryInterface {
    public function all(array $filters = [], array $columns = ['*'], array $with = []);
    public function find(int|string $id, array $columns = ['*']);
    public function create(array $data);
    public function update(int|string $id, array $data);
    public function delete(int|string $id);
    public function query();
}
