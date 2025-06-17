<?php

namespace App\Http\Controllers\Api\Signature;

use App\Http\Controllers\Controller;
use App\Models\Signature;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SignatureController extends Controller
{
    use ApiResponse;



    public function index(){
        $signature=Signature::latest()->first();

        if(!$signature){
            return $this->error([],'Signature not found.',422);
        }

        return $this->success($signature,'Signature',200);
    }

    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'signature'=>'required|image|mimes:png,jpg,gif',
        ]);

        if($validator->fails()){
            return $this->error([],$validator->errors()->first(),422);
        }



        $signature = Signature::whereNotNull('signature')->first();

        if ($request->hasFile('signature')) {

            if ($signature && $signature->signature) { // Safe check
                $previousImagePath = public_path($signature->signature);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            $signatureImage     = $request->file('signature');
            $signatureImageName = uploadImage($signatureImage, 'signature');
        } else {
            $signatureImageName = $signature ? $signature->signature : null;
        }

        $signature = Signature::updateOrCreate(
            ['id' => $signature ? $signature->id : null], // Update if exists, else create new
            ['signature' => $signatureImageName]
        );

        return $this->success($signature, 'Signature Updated', 200);




    }
}
