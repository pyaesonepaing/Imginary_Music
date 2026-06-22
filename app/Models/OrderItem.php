<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
    'order_id',
    'instrument_id',
    'vendor_id',
    'unit_price',
    'qty',
    'line_total',
];

protected $casts = [
    'unit_price' => 'decimal:2',
    'line_total' => 'decimal:2',
];

public function order()
{
    return $this->belongsTo(Order::class);
}

public function instrument()
{
    return $this->belongsTo(Instrument::class);
}

public function vendorProfile()
{
    return $this->belongsTo(VendorProfile::class, 'vendor_id');
}

}
