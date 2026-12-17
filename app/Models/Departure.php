<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Departure extends Model
{
    //
    protected $fillable = ['trip_id','date','airport','time','room_type'];

    public function trip(): BelongsTo{
        return $this->belongsTo(Trip::class,'trip_id');
    }
}
