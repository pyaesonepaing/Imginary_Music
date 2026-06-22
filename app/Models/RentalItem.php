<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalItem extends Model
{
    protected $fillable = [
    'rental_id',
    'instrument_id',
    'daily_price',
    'days',
    'line_total',
];

protected $casts = [
    'daily_price' => 'decimal:2',
    'line_total' => 'decimal:2',
];

public function rental()
{
    return $this->belongsTo(Rental::class);
}

public function instrument()
{
    return $this->belongsTo(Instrument::class);
}

}
