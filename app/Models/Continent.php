<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('Continent')]
class Continent extends Model
{
    //
    protected $fillable = ['name','population','land_area','image_url','map_url'];

    public function countries(): HasMany{
      return $this->hasMany(Country::class,'continent_id');
    }
}
