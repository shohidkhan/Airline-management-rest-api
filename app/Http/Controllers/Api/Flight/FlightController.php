<?php

namespace App\Http\Controllers\Api\Flight;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FlightController extends Controller
{
    use ApiResponse;

    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'flight_no'=>'required',
            'flight_date'=>'required|date',
            'departure'=>'required',
            'arrival'=>'required',
            'registration_number'=>'required',
            'eapis'=>'required',
            'owner'=>'required',
            'icao'=>'required',
        ]);

        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        DB::beginTransaction();
        try{

            Flight::create([
                
            ]);

        }catch(Exception $e){
            DB::rollBack();
            return $this->error([],$e->getMessage(),422);
        }
    }
}
