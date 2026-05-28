<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\VoterController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::bind('election', function ($value) {
    return DB::table('elections')->find($value) ?? abort(404);
});
Route::bind('candidate', function ($value) {
    return DB::table('candidates')->find($value) ?? abort(404);
});
Route::bind('voter', function ($value) {
    return DB::table('users')->find($value) ?? abort(404);
});

Route::get('/', [PublicController::class, 'landing'])->name('landing');
Route::get('/results', [PublicController::class, 'results'])->name('public.results');

Route::get('/dashboard', function () {
    $user = request()->user();
    if ($user && $user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('voter.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/analytics/export', [AnalyticsController::class, 'exportCsv'])->name('analytics.export');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');

    Route::resource('elections', ElectionController::class)->except('show');

    Route::get('/candidates', [CandidateController::class, 'index'])->name('candidates.index');
    Route::post('/candidates', [CandidateController::class, 'store'])->name('candidates.store');
    Route::patch('/candidates/{candidate}', [CandidateController::class, 'update'])->name('candidates.update');
    Route::delete('/candidates/{candidate}', [CandidateController::class, 'destroy'])->name('candidates.destroy');
    Route::get('/candidate-json/{candidate}', [CandidateController::class, 'getJson'])->name('candidates.json');
    Route::post('/positions', [CandidateController::class, 'storePosition'])->name('positions.store');
    Route::patch('/positions/{position}', [CandidateController::class, 'updatePosition'])->name('positions.update');
    Route::delete('/positions/{position}', [CandidateController::class, 'destroyPosition'])->name('positions.destroy');

    Route::get('elections/{election}/candidates', [CandidateController::class, 'index'])
        ->name('elections.candidates.index');
    Route::get('elections/{election}/candidates/create', [CandidateController::class, 'create'])
        ->name('elections.candidates.create');
    Route::post('elections/{election}/candidates', [CandidateController::class, 'store'])
        ->name('elections.candidates.store');
    Route::get('elections/{election}/candidates/{candidate}/edit', [CandidateController::class, 'edit'])
        ->name('elections.candidates.edit');
    Route::patch('elections/{election}/candidates/{candidate}', function ($election, $candidate, \App\Http\Requests\StoreCandidateRequest $request) {
        return app(CandidateController::class)->update($request, $candidate);
    })->name('elections.candidates.update');
    Route::delete('elections/{election}/candidates/{candidate}', function ($election, $candidate) {
        return app(CandidateController::class)->destroy($candidate);
    })->name('elections.candidates.destroy');

    Route::get('/voters', [VoterController::class, 'index'])->name('voters.index');
    Route::get('/voters/create', [VoterController::class, 'create'])->name('voters.create');
    Route::post('/voters', [VoterController::class, 'store'])->name('voters.store');
    Route::get('/voters/{voter}/edit', [VoterController::class, 'edit'])->name('voters.edit');
    Route::patch('/voters/{voter}', [VoterController::class, 'update'])->name('voters.update');
    Route::post('/voters/import', [VoterController::class, 'import'])->name('voters.import');
    Route::post('/voters/{voter}/reset-password', [VoterController::class, 'resetPassword'])->name('voters.reset-password');
    Route::delete('/voters/{voter}', [VoterController::class, 'destroy'])->name('voters.destroy');
});

Route::middleware('auth')->prefix('voter')->name('voter.')->group(function () {
    Route::get('/dashboard', [VoteController::class, 'index'])->name('dashboard');
    Route::get('/elections/{election}/vote', [VoteController::class, 'show'])->name('vote.show');
    Route::post('/elections/{election}/vote', [VoteController::class, 'cast'])->name('vote.cast');
    Route::get('/confirmation/{election}', [VoteController::class, 'confirmation'])->name('confirmation');
    Route::get('/results', [VoteController::class, 'liveResults'])->name('results');
});

Route::get('/api/elections/statuses', function () {
    $elections = DB::table('elections')->select('id', 'start_date', 'end_date')->get();
    return response()->json([
        'server_time' => now()->format('Y-m-d H:i:s'),
        'elections' => $elections->mapWithKeys(fn($e) => [$e->id => \App\Models\Election::enrich($e)->status]),
    ]);
})->name('api.elections.statuses');

Route::get('/api/analytics/stats', function () {
    $voters = DB::table('users')->where('role', 'voter')->count();
    $votes = DB::table('votes')->count();
    return response()->json([
        'totalVoters' => $voters,
        'totalCandidates' => DB::table('candidates')->count(),
        'totalElections' => DB::table('elections')->count(),
        'activeElections' => \App\Models\Election::enrichCollection(DB::table('elections')->get())->filter(fn($e) => $e->is_active)->count(),
        'completedElections' => \App\Models\Election::enrichCollection(DB::table('elections')->get())->filter(fn($e) => $e->is_closed)->count(),
        'totalVotes' => $votes,
        'turnout' => $voters > 0 ? round(($votes / $voters) * 100, 1) : 0,
    ]);
})->middleware(['auth', 'admin'])->name('api.analytics.stats');

require __DIR__.'/auth.php';
