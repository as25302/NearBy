<?php

namespace Database\Seeders;

use App\Models\Business;
use Illuminate\Database\Seeder;

class BusinessSeeder extends Seeder
{
    public function run(): void
    {
        Business::create([
            'user_id' => 2,
            'name' => 'Luxury Hair Salon',
            'category' => 'Hairdresser',
            'city' => 'Riga',
            'address' => 'Elizabetas iela 1',
            'phone' => '+371 2123 4567',
            'description' => 'Professional hair styling and care services',
        ]);

        Business::create([
            'user_id' => 2,
            'name' => 'Fitness Studio',
            'category' => 'Trainer',
            'city' => 'Riga',
            'address' => 'Marijas iela 5',
            'phone' => '+371 2987 6543',
            'description' => 'Personal training and fitness classes',
        ]);
    }
}