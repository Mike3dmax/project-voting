<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = Cache::remember('admin_dashboard_stats', 30, function () {
            return [
                'total_elections' => DB::table('elections')->count(),
                'active_elections' => DB::table('elections')
                    ->where('status', 'active')
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->count(),
                'total_voters' => DB::table('users')->where('role', 'voter')->count(),
                'total_votes' => DB::table('votes')->count(),
            ];
        });

        $recentElections = DB::table('elections')
            ->select('elections.*',
                DB::raw('(SELECT COUNT(*) FROM votes WHERE votes.election_id = elections.id) as votes_count'),
                DB::raw('(SELECT COUNT(*) FROM candidates WHERE candidates.election_id = elections.id) as candidates_count')
            )
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->pipe(fn($collection) => Election::enrichCollection($collection));

        $votesOverTime = DB::table('votes')
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d') as date, count(*) as count"))
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
            ->orderBy('date')
            ->limit(30)
            ->get();

        $candidates = DB::table('candidates')
            ->select('candidates.*', 'elections.title as election_title')
            ->leftJoin('elections', 'candidates.election_id', '=', 'elections.id')
            ->orderByDesc('candidates.vote_count')
            ->get();

        $candidateDistribution = $candidates->groupBy('election_title')
            ->map(fn($group) => $group->values());

        $partyDistribution = $candidates
            ->groupBy(function ($c) {
                return $c->party ?? 'Independent';
            })
            ->map(function ($group, $party) {
                return (object) [
                    'party' => $party,
                    'vote_count' => $group->sum('vote_count'),
                ];
            })
            ->sortByDesc('vote_count')
            ->values();

        $partyLeaderboard = $candidateDistribution->map(function ($candidates, $electionTitle) {
            $parties = $candidates->groupBy(function ($c) {
                return $c->party ?? 'Independent';
            })->map(function ($group, $party) {
                return (object) [
                    'party' => $party,
                    'vote_count' => $group->sum('vote_count'),
                ];
            })->sortByDesc('vote_count')->values();
            return (object) [
                'election_title' => $electionTitle,
                'parties' => $parties,
                'total_votes' => $parties->sum('vote_count'),
            ];
        })->values();

        return view('admin.dashboard', compact(
            'stats',
            'recentElections',
            'votesOverTime',
            'candidateDistribution',
            'partyDistribution',
            'partyLeaderboard'
        ));
    }
}
