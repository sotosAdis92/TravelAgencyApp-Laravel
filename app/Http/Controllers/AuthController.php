<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function register(Request $request){
      $validate = $request->validate([
        'username' => 'required|string|max:255',
        'email' => 'required|string|max:255',
        'password' => 'required|string|min:8|confirmed'
      ]);

      $user = User::create([
        'username' => $validate['username'],
        'email' => $validate['email'],
        'password' => Hash::make($validate['password']),
      ]);

      $token = $user->createToken('auth_token')->plainTextToken;

      Auth::login($user);

      return response()->json([
        'success' => true,
        'user' => new UserResource($user),
        'token' => $token
      ]);
    }

    public function login(Request $request){
      $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
      ]);

      if(Auth::attempt($credentials, $request->boolean('remember'))){
        $request->session()->regenerate();
      }
    }

    public function logout(Request $request){
      $user = $request->user();
      Auth::logout($user);
      return response()->json([
        'success' => true,
        'user' => new UserResource($user),
      ]);
    }
}
