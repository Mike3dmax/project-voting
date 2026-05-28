<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $filterElectionId = $request->get('election_id');
        $filterDateFrom = $request->get('date_from');
        $filterDateTo = $request->get('date_to');
        $filterSearch = $request->get('search');

        $totalVoters = DB::table('users')->where('role', 'voter')->count();
        $totalCandidates = DB::table('candidates')->count();
        $totalElections = DB::table('elections')->count();
        $activeElections = DB::table('elections')->where('status', 'active')->count();
        $completedElections = DB::table('elections')->where('status', 'closed')->count();
        $totalVotes = DB::table('votes')->count();
        $turnout = $totalVoters > 0 ? round(($totalVotes / $totalVoters) * 100, 1) : 0;

        $electionsQuery = DB::table('elections')
            ->select('elections.*',
                DB::raw('(SELECT COUNT(*) FROM votes WHERE votes.election_id = elections.id) as votes_count'),
                DB::raw('(SELECT COUNT(*) FROM candidates WHERE candidates.election_id = elections.id) as candidates_count')
            );

        if ($filterElectionId) {
            $electionsQuery->where('elections.id', $filterElectionId);
        }
        if ($filterSearch) {
            $electionsQuery->where('elections.title', 'like', '%' . $filterSearch . '%');
        }

        $allElectionRows = $electionsQuery->orderByDesc('created_at')->get();
        $electionStats = Election::enrichCollection($allElectionRows);

        $allCandidates = DB::table('candidates')
            ->orderByDesc('vote_count')
            ->get()
            ->groupBy('election_id');

        foreach ($electionStats as $election) {
            $election->candidates = $allCandidates->get($election->id, collect());
        }

        $dailyTrendQuery = DB::table('votes')
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d') as date, count(*) as count"))
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
            ->orderBy('date')
            ->limit(30);

        if ($filterDateFrom) {
            $dailyTrendQuery->where('created_at', '>=', $filterDateFrom);
        }
        if ($filterDateTo) {
            $dailyTrendQuery->where('created_at', '<=', $filterDateTo . ' 23:59:59');
        }
        $dailyTrend = $dailyTrendQuery->get();

        $globalCandidateShare = DB::table('candidates')
            ->select('name', 'party', 'vote_count', 'position')
            ->where('vote_count', '>', 0)
            ->orderByDesc('vote_count')
            ->get();

        $allElections = DB::table('elections')->select('id', 'title')->orderBy('title')->get();

        $notVoted = max(0, $totalVoters - $totalVotes);

        $electionStatusDist = DB::table('elections')
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $votesPerElection = $electionStats->pluck('votes_count', 'title');

        $votesPerCandidate = DB::table('candidates')
            ->select('name', 'vote_count')
            ->orderByDesc('vote_count')
            ->get();

        $hourlyDistribution = DB::table('votes')
            ->select(DB::raw("HOUR(created_at) as hour, count(*) as count"))
            ->groupBy(DB::raw("HOUR(created_at)"))
            ->orderBy('hour')
            ->pluck('count', 'hour');

        $voterParticipation = $electionStats->map(fn($e) => [
            'election' => $e->title,
            'turnout' => $totalVoters > 0 ? round(($e->votes_count / $totalVoters) * 100, 1) : 0,
            'voted' => $e->votes_count,
            'total_voters' => $totalVoters,
        ]);

        $averageTurnout = $voterParticipation->isNotEmpty()
            ? round($voterParticipation->avg('turnout'), 1) : 0;

        $topCandidates = DB::table('candidates')
            ->select('candidates.name', 'candidates.party', 'candidates.vote_count', 'elections.title as election_title')
            ->join('elections', 'candidates.election_id', '=', 'elections.id')
            ->where('candidates.vote_count', '>', 0)
            ->orderByDesc('candidates.vote_count')
            ->limit(10)
            ->get()
            ->map(fn($c) => tap($c, fn($c) => $c->election = (object) ['title' => $c->election_title]));

        return view('admin.analytics', compact(
            'totalVoters', 'totalVotes', 'turnout',
            'totalCandidates', 'totalElections', 'activeElections', 'completedElections',
            'electionStats',
            'dailyTrend',
            'globalCandidateShare',
            'allElections', 'filterElectionId', 'filterDateFrom', 'filterDateTo', 'filterSearch',
            'averageTurnout', 'notVoted', 'electionStatusDist', 'topCandidates',
            'votesPerElection', 'votesPerCandidate', 'voterParticipation', 'hourlyDistribution'
        ));
    }

    public function exportCsv()
    {
        $elections = DB::table('elections')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($e) {
                $e->start_date = Carbon::parse($e->start_date);
                $e->end_date = Carbon::parse($e->end_date);
                return $e;
            });

        $allCandidates = DB::table('candidates')
            ->orderByDesc('vote_count')
            ->get()
            ->groupBy('election_id');

        $callback = function () use ($elections, $allCandidates) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Election', 'Position', 'Candidate', 'Party', 'Votes', 'Status', 'Start Date', 'End Date']);

            foreach ($elections as $election) {
                $candidates = $allCandidates->get($election->id, collect());
                $positions = $candidates->groupBy(fn($c) => $c->position ?: 'Unassigned');
                foreach ($positions as $position => $posCandidates) {
                    foreach ($posCandidates as $candidate) {
                        fputcsv($handle, [
                            $election->title,
                            $position,
                            $candidate->name,
                            $candidate->party ?? 'N/A',
                            $candidate->vote_count,
                            $election->status,
                            $election->start_date->format('Y-m-d H:i'),
                            $election->end_date->format('Y-m-d H:i'),
                        ]);
                    }
                }
                if ($candidates->isEmpty()) {
                    fputcsv($handle, [$election->title, '—', '—', '—', '0', $election->status, $election->start_date->format('Y-m-d H:i'), $election->end_date->format('Y-m-d H:i')]);
                }
            }

            fclose($handle);
        };

        return Response::stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="votepro-analytics-export.csv"',
        ]);
    }
}
