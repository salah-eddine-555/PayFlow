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
            "receiver_wallet_id" => "required|exists:wallets,id",
            "amount" => 'required|string',
            "description" => "nullable|string|max:255"
        ]);

        

        if((float) $validate['amount'] > (float) $wallet->balance){
            return response()->json([
                'success'=> false,
                'message'=> 'le solde insuffisante. Solde actuelle : '. $wallet->balance
            ], 400);
        }

        $wallet_receive = Wallet::where('id', $validate['receiver_wallet_id'])->first();

        if(!$wallet_receive){
            return response()->json([
                'success'=> false,
                'message'=> "Le wallet destinataire est introuvable"
            ], 400);
        }

        

        if($wallet->currency !==  $wallet_receive->currency){
            return response()->json([
                'success'=> false,
                'message'=> "Transfert impossible : les deux wallets doivent avoir la même devise.",
            ]);
        }

        $transactions = DB::transaction(function() use($wallet, $wallet_receive, $validate){

            $amount = (float) $validate['amount'];
            $walletReceiveBalance = (float) $wallet_receive->balance;

            $wallet_receive->balance = $walletReceiveBalance + $amount;

            (float) $wallet->balance -= $amount;

            $wallet_receive->save();
            $wallet->save();

   
            $transaction_out = Transaction::create([
                "wallet_id"=> $wallet->id,
                'type' => 'transfer_out',
                'amount' => $validate['amount'],
                'description'=> 'Rembousement dejouner',
                'receiver_wallet_id' => $wallet_receive->id,
                'balance_after'=> $wallet->balance,
            ]);

            $transaction_in = Transaction::create([
                "wallet_id"=> $wallet_receive->id,
                'amount' => $validate['amount'],
                'type' => 'transfer_in',
                'sender_wallet_id' => $wallet->id,
                'receiver_wallet_id' => $wallet_receive->id,
                'balance_after'=> $wallet_receive->balance,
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
                    'currency'=> $wallet->currency,
                    'balance'=> number_format($wallet->balance, 2)
                ]
            ],
        ]);



    }

}
