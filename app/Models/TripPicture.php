<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripPicture extends Model
{
    //
    protected $fillable = ['trip_id','url'];

    public function trip(): BelongsTo{
        return $this->BelongsTo(Trip::class,'trip_id');
    }
}
