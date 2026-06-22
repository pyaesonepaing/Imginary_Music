<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRecord extends Model
{
    protected $fillable = [
        'instrument_id',
        'note',
        'status', // open | done
    ];

    public function instrument()
    {
        return $this->belongsTo(Instrument::class);
    }
}
