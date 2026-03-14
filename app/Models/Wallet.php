<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Transaction;

class Wallet extends Model
{
    protected $fillable = ['user_id', 'devise_id', 'name','currency', 'balance'];

    public function user(){
        return $this->belongsTo(User::class);
    }


    
       public function sendTransactions()
    {
        return $this->hasMany(Transaction::class, 'sender_wallet_id');
    }

  
    public function receivedTransactions()
    {
        return $this->hasMany(Transaction::class, 'receiver_wallet_id');
    }
}
