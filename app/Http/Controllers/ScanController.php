<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function scan(Request $request)
    {
        $request->validate(['barcode'=>'required']);

        $voter = Voter::where('barcode',$request->barcode)->first();

        if(!$voter){
            return response()->json(['error'=>'Invalid barcode'],404);
        }

        if($voter->status==='voted'){
            return response()->json(['error'=>'Already voted'],403);
        }

        return response()->json($voter);
    }
}

