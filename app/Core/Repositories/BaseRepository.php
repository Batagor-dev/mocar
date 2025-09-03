<?php
namespace App\Core\Repositories;

use App\Core\Contracts\BaseRepositoryInterface;
use App\Core\Models\BaseModel;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;

    public function __construct(Model $model) {
        $this->model = $model;
    }

    public function all(array $filters = [], array $columns = ['*'], array $with = [])
    {
        $query = $this->model->query();
        $this->applyFilters($query, $filters);
        return $query->with($with)->get($columns);
    }

    protected function applyFilters($query, array $filters)
    {
        foreach ($filters as $key => $value) {
            // Case 1: associative array -> ['status' => 'active']
            if (is_string($key)) {
                if (is_null($value)) {
                    $query->whereNull($key);
                } else {
                    $query->where($key, $value);
                }
                continue;
            }

            // Case 2: array with operator -> ['field', 'operator', value]
            if (is_array($value) && count($value) >= 2) {
                $column   = $value[0];
                $operator = strtolower($value[1]); // biar konsisten lowercase
                $val      = $value[2] ?? null;

                switch ($operator) {
                    case 'is_null':
                        $query->whereNull($column);
                        break;

                    case 'is_not_null':
                        $query->whereNotNull($column);
                        break;

                    case 'date': // ['created_at', 'date', '2025-01-01']
                        $query->whereDate($column, $val);
                        break;

                    case 'between': // ['created_at', 'between', ['2025-01-01', '2025-01-31']]
                        if (is_array($val) && count($val) === 2) {
                            $query->whereBetween($column, $val);
                        }
                        break;

                    case 'not_between': // ['age', 'not_between', [18, 30]]
                        if (is_array($val) && count($val) === 2) {
                            $query->whereNotBetween($column, $val);
                        }
                        break;

                    case 'in': // ['id', 'in', [1,2,3]]
                        if (is_array($val)) {
                            $query->whereIn($column, $val);
                        }
                        break;

                    case 'not_in': // ['status', 'not_in', ['draft','deleted']]
                        if (is_array($val)) {
                            $query->whereNotIn($column, $val);
                        }
                        break;
                    case 'order':
                        $query->orderBy($column, $val);
                        break;

                    default:
                        // fallback ke where biasa: ['age', '>', 18] atau ['name', 'like', '%per%']
                        $query->where($column, $value[1], $val);
                }
            }
        }

        return $query;
    }


    public function find(int|string $key, array $columns = ['*']) {
        // Kalau model punya method findByKey → pakai
        if (method_exists($this->model, 'findByKey')) {
            $record = $this->model::findByKey($key);
            if (!$record) {
                abort(404, class_basename($this->model) . " tidak ditemukan");
            }
            return $record;
        }

        // Default Eloquent biasa
        return $this->model->findOrFail($key, $columns);
    }

    public function create(array $data) {
        return $this->model->create($data);
    }

    public function update(int|string $key, array $data) {
        $record = $this->find($key);
        $record->update($data);
        return $record;
    }

    public function delete(int|string $key) {
        return $this->find($key)->delete();
    }

    public function query() {
        return $this->model->newQuery();
    }
}
