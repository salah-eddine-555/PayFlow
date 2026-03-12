<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Devise;

class DeviseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Devise::create([
        'name' => 'USD'
        ]);
    
        Devise::create([
            'name' => 'EUR'
        ]);
    
        Devise::create([
            'name' => 'MAD'
        ]);
    
    }
}
