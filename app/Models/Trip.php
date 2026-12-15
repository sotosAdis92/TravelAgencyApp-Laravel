<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

      public function Country(): BelongsTo {
        return $this->belongsTo(Country::class);
      }
}
