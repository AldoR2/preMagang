<?php

namespace Database\Seeders;

use App\Models\Driver;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DriversSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Driver::create([
            'name' => 'Aldo Rayhan',
            'phone' => '089536271668',
            'driver_license' => 'SISM7192',
        ]);

        Driver::create([
            'name' => 'Rayhan Barreto',
            'phone' => '089536274719',
            'driver_license' => 'SIM71412',
        ]);
    }
}
