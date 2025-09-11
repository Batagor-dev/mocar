<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;

class Banner extends Model
{
    use HasFactory,HasUuid;
    
    protected $fillable = [
        'name',
        'phone',
        'link',
        'photo',
    ];
    
    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
