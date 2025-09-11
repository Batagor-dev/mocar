<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;
use App\Models\Traits\HasSlug;
use App\Models\Car;

class Type extends Model
{
    use HasFactory,HasUuid,HasSlug;
    
    protected $fillable = [
        'slug',
        'name',
    ];

    protected $slugFrom = "name";
    
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function Car()
    {
        return $this->hasMany(Car::class);
    }
}
