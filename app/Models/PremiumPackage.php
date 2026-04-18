<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PremiumPackage extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'premium_packages';

    protected $fillable = [
        'name',
        'price',
        'duration_value',
        'package_type',
        'description',
        'benefits',
    ];

    protected $casts = [
        'price'       => 'decimal:2',
        'duration_value' => 'integer',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];
}
