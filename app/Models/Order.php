<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'game',
        'package',
        'player_id',
        'server',
        'email',
        'original_amount',
        'discount_amount',
        'tax_amount',
        'amount',
        'transaction_id',
        'payment_method',
        'status',
        'stock_reserved',
    ];

    protected $casts = [
        'stock_reserved' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
