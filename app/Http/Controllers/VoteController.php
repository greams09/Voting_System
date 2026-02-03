<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Voter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'voter_id'=>'required',
            'candidate_id'=>'required'
        ]);

        $voter = Voter::findOrFail($request->voter_id);

        if($voter->status==='voted'){
            return response()->json(['error'=>'Already voted'],403);
        }

        DB::transaction(function() use($request,$voter){
            Vote::create($request->only('voter_id','candidate_id'));
            $voter->update(['status'=>'voted']);
        });

        return response()->json(['success'=>true]);
    }
}

