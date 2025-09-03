<?php

namespace Admin\Profile\Entities\Models;

use App\Core\Models\BaseModel;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Profile extends BaseModel implements HasMedia
{
    use InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'gender',
        'pob',
        'dob',
        'provinsi_id',
        'kecamatan_id',
        'kota_id',
        'kelurahan_id',
        'alamat',
        'kodepos',
        'phone',
        'bio',
        'social_media'
    ];

    protected $casts = [
        'social_media' => 'array'
    ];

    // Optional: register collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('profiles-photo')
            ->singleFile(); // kalau hanya 1 gambar
    }
}
