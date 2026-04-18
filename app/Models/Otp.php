<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    use HasFactory;

    //kolom yang bisa diisi
    protected $fillable = [
        'phone',
        'code',
        'expires_at',
    ];

    protected $dates = ['expires_at'];
}
