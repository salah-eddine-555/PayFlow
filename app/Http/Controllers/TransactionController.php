<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\Wallet;

class TransactionController extends Controller
{
    
   public function deposit(Request $request, Wallet $wallet)
{
            $validate = $request->validate([
                "amount" => 'required|string',
                "description" => "nullable|string|max:255"
            ]);

            if((float) $validate['amount'] <= 0){
                return response()->json([
                    'success'=> false,
                    'message' => "Erreur de validation.",
                    'errors' => [
                        'amount'=> "le nombre doit etre sup a 0."
                    ]
                ], 422);
            }

            $transaction = DB::transaction(function() use ($wallet, $validate) {
                $amount = (float) $validate['amount'];
                $walletBalance = (float) $wallet->balance;
                $wallet->balance = $walletBalance + $amount;
                $wallet->save();

                return Transaction::create([
                    'wallet_id' => $wallet->id,
                    'amount' => $validate['amount'],
                    'type' => 'deposit',
                    'description' => $validate['description'] ?? null,
                    'balance_after' =>  number_format($wallet->balance,2),
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Dépôt effectué avec succès.',
                'data' => [
                    'transaction' => [
                        'id' => $transaction->id,
                        'wallet_id' => $wallet->id,
                        'type' => $transaction->type,
                        'amount' => $transaction->amount,
                        'description' => $transaction->description,
                        'balance_after' => $transaction->balance_after,
                        'created_at' => $transaction->created_at,
                    ],
                    'wallet' => [
                        'id' => $wallet->id,
                        'name' => $wallet->name,
                        'currency' => $wallet->currency,
                        'balance' => number_format($wallet->balance,2)
                    ]
                ]
            ]);
    }

    public function withdraw(Request $request,Wallet $wallet){

          
            $validate = $request->validate([
                "amount" => 'required|string',
                "description" => "nullable|string|max:255"
            ]);

             if((float) $wallet->balance < (float) $validate['amount']){
                return response()->json([
                    'success'=> false,
                    'message'=> "Solde insuffisant solde actulle : ". number_format($wallet->balance, 2),
                ], 400);
            }
        $transaction = DB::transaction(function() use ($wallet, $validate){
            $walletBalance = (float) $wallet->balance;
            $amount = (float) $validate['amount'];
            
            $wallet->balance = $walletBalance - $amount;
            $wallet->save();

             return Transaction::create([
                    'wallet_id' => $wallet->id,
                    'type' => 'withdraw',
                    'amount' => number_format($validate['amount'], 2),
                    'description' => $validate['description'] ?? null,
                    'balance_after' =>  number_format($wallet->balance,2),
                ]);
        });
        
        return response()->json([
            'success'=> true,
            'message'=> 'depot se fait avec reusse .',
            'data'=> [
                'transaction'=> [
                        'transaction_id'=> $transaction->id,
                        'wallet_id'=> $wallet->id,
                        'type'=> $transaction->type,
                        'amount'=> $transaction->amount,
                        'descriotion'=> $transaction->description,
                        'balance_after'=> $transaction->balance_after,
                        'created_at'=> $transaction->created_at
                        ],
            'wallet'=> [
                'wallet_id'=> $wallet->id,
                'name'=> $wallet->name,
                'currency'=> $wallet->currency,
                'balance'=> number_format($wallet->balance, 2),
            ]
                
            ]
        ]);

    }


    public function transfer(Request $request, Wallet $wallet){

        $validate = $request->validate([
            "montant"=> 'required|numeric|min:0.01',
            "receiver_wallet_id" => "required|exists:wallets,id"
        ]);

        if($validate['montant'] > $wallet->solde){
            return response()->json([
                'success'=> false,
                'message'=> 'le solde insuffisante pour cette operation'
            ]);
        }
        $wallet_receive = Wallet::where('id', $validate['receiver_wallet_id'])->first();

        if($wallet->devise->name !== $wallet_receive->devise->name){
            return response()->json([
                'success'=> false,
                'message'=> "n'est pas autorsie cette transfromation car les devise n;est pas identique",
            ]);
        }

        $transactions = DB::transaction(function() use($wallet, $wallet_revice, $validate){

            $wallet_receive->solde +=$validate['montant'];
            $wallet->solde -= $validate['montant'];

            $wallet_receive->save();
            $wallet->save();

   
            $transaction_out = Transaction::create([
                'amount' => $validate['montant'],
                'type' => 'transfer_out',
                'sender_wallet_id' => $wallet->id,
                'receiver_wallet_id' => $wallet_receive->id,
               
            ]);

            $transaction_in = Transaction::create([
                'amount' => $validate['montant'],
                'type' => 'transfer_in',
                'sender_wallet_id' => $wallet->id,
                'receiver_wallet_id' => $wallet_receive->id,
            ]);

            return ['transaction_in'=> $transaction_in, 'transaction_out'=>  $transaction_out];
        });

        return response()->json([
            'success'=> true,
            'message'=> "Transfert effectué avec succès.",
            'data'=> [
                'transaction_out'=> $transactions['transaction_out'],
                'transaction_in'=> $transactions['transaction_in'],
                'wallet'=> [
                    'id'=> $wallet->id,
                    'name'=> $wallet->name,
                    'currency'=> $wallet->devise->name,
                    'balance'=> $wallet->solde
                ]
            ],
        ]);



    }

}
