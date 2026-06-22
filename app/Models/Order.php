<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'user_id',
    'coupon_id',
    'status',
    'subtotal',
    'shipping_fee',
    'total',
];

protected $casts = [
    'subtotal' => 'decimal:2',
    'shipping_fee' => 'decimal:2',
    'total' => 'decimal:2',
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function items()
{
    return $this->hasMany(OrderItem::class);
}

public function payment()
{
    return $this->morphOne(Payment::class, 'payable');
}

public function payments()
{
    return $this->morphMany(Payment::class, 'payable');
}
public function coupon()
{
    return $this->belongsTo(Coupon::class);
}

public function refundRequests()
{
    return $this->hasMany(RefundRequest::class);
}

}
