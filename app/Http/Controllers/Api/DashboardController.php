<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\GeneralDeclaration;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ApiResponse;

    public function index(){
        $flights=Flight::query()->get();

        return $flights;
        $upComingFlights=$flights->where('flight_date','>',Carbon::now()->format('Y-m-d'));

        $upComingFlightCount=$upComingFlights->count();
        // if($upComingFlights->isEmpty()){
        //     return $this->error([],'No Upcoming available.',422);
        // }

        $todayFlights=$flights->where('flight_date','=',Carbon::now()->format('Y-m-d'));
        $todayFlightCount=$todayFlights->count();


        $recentGenDec = GeneralDeclaration::with('flight')->latest()->get();

        // if($todayFlights->isEmpty()){
        //     return $this->error([],'Today not  available.',422);
        // }
        return $recentGenDec;
    }
}
