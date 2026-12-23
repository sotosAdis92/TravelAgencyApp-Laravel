<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContinentController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\BookingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function(){
  Route::middleware(['auth:sanctum'])->group(function(){
    Route::get('/continents',[ContinentController::class,'index']);
    Route::get('/continents/{id}',[ContinentController::class,'show']);

    Route::get('/countries',[CountryController::class,'index']);
    Route::get('/countries/{id}',[CountryController::class,'show']);

    Route::get('/trips',[TripController::class,'index']);
    Route::get('/trips/{id}',[TripController::class,'show']);

    Route::post('/bookings',[BookingController::class,'store']);
    Route::delete('/bookings/my-bookings',[BookingController::class,'destroy']);
    Route::get('/bookings/my-bookings',[BookingController::class,'user_bookings']);

    Route::post('/favorites',[FavoriteController::class,'store']);
    Route::delete('favorites/my-favorites/{id}',[FavoriteController::class,'destroy']);
    Route::get('favorites/my-favorites',[FavoriteController::class,'user_favorites']);

    Route::post('/logout',[AuthController::class,'logout']);
  });

  Route::post('/register',[AuthController::class,'register'])->middleware(['throttle:api']);
  Route::post('/login',[AuthController::class,'login'])->middleware(['throttle:api']);
});
