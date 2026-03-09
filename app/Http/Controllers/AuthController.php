<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request) {
         $request->validate([
             "email" => "required|email",
             "password" => "required"
         ]);

        $user = User::where("email",$request->email)->
            first();

         if(!$user || !Hash::check($request->password,$user->password)) {
           return response()->json([
            "message" => "Login gagal"
           ],401);
         }


        $token = $user->createToken("auth_token")->plainTextToken;

         return response()->json([
          "access_token" => $token,
          "token_type" => "Bearer",
         ]);
    }

    public function register(Request $request) {

        $validator = Validator::make($request->all(),[
          "name" => "required|string|min:5",
          "email" => "required|email|unique:users",
          "password" => "required|string|confirmed",
        ]);

        if($validator->fails()) {
            return response()->json($validator
                             ->errors(),422);
        }

        $user = User::create([
          "name" => $request->name,
          "email" => $request->email,
           "username" => $request->username,
           "password" =>  Hash::make($request->password),
        ]);

        return response()->json([
          "message" => "Registrasi berhasil",
          "user" => $user,
        ],201);


    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
          "messages" => "Logout berhasil dan token telah dihapus"
        ]);
    }

}
