<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Wallet;

class Transaction extends Model
{
    protected $fillable = ['montant', 'type','sender_wallet_id','receiver_wallet_id'];


    public function SenderWallet(){
        return $this->belongsTo(Wallet::class, 'sender_wallet_id');
    }

    public function ReceiverWallet(){
        return $this->belongsTo(Wallet::class, 'receiver_wallet_id');
    }
}
