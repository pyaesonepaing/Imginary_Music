<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyTransaction extends Model
{
    protected $fillable = [
    'user_id',
    'type',
    'source_type',
    'source_id',
    'points',
    'note',
];

protected $casts = [
    'points' => 'decimal:2',
];

public function user()
{
    return $this->belongsTo(User::class);
}
public function account()
{
    return $this->belongsTo(LoyaltyAccount::class, 'loyalty_account_id');
}
}
