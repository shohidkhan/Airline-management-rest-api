<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
    protected $guarded=[];


    public function flightPeople(){
        return $this->hasMany(FlightPeople::class);
    }

    public function GeneralDeclarations(){
        return $this->hasMany(GeneralDeclaration::class);
    }
}
