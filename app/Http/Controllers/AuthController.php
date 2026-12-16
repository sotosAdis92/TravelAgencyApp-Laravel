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
        'name' => 'required|string|max:255',
        'email' => 'required|string|max:255',
        'password' => 'required|string|min:8|confirmed'
      ]);

      $user = User::create([
        'name' => $validate['name'],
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
        'password' => 'required|string'
      ]);

      $this->validate($request,$credentials);
      if(Auth::attempt(['email' => $request->email,'password' => $request->password])){
        $user = Auth::user();
        return response()->json([
          'status' => 200,
          'token' => $user->createToken('sotos')->plainTextToken
        ]);
      }
      else{
        return response()->json([
          'status' => 500,
          'message' => 'Unauthorized'
        ]);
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
