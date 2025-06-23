<?php

namespace App\Http\Controllers\Api\Flight;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\FlightPeople;
use App\Models\GeneralDeclaration;
use App\Models\People;
use App\Services\GoogleCalendarService;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FlightController extends Controller
{
    use ApiResponse;

    public function store(Request $request,GoogleCalendarService $calendarService){



        $validator=Validator::make($request->all(),[
            'flight_no'=>'required',
            'flight_date'=>'required|date',
            'departure'=>'required',
            'arrival'=>'required',
            'registration_number'=>'required',
            'eapis'=>'required',
            'owner'=>'required',
            'icao'=>'required',
            'passenger'=>'required|array',
            'pdf_file'=>'file|nullable|mimes:pdf',
            'type'=>"required"
        ]);

        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        DB::beginTransaction();
        try{

            $date=Carbon::parse($request->flight_date)->format('Y-m-d');


            // return $request->all();

            $flight=Flight::create([
                'flight_no'=>$request->flight_no,
                'flight_date'=>$date,
                'departure'=>$request->departure,
                'arrival'=>$request->arrival,
                'registration_number'=>$request->registration_number,
                'eapis'=>$request->eapis,
                'icao'=>$request->icao,
                'owner'=>$request->owner,
                'type'=>$request->type,

            ]);

            foreach($request->passenger as $data){


                $validator=Validator::make($data,[
                    'dob'=>'required|date',
                    'name'=>'required|string',
                    'nationality'=>'required|string',
                    'passport_number'=>'required|unique:people,passport_number',
                ]);

                if($validator->fails()){
                    return $this->error([],$validator->errors(),422);
                }
                $dobFormat = Carbon::parse($data['dob'])->format('Y-m-d');


                $people = People::create([
                    'name' => $data['name'],
                    'passport_number' => $data['passport_number'],
                    'nationality' => $data['nationality'],
                    'dob' => $dobFormat,
                    'type' => 'passenger',
                ]);

                FlightPeople::create([
                    'people_id' => $people->id,
                    'flight_id' => $flight->id,
                ]);
            }



            // if ($request->hasFile('pdf_file')) {
            //     $pdfFile     = $request->file('pdf_file');
            //     $pdfFileName = uploadImage($pdfFile, 'general_declaration');
            // }


            $generateDate=Carbon::now()->format('Y-m-d');

            // $GEN_DEC=GeneralDeclaration::create([
            //     'flight_id'=>$flight->id,
            //     'pdf_file'=>$pdfFileName,
            //     'generate_date'=>$generateDate,
            // ]);

            $flight->load(['flightPeople','flightPeople.people']);


            $event = $calendarService->createEvent($request->flight_date);



            $flight->update(['google_event_id' => $event['event_id']]);
            $data=[
                'event_id' => $event['event_id'],
                'flight'=>$flight,
                'event_link' => $event['event_link'],
            ];



            DB::commit();
            return $this->success($data,'General Declaration pdf created successfully.',200);


        }catch(Exception $e){
            DB::rollBack();
            return $this->error([],$e->getMessage(),422);
        }
    }
}
