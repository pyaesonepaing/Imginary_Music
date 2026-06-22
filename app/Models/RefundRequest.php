<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefundRequest extends Model
{
    protected $fillable = [
    'user_id',
    'order_id',
    'rental_id',
    'reason',
    'status',
    'amount',
];

protected $casts = [
    'amount' => 'decimal:2',
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function order()
{
    return $this->belongsTo(Order::class);
}

public function rental()
{
    return $this->belongsTo(Rental::class);
}

}
