<?php

namespace Admin\User\Entities\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\HasUuid;
use App\Models\Traits\Blameable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Hash;
use App\Models\Traits\FindByKey;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasUuid, Blameable, HasRoles, Notifiable, FindByKey;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'status',
        'email_verified_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getFullnameAttribute(): string
    {
        return $this->profile
            ? trim($this->profile->first_name . ' ' . $this->profile->last_name)
            : '';
    }

    /**
     * Set password only if not already hashed.
     * This allows flexibility for import or pre-hashed passwords.
     */
    public function setPasswordAttribute($value)
    {
        if ($value === null) {
            return;
        }

        // Cek apakah value sudah hash (bcrypt / argon)
        if (preg_match('/^\$2y\$/', $value) || preg_match('/^\$argon2(id|i)?\$/', $value)) {
            // Sudah hash → langsung simpan
            $this->attributes['password'] = $value;
        } else {
            // Belum hash → hash dulu
            $this->attributes['password'] = Hash::make($value);
        }
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
