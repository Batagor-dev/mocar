<?php

namespace Admin\Role\Entities\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\HasUuid;
use App\Models\Traits\Blameable;
use App\Models\Traits\FindByKey;

class Role extends SpatieRole
{
    use HasFactory, SoftDeletes, HasUuid, Blameable, FindByKey;
}
