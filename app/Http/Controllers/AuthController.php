<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request){
        // 1.set up validator
        $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users',
        'password' => 'required|min:8',
        ]);


        // cek validator
        if ($validator->fails()){
            return response()->json($validator->errors(), 422);
        }
        // create user
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password)
        ]);
        // cek keberhasilan
        if ($user) {
            return response()->json([
                'success'=>true,
                'message' =>'users created successfully',
                'data'=>$user,
            ],201);
        }
        // cek gagal
        return response()->json([
            'success'=>false,
            'message'=>'user creation fail'
        ],409); 
        // conflict

    }
    public function login(Request $request){
        // set up validator
        $validator = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required'
        ]);
        // cek validator
        if ($validator->fails()){
            return response()->json($validator->errors(),422);
        }
        // get kridensial dari request
        $credentials = $request->only('email','password');
        // cek isfail
        if(!$token = auth()->guard('api')->attempt($credentials)){
            return response()->json([
                'success'=> false,
                'message'=> 'email atau password anda salah'
            ],401);
        }
        // cek success
        return response()->json([
            'succes' => true,
            'message' => 'login successfully',
            'user'=> auth()->guard('api')->user(),
            'token'=> $token,

        ],200);

    }
}
