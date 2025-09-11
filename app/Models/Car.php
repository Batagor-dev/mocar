<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;
use App\Models\Traits\HasSlug;
use Admin\User\Entities\Models\User;
use App\Models\Merek;
use App\Models\Type;

class Car extends Model
{
    use HasFactory,HasUuid,HasSlug;
    
    protected $fillable = [
        'slug',
        'name',
        'merek_id',
        'type_id',
        'phone',
        'tahun',
        'price',
        'description',
        'images',
        'keywords',
        'excerpt',
        'user_id',
    ];

    protected $casts = [
        'images' => 'array', // otomatis cast JSON ke array
        'keywords' => 'array',
        'tahun' => 'integer',
    ];
    
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    protected $slugFrom = "name";

    public function Merek()
    {
        return $this->belongsTo(Merek::class);
    }

    public function Type()
    {
        return $this->belongsTo(Type::class);
    }

    public function author(){
        return $this->belongsTo(user::class, 'user_id');
    }
}
