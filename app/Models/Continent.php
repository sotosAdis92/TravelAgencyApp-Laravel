<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Table('Continent')]
class Continent extends Model
{
    //
    protected $fillable = ['name','population','land_area','image_url','map_url'];
}
