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
        $today = Carbon::today();

        $upComingFlights = Flight::with('flightPeople', 'flightPeople.people', 'GeneralDeclarations')
            ->where('flight_date', '>', $today)
            ->get();
        $upComingFlightCount = $upComingFlights->count();

        $todayFlights = Flight::with('flightPeople', 'flightPeople.people', 'GeneralDeclarations')
            ->whereDate('flight_date', $today)
            ->get();
        $todayFlightCount = $todayFlights->count();

        $completedFlights = Flight::with('flightPeople', 'flightPeople.people', 'GeneralDeclarations')
            ->where('flight_date', '<', $today)
            ->get();
        $completedFlightCount = $completedFlights->count();

        $recentGenDec = GeneralDeclaration::with('flight')->latest()->take(5)->get();

        $data = [
            'upComingFlights' => $upComingFlights,
            'upComingFlightCount' => $upComingFlightCount,
            'todayFlights' => $todayFlights,
            'todayFlightCount' => $todayFlightCount,
            'completedFlightCount' => $completedFlightCount,
            'recentGenDec' => $recentGenDec,
        ];

        return $this->success($data, 'Dashboard overview.', 200);
    }


}
