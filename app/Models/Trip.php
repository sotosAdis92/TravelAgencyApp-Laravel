<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    //
    protected $fillable = [
      'country_id',
      'title',
      'duration',
      'category',
      'nights',
      'physical_condition',
      'cost',
      'description',
      'map_image',
      'picture',
      'capacity',
      'visa_required'
      ];

      public function country(): BelongsTo {
        return $this->belongsTo(Country::class,'country_id');
      }

      public function bookings(): HasMany{
        return $this->hasMany(Booking::class,'trip_id');
      }

      public function tripPicture(): HasMany{
        return $this->hasMany(TripPicture::class,'trip_id');
      }

      public function itinerary(): HasMany{
        return $this->hasMany(Itinerary::class,'trip_id');
      }

      public function departure(): HasMany{
        return $this->hasMany(Departure::class,'trip_id');
      }
}
