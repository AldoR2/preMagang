<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    public function fuellogs(){
        return $this->hasMany(FuelLog::class);
    }

    public function servicelogs(){
        return $this->hasMany(ServiceLog::class);
    }

    public function vehiclebookings(){
        return $this->hasMany(VehicleBooking::class);
    }
}
