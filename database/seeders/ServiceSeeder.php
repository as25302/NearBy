<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::create([
            'business_id' => 1,
            'name' => 'Haircut',
            'description' => 'Professional haircut and styling',
            'price' => 25.00,
            'duration_minutes' => 30,
        ]);

        Service::create([
            'business_id' => 1,
            'name' => 'Hair Color',
            'description' => 'Full hair coloring service',
            'price' => 60.00,
            'duration_minutes' => 90,
        ]);

        Service::create([
            'business_id' => 2,
            'name' => 'Personal Training Session',
            'description' => '1-on-1 personal training',
            'price' => 50.00,
            'duration_minutes' => 60,
        ]);

        Service::create([
            'business_id' => 2,
            'name' => 'Group Fitness Class',
            'description' => 'Group fitness class',
            'price' => 20.00,
            'duration_minutes' => 45,
        ]);
    }
}