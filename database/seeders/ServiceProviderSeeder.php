<?php

namespace Database\Seeders;

use App\Models\ServiceProvider;
use Illuminate\Database\Seeder;

class ServiceProviderSeeder extends Seeder
{
    public function run(): void
    {
        // Hair Salon staff (business_id 1)
        ServiceProvider::create([
            'user_id'     => 3,
            'business_id' => 1,
            'name'        => 'Mike the Barber',
            'phone'       => '+371 2123 4567',
            'bio'         => 'Expert hairstylist with 10 years experience',
        ]);

        ServiceProvider::create([
            'user_id'     => 3,
            'business_id' => 1,
            'name'        => 'Anna Styles',
            'phone'       => '+371 2234 5678',
            'bio'         => 'Specialist in hair coloring and highlights',
        ]);

        ServiceProvider::create([
            'user_id'     => 3,
            'business_id' => 1,
            'name'        => 'Lena Cuts',
            'phone'       => '+371 2345 6789',
            'bio'         => 'Quick and precise cuts for all hair types',
        ]);

        // Fitness Studio staff (business_id 2)
        ServiceProvider::create([
            'user_id'     => 3,
            'business_id' => 2,
            'name'        => 'Tom Trainer',
            'phone'       => '+371 2456 7890',
            'bio'         => 'Certified personal trainer, specializes in strength training',
        ]);

        ServiceProvider::create([
            'user_id'     => 3,
            'business_id' => 2,
            'name'        => 'Sara Fit',
            'phone'       => '+371 2567 8901',
            'bio'         => 'Yoga and group fitness instructor',
        ]);
    }
}
