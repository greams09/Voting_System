<?php

namespace App\Http\Controllers;

use App\Models\{Voter,Candidate,Vote};
use Illuminate\Http\Request;

class VotingController extends Controller
{
    public function loginForm()
    {
        return view('voter.login');
    }

    public function login(Request $request)
    {
        $request->validate(['fullname'=>'required']);

        $voter = Voter::where('fullname',$request->fullname)->first();

        if(!$voter) return back()->withErrors(['fullname'=>'Not found']);

        // Prevent inactive members from logging in to vote
        if (isset($voter->status) && $voter->status === 'inactive') {
            return back()->withErrors(['fullname' => 'Account inactive. You cannot vote.']);
        }

        if($voter->status=='voted')
            return back()->withErrors(['fullname'=>'Already voted']);

        session(['voter_id'=>$voter->id]);

        return redirect()->route('vote.page');
    }

    public function logout()
    {
        session()->forget('voter_id');
        return redirect('/login-voter');
    }

    // ======================

    public function index()
    {
        // Ensure voter is logged in via session
        $voterId = session('voter_id');
        if (!$voterId) {
            return redirect()->route('voter.login');
        }
        // Load voter model so we can show their name on the vote page
        $voter = \App\Models\Voter::find($voterId);

        // Block access to the voting page if the voter is inactive or already voted
        if (!$voter) {
            session()->forget('voter_id');
            return redirect()->route('voter.login')->withErrors(['fullname' => 'Please login first']);
        }

        if (isset($voter->status) && $voter->status === 'inactive') {
            session()->forget('voter_id');
            return redirect()->route('voter.login')->withErrors(['fullname' => 'Account inactive. You cannot vote.']);
        }

        if ($voter->status === 'voted') {
            session()->forget('voter_id');
            return redirect()->route('voter.login')->withErrors(['fullname' => 'Already voted']);
        }

        // Load active positions and their active candidates.
        $positions = \App\Models\Position::where('status', 1)
            ->with(['candidates' => function($q) {
                $q->where('status', 'active')->orderBy('fullname');
            }])->ordered()->get();

        // Convert to the old grouped structure: [ position_name => Collection(candidates) ]
        $candidates = $positions->mapWithKeys(function($pos) {
            return [$pos->name => $pos->candidates];
        });

        return view('voter.vote', compact('candidates', 'voter'));
    }

    public function submit(Request $request)
    {
        $voterId = session('voter_id');
        if (!$voterId) {
            return redirect()->route('voter.login')->withErrors(['fullname' => 'Please login first']);
        }

        // Double-check voter status before accepting votes
        $voter = Voter::find($voterId);
        if (!$voter) {
            session()->forget('voter_id');
            return redirect()->route('voter.login')->withErrors(['fullname' => 'Please login first']);
        }
        if (isset($voter->status) && $voter->status === 'inactive') {
            session()->forget('voter_id');
            return redirect()->route('voter.login')->withErrors(['fullname' => 'Account inactive. You cannot vote.']);
        }
        if ($voter->status === 'voted') {
            session()->forget('voter_id');
            return redirect()->route('voter.login')->withErrors(['fullname' => 'Already voted']);
        }

        $votes = $request->input('votes', []);
        foreach($votes as $position => $candidateId)
        {
            Vote::create([
                'voter_id'=>$voterId,
                'candidate_id'=>$candidateId
            ]);
        }
        // Mark voter as voted (both status and has_voted flag)
        Voter::whereId($voterId)->update(['status' => 'voted', 'has_voted' => true]);

        // Keep a short-lived receipt session so we can show/print the receipt
        session(['receipt_voter_id' => $voterId]);

        // Log the voter out for subsequent actions
        session()->forget('voter_id');

        return redirect()->route('vote.receipt');
    }

    /**
     * Show printable receipt for the voter who just voted.
     */
    public function receipt()
    {
        $receiptVoterId = session('receipt_voter_id');
        if (!$receiptVoterId) {
            return redirect()->route('voter.login');
        }

        $voter = \App\Models\Voter::find($receiptVoterId);
        if (!$voter) {
            return redirect()->route('voter.login');
        }

        // Load votes with candidate and position info
        $votes = \App\Models\Vote::where('voter_id', $receiptVoterId)
            ->with(['candidate'])
            ->get()
            ->map(function($v) {
                return [
                    'position' => $v->candidate->position ?? null,
                    'candidate' => $v->candidate->fullname ?? null,
                    // include photo url and platform for the receipt printout
                    'photo_url' => $v->candidate->photo_url ?? null,
                    'platform' => $v->candidate->platform ?? [],
                ];
            });

        // Generate a short receipt reference code so printed receipts can be referenced
        $receiptRef = 'REF-' . strtoupper(substr(md5($receiptVoterId . now()), 0, 8));

        return view('voter.receipt', compact('voter', 'votes', 'receiptRef'));
    }

    /**
     * Clear receipt session and finish flow
     */
    public function finishReceipt()
    {
        session()->forget('receipt_voter_id');
        return redirect()->route('voter.login')->with('success', 'Thank you for voting.');
    }
}

