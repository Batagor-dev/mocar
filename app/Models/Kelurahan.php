<?php

namespace App\Models;

use App\Core\Models\BaseModel;

class Kelurahan extends BaseModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'kecamatan_id',
    ];
}
