<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralDeclaration extends Model
{
    protected $guarded=[];

    public function flight(){
        return $this->belongsTo(Flight::class);
    }
}
