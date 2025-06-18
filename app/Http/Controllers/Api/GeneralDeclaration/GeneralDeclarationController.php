<?php

namespace App\Http\Controllers\Api\GeneralDeclaration;

use App\Http\Controllers\Controller;
use App\Models\GeneralDeclaration;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class GeneralDeclarationController extends Controller
{
    use ApiResponse;


    public function destroy($id){
        $genDec=GeneralDeclaration::findOrFail($id);

        if(!$genDec){
            return $this->error([],'General Declaration not found.',422);
        }

        $genDec->delete();

        return $this->success([],'Deleted success.',200);
    }
}
