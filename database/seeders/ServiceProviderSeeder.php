<?php

namespace Database\Seeders;

use App\Models\ServiceProvider;
use Illuminate\Database\Seeder;

class ServiceProviderSeeder extends Seeder
{
    public function run(): void
    {
        ServiceProvider::create([
            'user_id' => 3,
            'business_id' => 1,
            'name' => 'Mike the Barber',
            'phone' => '+371 2123 4567',
            'bio' => 'Expert hairstylist with 10 years experience',
        ]);
    }
}