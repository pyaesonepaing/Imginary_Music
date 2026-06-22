<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyPointRange extends Model
{
    protected $fillable = [
    'action_type',
    'min_amount',
    'max_amount',
    'points_awarded',
    'is_active',
];

protected $casts = [
    'min_amount' => 'decimal:2',
    'max_amount' => 'decimal:2',
    'points_awarded' => 'decimal:2',
    'is_active' => 'boolean',
];

}
