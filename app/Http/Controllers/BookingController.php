<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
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
          'trip_id' => 'required|integer',
        ]);
        $userId = auth()->user()->id;
        $trip = Trip::find($request['trip_id']);
        if($trip['capacity'] < 0){
          return response()->json([
            'message' => 'Cannot book this specific trip as it has no capacity',
          ]);
        }

        Booking::create(['trip_id' => $data['trip_id'],'user_id' => $userId]);

        return response()->json([
          'message' => 'Booked a new trip',
          'info' => ['trip_id' => $data['trip_id'],'user_id' => $userId],
        ], 200);
    }

    public function user_bookings(Request $request){
      $bookings = [];
      if(auth()->check()){
        $bookings = auth()->user()->bookings()->latest()->get();
      }
      return response()->json([$bookings],200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        //
        if(auth()->user()->id !== $booking['user_id']){
          return response()->json(['error' => 'you are not allowed to edit this resource']);
        }
        $booking->delete();
    }
}
