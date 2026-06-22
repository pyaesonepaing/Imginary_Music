<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyAccount extends Model
{
    protected $fillable = ['user_id', 'balance_points'];

protected $casts = [
    'balance_points' => 'decimal:2',
];

public function user()
{
    return $this->belongsTo(User::class);
}
public function transactions()
{
    return $this->hasMany(LoyaltyTransaction::class, 'user_id', 'user_id');
}
}
