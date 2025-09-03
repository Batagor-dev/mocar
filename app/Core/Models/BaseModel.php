<?php

namespace App\Core\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\HasUuid;
use App\Models\Traits\Blameable;
use App\Models\Traits\FindByKey;

class BaseModel extends Model
{
    use HasFactory, SoftDeletes, HasUuid, Blameable, FindByKey;

    /**
     * Default guarded
     */
    protected $guarded = ['id', 'uuid'];

    /**
     * Casting default
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // /**
    //  * Cari ID record dari slug/uuid/id
    //  */
    // public static function findByKey($value, $field = null)
    // {
    //     $instance = new static;
    //     $query = $instance->newQuery();

    //     // Kalau slug valid
    //     if ($instance->hasColumn('slug') && $instance->isValidSlug($value)) {
    //         return $query->where('slug', $value)->first();
    //     }

    //     // Kalau UUID valid
    //     if ($instance->isValidUuid($value)) {
    //         return $query->where('uuid', $value)->first();
    //     }

    //     // Default: ID
    //     return $query->where('id', $value)->first();
    // }

    // /**
    //  * Cek apakah tabel punya kolom
    //  */
    // public function hasColumn($column)
    // {
    //     return \Schema::hasColumn($this->getTable(), $column);
    // }

    // protected function isValidSlug($value)
    // {
    //     // slug dianggap bukan UUID (contoh: "user-admin")
    //     return !preg_match('/^[0-9a-fA-F\-]{36}$/', $value);
    // }

    // protected function isValidUuid($value)
    // {
    //     return preg_match('/^[0-9a-fA-F\-]{36}$/', $value);
    // }
}
