<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
    'payable_type',
    'payable_id',
    'method',
    'status',
    'amount',
    'reference',
];

protected $casts = [
    'amount' => 'decimal:2',
];

public function payable()
{
    return $this->morphTo();
}

}
