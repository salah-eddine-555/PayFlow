<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = ['solde', 'user_id', 'devise_id'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function devise(){
        return $this->belongsTo(Devise::class);
    }

    
       public function sentTransactions()
    {
        return $this->hasMany(Transaction::class, 'sender_wallet_id');
    }

  
    public function receivedTransactions()
    {
        return $this->hasMany(Transaction::class, 'receiver_wallet_id');
    }
}
