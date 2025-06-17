<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlightPeople extends Model
{
    protected $guarded=[];


    public function flight(){
        return $this->belongsTo(Flight::class);
    }

    public function people(){
        return $this->belongsTo(People::class);
    }
}
