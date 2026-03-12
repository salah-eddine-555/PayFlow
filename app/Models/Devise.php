<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devise extends Model
{
    protected $fillable = ['name'];

    public function wallets(){
        return $this->hasMany(Wallet::class);
    }

   
}
