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
        $flights=Flight::with('flightPeople','flightPeople.people','GeneralDeclarations')->get();

        // return $flights;
        $upComingFlights=$flights->where('flight_date','>',Carbon::now()->format('Y-m-d'));

        $upComingFlightCount=$upComingFlights->count();
        // if($upComingFlights->isEmpty()){
        //     return $this->error([],'No Upcoming available.',422);
        // }

        $todayFlights=$flights->where('flight_date','=',Carbon::now()->format('Y-m-d'));
        $todayFlightCount=$todayFlights->count();


        $recentGenDec = GeneralDeclaration::with('flight')->latest()->get();

        $data=[
            'upComingFlights'=>$upComingFlights,
            'upComingFlightCount'=>$upComingFlightCount,
            'todayFlights'=>$todayFlights,
            'todayFlightCount'=>$todayFlightCount,
            'recentGenDec'=>$recentGenDec
        ];
        return $this->success($data,'Dashboard overview.',200);
    }
}
