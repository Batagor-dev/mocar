<?php

namespace Admin\MenuGroup\Entities\Models;

use App\Core\Models\BaseModel;

class MenuGroup extends BaseModel
{
     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name'
    ];
}
