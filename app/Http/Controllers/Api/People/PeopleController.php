<?php

namespace App\Http\Controllers\Api\People;

use App\Http\Controllers\Controller;
use App\Models\People;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PeopleController extends Controller
{
    use ApiResponse;


    public function index(Request $request){
       $data = People::query()
            ->when($request->type, function ($query) use ($request) {
                $query->where('type', $request->type);
            })
            ->latest()
            ->get();


        if($data->isEmpty()){
            return $this->error([],'Data Not Found',422);
        }

        return $this->success($data,"Data Found",200);


    }

    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'name'=>'required|string',
            'passport_number'=>'required|string|unique:people,passport_number',
            'nationality'=>'required|string',
            'dob'=>'required|date',
            'type'=>'required|in:crew,passenger',
        ]);


        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        $dobFormat=Carbon::parse($request->dob)->format('Y-m-d');


        $People=People::create([
            'name'=>$request->name,
            'passport_number'=>$request->passport_number,
            'nationality'=>$request->nationality,
            'dob'=>$dobFormat,
            'type'=>$request->type,
        ]);

        return $this->success($People,"Successfully added {$request->type}",200);
    }



    public function getCrews(){
        $crews=People::where('type','crew')->get();

        if($crews->isEmpty()){
            return $this->error([],'Do not found crews',422);
        }

        return $this->success($crews,'All Crews',200);
    }

    public function destroy($id){
        $data=People::findOrFail($id);

        if(!$data){
            return $this->error([],'Crew or passenger not found.',422);
        }

        $data->delete();

        return $this->success([],'Deleted success.',200);
    }
}
