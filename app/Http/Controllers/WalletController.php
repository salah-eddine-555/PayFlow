<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoerWalletRequest;
use Illuminate\Support\Facades\Auth; 
use App\Models\Wallet;
use Illuminate\Validation\ValidationException;

class WalletController extends Controller
{

    public function index(){

        $user = Auth()->user();

        $wallets = Wallet::where('user_id', $user->id)->get();
        $data = [];
        foreach($wallets as $wallet){
            $data[]= [
                'id'=> $wallet->id,
                'user_id'=> $wallet->user_id,
                'name'=> $wallet->name,
                'currency'=> $wallet->currency,
                'balance'=> $wallet->balance,
                'created_at'=>$wallet->created_at,
                'updated_at'=>$wallet->updated_at,
            ];
        }

        return response()->json([
            'success'=> true,
            'message'=> "Liste des wallets récupérée",
            "data"=> $data,
        ]);
    }

        public function show(Wallet $wallet){        
            $user = auth()->user();

            if($user->id !== $wallet->user_id){
                return response()->json([
                    'success'=> false,
                    'message'=> "Vous n'êtes pas autorisé à accéder à ce wallet.",
                ], 403);
            }
              

            
            return response()->json([
                'success'=> true,
                'message'=> "le details de wallet est recupere .",
                'data'=> [
                   'id'=> $wallet->id,
                    'user_id'=> $wallet->user_id,
                    'name'=> $wallet->name,
                    'currency'=> $wallet->currency,
                    'balance'=> $wallet->balance,
                    'created_at'=>$wallet->created_at,
                    'updated_at'=>$wallet->updated_at,
                ]
            ]);

        }
    public function store(StoerWalletRequest $request){

            $validated = $request->validated();
            $validated['user_id'] = Auth::id();
            

       
            $wallet = Wallet::create($validated);

            return response()->json([
                'success' => true,
                'message' => "Wallet créé avec succès.",
                'data' => [
                    'id'=> $wallet->id,
                    'user_id'=> $wallet->user_id,
                    'name'=>  $wallet->name,
                    'currency'=> $wallet->currency,
                    'balance'=> $wallet->balance,
                    'created_at'=> $wallet->created_at,
                    'updated_at'=> $wallet->updated_at,
                    
                    
                ]
            ], 201);
    }




    
}
