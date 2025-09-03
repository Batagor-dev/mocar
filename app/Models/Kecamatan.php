<?php

namespace App\Models;

use App\Core\Models\BaseModel;

class Kecamatan extends BaseModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'kota_id'
    ];
}
