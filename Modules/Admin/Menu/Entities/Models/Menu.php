<?php

namespace Admin\Menu\Entities\Models;

use App\Core\Models\BaseModel;

class Menu extends BaseModel
{
    public function parent()
    {
        return $this->belongsTo(self::class, 'menu_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'menu_id')->orderBy('sort', 'asc')->with('children');
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
