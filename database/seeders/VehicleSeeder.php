<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vehicle::create([
            'name' => 'Toyota Hilux',
            'plate_number' => 'B123CA',
            'type' => 'Pickup',
            'ownership' => 'company',
        ]);

        Vehicle::create([
            'name' => 'Fortuner',
            'plate_number' => 'E125CA',
            'type' => 'SUV',
            'ownership' => 'company',
        ]);
    }
}
