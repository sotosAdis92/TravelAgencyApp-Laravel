<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('Bookings')]
class Booking extends Model
{
    //
    protected $fillable = ['trip_id','user_id','booked_at'];
    
    public function user(): BelongsTo{
      return $this->belongsTo(User::class);
    }

    public function trip(): BelongsTo{
      return $this->belongsTo(Trip::class);
    }
}
