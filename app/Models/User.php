<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasUuids, HasRoles, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $primaryKey = 'id';

    protected $fillable = [
        'email',
        'phone_number',
        'password',
        'fcm_token',
        'is_phone_verified' => 'boolean',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'id' => 'string', // FIX UTAMA
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_phone_verified' => 'boolean',
    ];

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function isPremium(): bool
    {
        return $this->profile?->is_premium == 1
            && $this->profile?->premium_expired_at > now();
    }

    public static function findForLogin(string $login): ?self
    {
        return static::where('email', $login)
            ->orWhere('phone_number', $login)
            ->first();
    }
}
