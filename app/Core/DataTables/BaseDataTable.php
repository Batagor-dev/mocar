<?php
namespace App\Core\DataTables;

use Yajra\DataTables\DataTables;
use Illuminate\Database\Eloquent\Builder;

abstract class BaseDataTable
{
    protected Builder $query;
    protected array $addColumns = [];
    protected array $editColumns = [];
    protected array $filterColumns = [];
    protected array $orderColumns = [];

    public function __construct(Builder $query) {
        $this->query = $query;
    }

    public function addColumn(string $name, callable $callback) {
        $this->addColumns[$name] = $callback;
        return $this;
    }

    public function editColumn(string $name, callable $callback) {
        $this->editColumns[$name] = $callback;
        return $this;
    }

    public function filterColumn(string $name, callable $callback) {
        $this->filterColumns[$name] = $callback;
        return $this;
    }

    public function orderColumn(string $name, callable $callback) {
        $this->orderColumns[$name] = $callback;
        return $this;
    }

    public function make() {
        $dt = DataTables::of($this->query)->addIndexColumn();

        foreach ($this->addColumns as $name => $callback) {
            $dt->addColumn($name, $callback);
        }

        foreach ($this->editColumns as $name => $callback) {
            $dt->editColumn($name, $callback);
        }

        foreach ($this->filterColumns as $name => $callback) {
            $dt->filterColumn($name, $callback);
        }

        foreach ($this->orderColumns as $name => $callback) {
            $dt->orderColumn($name, $callback);
        }

        // Search global
        $dt->filter(function ($query) {
            if (request()->has('search') && $search = request('search')['value']) {
                $this->applyGlobalSearch($query, $search);
            }
        }, true);

        return $dt->with([
                'columns' => $this->getColumns() // tambahin di JSON response
            ])->make(true);
    }

    abstract protected function applyGlobalSearch($query, string $search): void;
}
