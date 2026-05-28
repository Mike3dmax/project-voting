<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Services\VoteService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    public function index()
    {
        $user = request()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $elections = DB::table('elections')
            ->where('end_date', '>=', now()->subDay())
            ->orderByDesc('created_at')
            ->get()
            ->pipe(fn($collection) => Election::enrichCollection($collection));

        $allCandidates = DB::table('candidates')
            ->orderByDesc('vote_count')
            ->get()
            ->groupBy('election_id');

        foreach ($elections as $election) {
            $election->candidates = $allCandidates->get($election->id, collect());
        }

        $pastVotes = DB::table('votes')
            ->select('votes.*', 'elections.title as election_title', 'candidates.name as candidate_name')
            ->leftJoin('elections', 'votes.election_id', '=', 'elections.id')
            ->leftJoin('candidates', 'votes.candidate_id', '=', 'candidates.id')
            ->where('votes.user_id', $user->id)
            ->orderByDesc('votes.created_at')
            ->get()
            ->map(function ($v) {
                $v->created_at = Carbon::parse($v->created_at);
                return $v;
            });

        return view('voter.dashboard', compact('elections', 'pastVotes'));
    }

    public function show($election)
    {
        $user = request()->user();

        if ($user->isAdmin()) {
            abort(403);
        }

        $election = Election::enrich($election);

        if (!$election->is_active) {
            return redirect()->route('voter.dashboard')
                ->with('error', 'This election is not currently active.');
        }

        $candidates = DB::table('candidates')
            ->leftJoin('positions', 'candidates.position', '=', 'positions.name')
            ->where('candidates.election_id', $election->id)
            ->where('candidates.status', 'active')
            ->orderBy('positions.sort_order')
            ->orderBy('candidates.name')
            ->select('candidates.*')
            ->get()
            ->groupBy(function ($c) {
                return $c->position ?: 'Unassigned';
            });

        $positions = DB::table('positions')
            ->orderBy('sort_order')
            ->pluck('name')
            ->toArray();
        $positions = array_intersect($positions, $candidates->keys()->toArray());
        $positions = array_values(array_merge($positions, array_diff($candidates->keys()->toArray(), $positions)));

        $existingVotes = DB::table('votes')
            ->where('user_id', $user->id)
            ->where('election_id', $election->id)
            ->get()
            ->keyBy('position');

        if ($existingVotes->isNotEmpty()) {
            $allVoted = true;
            foreach ($positions as $position) {
                if (!$existingVotes->has($position)) {
                    $allVoted = false;
                    break;
                }
            }
            if ($allVoted) {
                return redirect()->route('voter.dashboard')
                    ->with('info', 'You have already voted in all positions for this election.');
            }
        }

        return view('voter.vote', compact('election', 'candidates', 'positions', 'existingVotes'));
    }

    public function cast(Request $request, $election, VoteService $voteService)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'candidate_id' => ['required', 'exists:candidates,id'],
            'position' => ['required', 'string'],
        ]);

        $votesData = [[
            'candidate_id' => $request->input('candidate_id'),
            'position' => $request->input('position'),
        ]];

        try {
            $created = $voteService->castVotes(
                $user->id,
                $election->id,
                $votesData,
                $request->ip()
            );

            $redirect = route('voter.confirmation', [
                'election' => $election->id,
                'voteIds' => implode(',', collect($created)->pluck('id')->toArray()),
            ]);

            if ($request->ajax()) {
                return response()->json(['message' => 'Your votes have been cast successfully!', 'redirect' => $redirect]);
            }
            return redirect($redirect)->with('success', 'Your votes have been cast successfully!');
        } catch (\RuntimeException $e) {
            if (request()->ajax()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    public function confirmation(Request $request, $election)
    {
        $user = request()->user();
        $voteIds = explode(',', $request->query('voteIds', ''));
        $voteIds = array_filter($voteIds);

        if (empty($voteIds)) {
            return redirect()->route('voter.dashboard');
        }

        $votes = DB::table('votes')
            ->select('votes.*', 'elections.title as election_title', 'candidates.name as candidate_name', 'candidates.photo_path', 'candidates.party')
            ->leftJoin('elections', 'votes.election_id', '=', 'elections.id')
            ->leftJoin('candidates', 'votes.candidate_id', '=', 'candidates.id')
            ->whereIn('votes.id', $voteIds)
            ->where('votes.election_id', $election)
            ->where('votes.user_id', $user->id)
            ->get()
            ->map(function ($v) {
                $v->created_at = Carbon::parse($v->created_at);
                return $v;
            });

        if ($votes->isEmpty()) {
            return redirect()->route('voter.dashboard');
        }

        $electionModel = DB::table('elections')->find($election);
        $electionModel = Election::enrich($electionModel);

        return view('voter.confirmation', compact('votes', 'electionModel'));
    }

    public function liveResults()
    {
        $user = request()->user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $elections = DB::table('elections')
            ->select('elections.*',
                DB::raw('(SELECT COUNT(*) FROM votes WHERE votes.election_id = elections.id) as votes_count'))
            ->whereIn('status', ['active', 'closed'])
            ->orderByDesc('created_at')
            ->get()
            ->pipe(fn($collection) => Election::enrichCollection($collection));

        $allCandidates = DB::table('candidates')
            ->leftJoin('positions', 'candidates.position', '=', 'positions.name')
            ->orderBy('positions.sort_order')
            ->orderByDesc('candidates.vote_count')
            ->select('candidates.*')
            ->get()
            ->groupBy('election_id');

        $positionOrder = DB::table('positions')->orderBy('sort_order')->pluck('name')->toArray();

        foreach ($elections as $election) {
            $election->candidates = $allCandidates->get($election->id, collect());
            $election->positionOrder = $positionOrder;
        }

        $totalVoters = DB::table('users')->where('role', 'voter')->count();

        return view('voter.results', compact('elections', 'totalVoters'));
    }
}
