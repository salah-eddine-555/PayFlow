<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Wallet;

class Transaction extends Model
{
    protected $fillable = ['wallet_id','type','amount','description','receiver_wallet_id','sender_wallet_id','balance_after'];

    public function wallet() {
    return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function SenderWallet(){
        return $this->belongsTo(Wallet::class, 'sender_wallet_id');
    }

    public function ReceiverWallet(){
        return $this->belongsTo(Wallet::class, 'receiver_wallet_id');
    }
}
