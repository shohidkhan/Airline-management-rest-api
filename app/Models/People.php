<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class People extends Model
{
    protected $guarded=[];

    public function flightPeople(){
        return $this->hasOne(FlightPeople::class);
    }
}
