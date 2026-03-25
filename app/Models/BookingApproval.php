<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingApproval extends Model
{
    public function Drivers(){
        return $this->belongsTo(Driver::class);
    }

    public function bookings(){
        return $this->belongsTo(VehicleBooking::class);
    }

    public function approver(){
        return $this->belongsTo(User::class);
    }
}
