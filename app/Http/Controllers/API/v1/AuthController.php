<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function register(Request $request)
    {

        try{

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:4',
            ]);

            $name= $request->name;
            $email= $request->email;
            $password= $request->password;

            $user = new User();
            $user->name = $name;
            $user->email = $email;
            $user->password = Hash::make($password); //12345=> 1231dasdadq34e23fsfsdfsar234
            // $user->password = bcrypt($password); //12345=> 1231dasdadq34e23fsfsdfsar234
            $user->save();

            return response()->json([
            'message' => 'User registered successfully',
            'user' => $user,
        ], 201);

        }catch(\Exception $e){
            return response()->json([
                'message' => 'Registration failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if(!Auth::attempt($credentials)){
            return response()->json([
                'message' => 'Invalid login details',
            ], 401);
        }

        $user = Auth::user(); //get user from database
        $token = $user->createToken('auth_token')->plainTextToken; //create token

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request){
        try{
            $user =Auth::user();//get current user request
            $user->tokens()->delete();//delete all tokens of the user

            return response()->json([
                'message' => 'Logout successful',
            ]);

        }catch(\Exception $e){
            return response()->json([
                'message' => 'Logout failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
