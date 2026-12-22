<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'ref_number',
        'customer_name',
        'customer_phone',
        'customer_email',
        'city',
        'address',
        'delivery_method',
        'payment_method',
        'notes',
        'subtotal',
        'shipping',
        'total',
        'status',
    ];

    public function getRouteKeyName(): string
    {
        return 'ref_number';
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
