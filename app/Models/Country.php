<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Country extends Model
{
    //
    protected $fillable = ['name','population','image_url','map_url'];

    public function continent(): BelongsTo {
      return $this->belongsTo(Continent::class);
    }
}
