<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    public function bookings(){
        return $this->hasMany(BookingApproval::class);
    }
}
