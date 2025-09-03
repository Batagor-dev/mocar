<?php

namespace Admin\PermissionGroup\Entities\Models;

use App\Core\Models\BaseModel;

class PermissionGroup extends BaseModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'permission_group_id',
    ];
}
