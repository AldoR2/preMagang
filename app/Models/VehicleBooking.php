<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleBooking extends Model
{
    public function vehicles(){
        return $this->belongsTo(Vehicle::class);
    }

    public function users(){
        return $this->belongsTo(User::class);
    }

    public function approvals(){
        return $this->hasMany(BookingApproval::class);
    }
}
