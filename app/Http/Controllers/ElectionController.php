<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreElectionRequest;
use App\Models\Election;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ElectionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = DB::table('elections')
            ->select('elections.*',
                DB::raw('(SELECT COUNT(*) FROM candidates WHERE candidates.election_id = elections.id) as candidates_count'),
                DB::raw('(SELECT COUNT(*) FROM votes WHERE votes.election_id = elections.id) as votes_count')
            );

        if ($search) {
            $query->where('title', 'like', "%{$search}%");
        }
        if ($status) {
            $query->where('status', $status);
        }

        $elections = $query->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString()
            ->through(fn($e) => Election::enrich($e));

        return view('admin.elections.index', compact('elections', 'search', 'status'));
    }

    public function create()
    {
        return view('admin.elections.create');
    }

    public function store(StoreElectionRequest $request)
    {
        $data = $request->validated();
        $data['start_date'] = Carbon::parse($data['start_date']);
        $data['end_date'] = Carbon::parse($data['end_date']);

        $election = (object) $data;
        $data['status'] = Election::computeStatus($election);

        DB::table('elections')->insert($data);

        if (request()->ajax()) {
            return response()->json(['message' => 'Election created successfully.', 'redirect' => route('admin.elections.index')]);
        }
        return redirect()->route('admin.elections.index')->with('success', 'Election created successfully.');
    }

    public function edit($election)
    {
        $election = Election::enrich($election);
        return view('admin.elections.edit', compact('election'));
    }

    public function update(StoreElectionRequest $request, $election)
    {
        $data = $request->validated();

        if (isset($data['start_date'])) {
            $data['start_date'] = Carbon::parse($data['start_date']);
        }
        if (isset($data['end_date'])) {
            $data['end_date'] = Carbon::parse($data['end_date']);
        }

        $patched = (object) array_merge((array) $election, $data);
        $data['status'] = Election::computeStatus($patched);

        $data['start_date'] = Carbon::parse($data['start_date'] ?? $election->start_date);
        $data['end_date'] = Carbon::parse($data['end_date'] ?? $election->end_date);

        DB::table('elections')->where('id', $election->id)->update($data);

        if (request()->ajax()) {
            return response()->json(['message' => 'Election updated successfully.', 'redirect' => route('admin.elections.index')]);
        }
        return redirect()->route('admin.elections.index')->with('success', 'Election updated successfully.');
    }

    public function destroy($election)
    {
        DB::table('candidates')->where('election_id', $election->id)->delete();
        DB::table('votes')->where('election_id', $election->id)->delete();
        DB::table('elections')->where('id', $election->id)->delete();

        if (request()->ajax()) {
            return response()->json(['message' => 'Election deleted successfully.', 'reload' => true]);
        }
        return redirect()->route('admin.elections.index')->with('success', 'Election deleted successfully.');
    }
}
