<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'package_id',
        'invoice_number',
        'midtrans_order_id',
        'total_amount',
        'payment_method',
        'status',
        'paid_at',
        'expired_at',
        'payment_proof',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function userPackage()
    {
        return $this->hasOne(UserPackage::class);
    }
}
