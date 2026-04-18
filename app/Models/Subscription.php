<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Subscription extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $keyType = 'char';
    public $incrementing = false;
    protected $fillable = [
        'profile_id',
        'type',
        'premium_package_id',
        'start_date',
        'expired_date',
        'merchant_ref',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'expired_date' => 'datetime',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function premiumPackage()
    {
        return $this->belongsTo(PremiumPackage::class);
    }
}
