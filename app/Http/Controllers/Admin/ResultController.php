<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vote;
use App\Models\Candidate;

class ResultController extends Controller
{
    public function index()
    {
        $results = Candidate::withCount('votes')->get();

        return view('admin.results.index',compact('results'));
    }
}
