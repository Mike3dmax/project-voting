<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $totalVoters = DB::table('users')->where('role', 'voter')->count();
        $search = $request->input('search');
        $status = $request->input('status');

        $query = DB::table('elections')
            ->select('elections.id', 'elections.title', 'elections.status',
                'elections.start_date', 'elections.end_date',
                DB::raw('(SELECT COUNT(*) FROM votes WHERE votes.election_id = elections.id) as total_votes'),
                DB::raw('(SELECT COUNT(*) FROM candidates WHERE candidates.election_id = elections.id) as candidates_count')
            )
            ->orderByDesc('elections.created_at');

        if ($search) {
            $query->where('elections.title', 'like', "%{$search}%");
        }
        if ($status) {
            $query->where('elections.status', $status);
        }

        $elections = $query->get();

        $allCandidates = DB::table('candidates')
            ->orderByDesc('vote_count')
            ->get()
            ->groupBy('election_id')
            ->map(function ($candidates) {
                return $candidates->groupBy(function ($c) {
                    return $c->position ?? 'Unspecified';
                });
            });

        $positionsOrder = DB::table('positions')
            ->orderBy('sort_order')
            ->pluck('sort_order', 'name')
            ->toArray();

        $reports = $elections->map(function ($election) use ($totalVoters, $allCandidates, $positionsOrder) {
            $voted = (int) $election->total_votes;
            $abstain = max(0, $totalVoters - $voted);
            $turnout = $totalVoters > 0 ? round(($voted / $totalVoters) * 100, 1) : 0;
            $candidatesByPosition = $allCandidates->get($election->id, collect());
            $candidatesByPosition = $candidatesByPosition->sortBy(function ($cands, $position) use ($positionsOrder) {
                return $positionsOrder[$position] ?? 999;
            });
            $el = Election::enrich($election);
            $el->abstain = $abstain;
            $el->turnout = $turnout;
            $el->candidatesByPosition = $candidatesByPosition;
            $el->candidates_count = $candidatesByPosition->flatten(1)->count();
            return $el;
        });

        $summary = (object) [
            'total_elections' => $reports->count(),
            'total_votes' => $reports->sum('total_votes'),
            'total_abstain' => $reports->sum('abstain'),
            'average_turnout' => $reports->avg('turnout'),
        ];

        return view('admin.reports', compact('reports', 'summary', 'totalVoters', 'search', 'status'));
    }
}
