<?php

namespace App\Models;

use App\Core\Models\BaseModel;

class Kota extends BaseModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'provinsi_id',
    ];
}
