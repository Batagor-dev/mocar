<?php

namespace Admin\Permission\Entities\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission as SpatiePermission;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\HasUuid;
use App\Models\Traits\Blameable;
use App\Models\Traits\FindByKey;

class Permission extends SpatiePermission
{
    use HasFactory, SoftDeletes, HasUuid, Blameable, FindByKey;
}
