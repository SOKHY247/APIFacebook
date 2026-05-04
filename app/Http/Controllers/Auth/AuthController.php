<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class AuthController extends Controller
{
    use HasApiTokens, HasFactory, Notifiable;
    public function register(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:6',
        ]);

        $user_exist = User::where('email', $request->input('email'))->first();
        if($user_exist){
            return response([
                'message'=> "Email Already Exist!",
                'success'=> false,
            ]);
        }
       
        $user = User::create(
          [
            'name'=> $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
          ]
        );
        return response([
            "message"=> "User create Successfully!",
            "success"=> true,
            "User" => $user,
    
        ]);
 }
 

   public function login(Request $request){
       $request->validate([
           'email' => 'required|string|email|max:255',
           'password' => 'required|string',
       ]);

       $user = User::where('email', $request->input('email'))->first();
       if(!$user){
           return response([
               'message'=> "User Not Found!",
               'success'=> false,

           ]);
       }
       if(Hash::check($request->password, $user->password))
       {
           $access_token = $user->createToken('auth_token')->plainTextToken;

           return response([
               'message'=> "User Login Successfully!",
               'success'=> true,
               'user' => $user,
               'access_token' => $access_token,
           ]);
       }
       return response([
           'message'=> "Invalid email or password!",
           'success'=> false,
       ]);
   }

   public function logout(Request $request){
       $request->user()->currentAccessToken()->delete();
       return response([
           'message'=> "User Logout Successfully!",
           'success'=> true,
       ]);
    }
}
