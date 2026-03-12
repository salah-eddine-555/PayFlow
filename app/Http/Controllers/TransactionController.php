<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\Wallet;

class TransactionController extends Controller
{
    
    public function deposit(Request $request, Wallet $wallet){

        $validate = $request->validate([
            "montant"=> 'required|numeric|min:0.01'
        ]);
        $transaction = DB::transaction(function() use ($wallet, $request){

            $wallet->solde += $request->montant;
            $wallet->save();

            return Transaction::create([
                'montant'=> $request->montant,
                'type'=> 'deposer',
                'sender_wallet_id'=> null,
                'receiver_wallet_id'=> $wallet->id
            ]);
        });


        return response()->json([
            'success'=> true,
            'message'=> 'depot se fait avec reusse .',
            'data'=> [
                'transaction'=> [
                        'transaction_id'=> $transaction->id,
                        'wallet'=> $wallet->id,
                        'type'=> $transaction->type,
                        'montant'=> $transaction->montant,
                        'created_at'=> $transaction->created_at
                        ],
            'wallet'=> [
                'wallet_id'=> $wallet->id,
                'name'=> $wallet->name,
                'currency'=> $wallet->devise->name,
                'balance'=> $wallet->solde,
            ]
                
            ]
        ]);

    }

    public function withdraw(Request $request,Wallet $wallet){

          $validate = $request->validate([
            "montant"=> 'required|numeric|min:0.01'
        ]);
         if($wallet->solde < $request->montant){
                return response()->json([
                    'success'=> false,
                    'message'=> "Solde insuffisant solde actulle : ". $wallet->solde
                ], 400);
            }
        $transaction = DB::transaction(function() use ($wallet, $request){
            $wallet->solde -= $request->montant;
            $wallet->save();

            return Transaction::create([
                'montant'=> $request->montant,
                'type'=> 'retaire',
                'sender_wallet_id'=> null,
                'receiver_wallet_id'=> $wallet->id
            ]);
        });
        
        return response()->json([
            'success'=> true,
            'message'=> 'depot se fait avec reusse .',
            'data'=> [
                'transaction'=> [
                        'transaction_id'=> $transaction->id,
                        'wallet'=> $wallet->id,
                        'type'=> $transaction->type,
                        'montant'=> $transaction->montant,
                        'created_at'=> $transaction->created_at
                        ],
            'wallet'=> [
                'wallet_id'=> $wallet->id,
                'name'=> $wallet->name,
                'currency'=> $wallet->devise->name,
                'balance'=> $wallet->solde,
            ]
                
            ]
        ]);

    }


    public function transfere(){

    }

}
