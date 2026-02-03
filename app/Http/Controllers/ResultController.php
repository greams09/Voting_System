<?php

namespace App\Http\Controllers;

class ResultController extends Controller {

    public function index(){

        $results = \App\Models\Candidate::with('position')
            ->withCount('votes')
            ->orderByDesc('votes_count')
            ->get();

        return view('results.index',compact('results'));
    }
} 
