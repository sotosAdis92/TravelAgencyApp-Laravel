<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Itinerary extends Model
{
    //
    protected $fillable = ['trip_id','day_number','location','description','picture'];

    public function trip(): BelongsTo{
        return $this->BelongsTo(Trip::class,'trip_id');
    }
}
