<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\TransactionEnum;
class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'premium_package_id',
        'reference',
        'merchant_ref',
        'payment_selection_type',
        'payment_method',
        'payment_name',
        'customer_name',
        'customer_email',
        'customer_phone',
        'callback_url',
        'return_url',
        'amount',
        'fee_merchant',
        'fee_customer',
        'total_fee',
        'amount_received',
        'pay_code',
        'pay_url',
        'checkout_url',
        'status',
        'expired_time',
        'order_items',
        'instructions',
        'qr_string',
        'qr_url',
    ];

    protected $casts = [
        'order_items'   => 'array',
        'instructions'  => 'array',
        'expired_time'  => 'datetime',
        'amount'        => 'float',
        'total_fee'     => 'float',
        'amount_received' => 'float',
        'status' => transactionEnum::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function premiumPackage(): BelongsTo
    {
        return $this->belongsTo(PremiumPackage::class);
    }
}
