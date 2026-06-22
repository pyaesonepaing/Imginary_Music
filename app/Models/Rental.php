<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
    'user_id',
    'start_date',
    'end_date',
    'status',
    'subtotal',
    'deposit',
    'total',
];

protected $casts = [
    'start_date' => 'date',
    'end_date' => 'date',
    'subtotal' => 'decimal:2',
    'deposit' => 'decimal:2',
    'total' => 'decimal:2',
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function items()
{
    return $this->hasMany(RentalItem::class);
}

public function payment()
{
    return $this->morphOne(Payment::class, 'payable');
}

public function payments()
{
    return $this->morphMany(Payment::class, 'payable');
}

public function refundRequests()
{
    return $this->hasMany(RefundRequest::class);
}
public function returns()
{
    return $this->morphMany(ReturnRecord::class, 'returnable');
}
}
