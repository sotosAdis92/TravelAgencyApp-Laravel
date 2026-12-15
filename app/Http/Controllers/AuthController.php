<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    public function register(Request $request){
      $validate = $request->validate([
        'username' => 'required|string|max:255',
        'password' => 'required|string|min:8|confirmed'
      ]);

      $user = User::create([
        'username' => $validate['username'],
        'password' => Hash::make($validate['password']),
      ]);

      $token = $user->createToken('auth_token')->plainTextToken;

      return response()->json([
        'success' => true,
        'user' => new UserResource($user),
        'token' => $token
      ]);
    }

    public function login(){}
}
