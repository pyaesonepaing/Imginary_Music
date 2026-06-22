<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnRecord extends Model
{
    protected $table = 'returns';

    protected $fillable = [
        'user_id',
        'returnable_type',
        'returnable_id',
        'requested_at',
        'received_at',
        'inspected_at',
        'condition',
        'status',
        'notes',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'received_at'  => 'datetime',
        'inspected_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // User who requested return
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Polymorphic: Order or Rental
    public function returnable()
    {
        return $this->morphTo();
    }
    
}