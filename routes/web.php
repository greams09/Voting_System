<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\Admin\VoterController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\VotingController;
use App\Http\Controllers\Admin\PositionController;

// Authentication Routes
// Keep legacy /login URL working for users who visit /login directly
Route::get('/login', function () {
    return redirect('/admin/login');
});

// Temporary local-only debug route to help diagnose session / CSRF issues (only available in local env)
if (env('APP_ENV') === 'local') {
    Route::get('/_debug/session', function () {
        return response()->json([
            'session_id' => session()->getId(),
            'csrf_token' => csrf_token(),
            'session_driver' => env('SESSION_DRIVER'),
            'app_url' => env('APP_URL'),
            'cookies' => request()->cookies->all(),
        ]);
    });
}

Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Public voter login (allow voters to access without admin auth)
Route::get('/admin/voter/login', [VotingController::class, 'loginForm'])->name('admin.voter.login');
Route::post('/admin/voter/login', [VotingController::class, 'login'])->name('admin.voter.login.submit');
Route::get('/voter/login', [VotingController::class, 'loginForm'])->name('voter.login');
Route::post('/voter/login', [VotingController::class, 'login'])->name('voter.login.submit');

// Public vote routes (accessible to voters after login)
// These routes check session('voter_id') in the controller instead of relying on a custom middleware alias.
Route::get('/vote', [VotingController::class, 'index'])->name('vote.page');
Route::post('/vote', [VotingController::class, 'submit'])->name('vote.submit');
Route::get('/logout-voter', [VotingController::class, 'logout'])->name('vote.logout');
Route::get('/vote/receipt', [VotingController::class, 'receipt'])->name('vote.receipt');
Route::get('/vote/finish', [VotingController::class, 'finishReceipt'])->name('vote.finish');

// Protected Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        // Prepare data for dashboard charts: top candidates by vote count
        $data = \App\Models\Candidate::withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('data'));
    })->name('dashboard');
    
    // Members Routes
    Route::resource('members', MemberController::class);
    Route::post('/members/import', [MemberController::class, 'import'])->name('members.import');
    Route::get('/members/export', [MemberController::class, 'export'])->name('members.export');
    Route::get('/members/template', [MemberController::class, 'downloadTemplate'])->name('members.template');
    Route::post('/members/bulk-action', [MemberController::class, 'bulkAction'])->name('members.bulk');
    Route::post('/members/{member}/toggle-status', [MemberController::class, 'toggleStatus'])->name('members.toggle-status');
    Route::get('/members/{member}/generate-id', [MemberController::class, 'generateID'])->name('members.generate-id');
    
    // Voters Routes
    Route::resource('voters', VoterController::class);
    Route::post('/voters/import', [VoterController::class, 'import'])->name('voters.import');
    Route::get('/voters/export', [VoterController::class, 'export'])->name('voters.export');
    Route::get('/voters/template', [VoterController::class, 'downloadTemplate'])->name('voters.template');
    Route::post('/voters/bulk-action', [VoterController::class, 'bulkAction'])->name('voters.bulk');
    
    // Candidates Routes
    Route::resource('candidates', CandidateController::class);
    Route::post('/candidates/{candidate}/toggle-status', [CandidateController::class, 'toggleStatus'])->name('candidates.toggle-status');
    Route::post('/candidates/bulk-action', [CandidateController::class, 'bulkAction'])->name('candidates.bulk');
    
    // Positions Routes
    // Register positions resource inside the admin group so route names are prefixed with "admin."
    Route::resource('positions', PositionController::class);
    Route::post('/positions/{position}/toggle-status', [PositionController::class, 'toggleStatus'])->name('positions.toggle-status');
    // Reordering routes
    Route::post('/positions/{position}/move-up', [PositionController::class, 'moveUp'])->name('positions.move-up');
    Route::post('/positions/{position}/move-down', [PositionController::class, 'moveDown'])->name('positions.move-down');
    Route::post('/positions/{position}/move-first', [PositionController::class, 'moveFirst'])->name('positions.move-first');
    Route::post('/positions/{position}/move-last', [PositionController::class, 'moveLast'])->name('positions.move-last');

    // Other admin routes
    Route::get('/votes', function () {
        return view('admin.votes.index');
    })->name('votes');
    
    Route::get('/reports', function () {
        return view('admin.reports.index');
    })->name('reports');
    
    Route::get('/settings', function () {
        return view('admin.settings.index');
    })->name('settings');

    // (voter routes are registered publicly above)

});

// Backwards-compatibility: register un-namespaced `positions.*` route names
// that map to the same admin controller actions. This ensures any legacy
// views or compiled templates still calling route('positions.create') etc.
// will resolve correctly. These routes use the same URIs and middleware.
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('positions', [PositionController::class, 'index'])->name('positions.index');
    Route::get('positions/create', [PositionController::class, 'create'])->name('positions.create');
    Route::post('positions', [PositionController::class, 'store'])->name('positions.store');
    Route::get('positions/{position}', [PositionController::class, 'show'])->name('positions.show');
    Route::get('positions/{position}/edit', [PositionController::class, 'edit'])->name('positions.edit');
    Route::put('positions/{position}', [PositionController::class, 'update'])->name('positions.update');
    Route::delete('positions/{position}', [PositionController::class, 'destroy'])->name('positions.destroy');
});

// Ensure namespaced admin.positions.* route names also exist (aliases).
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('positions', [PositionController::class, 'index'])->name('positions.index');
    Route::get('positions/create', [PositionController::class, 'create'])->name('positions.create');
    Route::post('positions', [PositionController::class, 'store'])->name('positions.store');
    Route::get('positions/{position}', [PositionController::class, 'show'])->name('positions.show');
    Route::get('positions/{position}/edit', [PositionController::class, 'edit'])->name('positions.edit');
    Route::put('positions/{position}', [PositionController::class, 'update'])->name('positions.update');
    Route::delete('positions/{position}', [PositionController::class, 'destroy'])->name('positions.destroy');
});