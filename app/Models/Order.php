<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'address',
        'kecamatan',
        'city',
        'province',
        'country',
        'postal_code',
        'order_number',
        'status',
        'total_amount',
        'oms_reference',
        'oms_status',
        'payment_method',
        'payment_status',
        'midtrans_transaction_id',
        'midtrans_transaction_status',
        'midtrans_order_id',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Scope a query to orders with paid status.
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }
}
