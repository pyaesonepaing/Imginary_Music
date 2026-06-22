<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstrumentImage extends Model
{
    protected $fillable = ['instrument_id', 'path'];

public function instrument()
{
    return $this->belongsTo(Instrument::class);
}

}
