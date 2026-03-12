<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;



class AuthController extends controller {


    public function register(Request $request){

        $validate = $request->validate([
            "name"=> "required|string|max:255",
            "email"=> "required|string|min:8|unique:users,email",
            "password"=> "required|min:6|string|confirmed",
        ]);
        
        $validate['password'] = Hash::make($validate['password']);


        
        $user = User::create($validate);

        return response()->json([
            'success'=> true,
            'message'=> "inscription reussie",
            "data"=> $user
        ], 201);

    }
   


    public function login(Request $request){
         $validate = $request->validate([
            "email"=> "required|string",
            "password"=> "required|min:6|string",
        ]);
        

        if(!Auth::attempt(["email"=> $validate['email'], 'password'=> $validate['password']])){
            return response()->json([
                'sucess'=>false,
                'message'=> "Identifiants incorrects"
            ]);
        }
        $user = Auth::user();
        $token = $user->createToken('auth_Token')->plainTextToken;

        return response()->json([
            'success'=> true,
            'message'=> "Connexion réussie",
            'data'=> $user,
            'token'=> $token
        ]);
    }

    public function logout(){

        $user= Auth::user();

        if(!$user){
            return response()->json([
                'success'=> false,
                'message'=> 'Non authentifié',
            ], 401);
        }

        $user->currentAccessToken()->delete();
        
        return response()->json([
            'success'=>true,
            'message'=> 'deconnection en reussie !' 
        ]);
    }

    public function user()
    {
        $user = Auth::user();

        return response()->json([
            'success' => true,
            'message'=> "Profil utilisateur récupéré.",
            'data' => $user
        ]);
    }
}