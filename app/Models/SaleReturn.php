<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SaleReturn extends Model
{
    protected $fillable = [
        'return_no',
        'sale_id',
        'customer_id',
        'user_id',
        'return_date',
        'subtotal',
        'refund_amount',
        'refund_method',
        'reason',
        'restock_items',
        'notes',
    ];

    protected $casts = [
        'return_date' => 'datetime',
        'subtotal' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'restock_items' => 'boolean',
    ];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleReturnItem::class);
    }
}
