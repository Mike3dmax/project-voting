<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function landing()
    {
        $totalVotes = Cache::remember('total_votes_count', 60, function () {
            return DB::table('votes')->count();
        });

        $activeElections = DB::table('elections')
            ->where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->count();

        $totalElections = Cache::remember('total_elections_count', 60, function () {
            return DB::table('elections')->count();
        });

        return view('landing.index', compact('totalVotes', 'activeElections', 'totalElections'));
    }

    public function results()
    {
        $closedElections = DB::table('elections')
            ->select('elections.*',
                DB::raw('(SELECT COUNT(*) FROM votes WHERE votes.election_id = elections.id) as votes_count'))
            ->where('is_public_results', 1)
            ->where(function ($q) {
                $q->where('status', 'closed')
                  ->orWhere('end_date', '<', now());
            })
            ->get()
            ->pipe(fn($collection) => Election::enrichCollection($collection));

        $allCandidates = DB::table('candidates')
            ->orderByDesc('vote_count')
            ->get()
            ->groupBy('election_id');

        foreach ($closedElections as $election) {
            $election->candidates = $allCandidates->get($election->id, collect());
        }

        return view('public.results', compact('closedElections'));
    }
}
