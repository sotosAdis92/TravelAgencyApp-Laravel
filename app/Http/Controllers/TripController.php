<?php

namespace App\Http\Controllers;

use App\Http\Resources\TripResource;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $country_name = $request->query('country');
        $cost_min = $request->query('cost_min');
        $cost_max = $request->query('cost_max');
        $category = $request->query('category');
        $duration_min = $request->query('duration_min');
        $duration_max = $request->query('duration_max');
        $trips = DB::table('trips')->join('countries','countries.id','=','trips.country_id')
        ->where(function($query) use ($country_name){
          if($country_name!==null && $country_name!==''){
            $query->where('countries.name','like',"%{$country_name}%");
          }
        })->where(function($query) use ($cost_max){
          if($cost_max!==null && $cost_max!==''){
            $query->whereNull('trips.cost')->orWhere('trips.cost','<=',$cost_max);
          }
        })->where(function($query) use ($cost_min){
          if($cost_min!==null && $cost_min!==''){
            $query->whereNull('trips.cost')->orWhere('trips.cost','>=',$cost_min);
          }
        })->where(function($query) use ($duration_min){
          if($duration_min!==null && $duration_min!==''){
            $query->whereNull('trips.duration')->orWhere('trips.duration','<=',$duration_min);
          }
        })->where(function($query) use ($duration_max){
          if($duration_max!==null && $duration_max!==''){
            $query->whereNull('trips.duration')->orWhere('trips.duration','>=',$duration_max);
          }
        })->where(function($query) use ($category){
          if($category!==null && $category!==''){
            $query->whereNull('trips.category')->orWhere('trips.category','=',$category);
          }
        })->paginate(10);
        return TripResource::collection($trips);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        return new TripResource(Trip::find($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trip $trip)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trip $trip)
    {
        //
    }
}
