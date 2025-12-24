<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'confirm_password' => 'same:password|required|string|min:8', 
            //not same as the yt video shows
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => 0,
                "message" => "Validation failed.",
                "data" => $validator->errors()->all()
            ]);
        }
        $user = User::create([
            "name" => $request ->name,
            "email" => $request ->email,
            "password" => bcrypt($request->password)
        ]);

        $response = [];
        $response["token"] = $user->createToken("MyApp")->plainTextToken;
        $response["name"] = $user->name;
        $response["email"] = $user->email;

        return response()->json([
            "status" => 1,
            "message"=> "user registered", 
            "response" => $response
        ]);
    }
    public function login(Request $request){

        if (Auth::attempt(["email" => $request -> email, "password" => $request -> password])){
            $user = Auth::user();
            $response = [];
            $response["token"] = $user->createToken("MyApp")->plainTextToken;
            $response["name"] = $user->name;
            $response["email"] = $user->email;
            return response()->json([
            "status" => 1,
            "message"=> "user have login successfully",
            "response" => $response
            ]);

    }
            return response()->json([
            "status" => 0,
            "message" => "Authentication error.", 
            "response" => null
            ]); 
}
}