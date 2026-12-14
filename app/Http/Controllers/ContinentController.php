<?php

namespace App\Http\Controllers;

use App\Http\Resources\ContinentResource;
use App\Models\Continent;
use Illuminate\Http\Request;

class ContinentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return ContinentResource::collection(Continent::all());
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
        $data = $request->validate([
          'name' => 'required|string|min:2',
          'population' => 'required|integer|min:0',
          'land_area' => 'required|integer|min:0',
          ]);
          $continent = Continent::create($data);
          return response()->json(new ContinentResource($continent),201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Continent $continent)
    {
        //
        return response()->json(new ContinentResource($continent),200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Continent $continent)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Continent $continent)
    {
        //
        $data = $request->validate(
          [
          'name' => 'required|string|min:2',
          'population' => 'required|integer|min:0',
          'land_area' => 'required|integer|min:0',
          ]
          );
          $continent->update($data);
          return new ContinentResource($continent);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Continent $continent)
    {
        //
        $continent->delete();
        return response()->noContent();
    }
}
