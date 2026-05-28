<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCandidateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function index(Request $request, $election = null)
    {
        $search = $request->input('search');
        $filterPosition = $request->input('position');
        $filterParty = $request->input('party');
        $filterElection = $request->input('election_id');

        $elections = DB::table('elections')->orderByDesc('created_at')->get();

        $positions = DB::table('candidates')
            ->whereNotNull('position')
            ->select('position')->distinct()->orderBy('position')->get()
            ->pluck('position');

        $parties = DB::table('candidates')
            ->whereNotNull('party')
            ->select('party')->distinct()->orderBy('party')->get()
            ->pluck('party');

        $query = DB::table('candidates')
            ->select('candidates.*', 'elections.title as election_title')
            ->leftJoin('elections', 'candidates.election_id', '=', 'elections.id');

        if ($election) {
            $query->where('candidates.election_id', $election->id);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('candidates.name', 'like', "%{$search}%")
                  ->orWhere('candidates.party', 'like', "%{$search}%")
                  ->orWhere('candidates.position', 'like', "%{$search}%");
            });
        }
        if ($filterPosition) {
            $query->where('candidates.position', $filterPosition);
        }
        if ($filterParty) {
            $query->where('candidates.party', $filterParty);
        }
        if ($filterElection) {
            $query->where('candidates.election_id', $filterElection);
        }

        $allCandidates = $query->orderByDesc('candidates.created_at')->get();

        $positionGroups = $allCandidates->groupBy(fn($c) => $c->position ?: 'Unassigned');

        $storedPositions = DB::table('positions')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name');
        $existingPositions = DB::table('candidates')
            ->whereNotNull('position')
            ->select('position')->distinct()->orderBy('position')->get()
            ->pluck('position');
        $allPositions = $storedPositions
            ->merge($existingPositions)
            ->unique()
            ->values()
            ->all();

        $pageTitle = $election ? "Candidates: {$election->title}" : 'All Candidates';

        return view('admin.candidates.index', compact(
            'positionGroups', 'allPositions', 'election', 'pageTitle',
            'elections', 'search', 'filterPosition', 'filterParty', 'filterElection'
        ) + ['candidates' => $allCandidates]);
    }

    public function edit($election, $candidate)
    {
        $elections = DB::table('elections')->orderByDesc('created_at')->get();
        $positionsList = DB::table('positions')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name')->all();
        $pageTitle = "Edit Candidate: {$candidate->name}";
        return view('admin.candidates.edit', compact('election', 'candidate', 'elections', 'positionsList', 'pageTitle'));
    }

    public function create($election)
    {
        $elections = DB::table('elections')->orderByDesc('created_at')->get();
        $positionsList = DB::table('positions')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name')->all();
        $parties = DB::table('candidates')->whereNotNull('party')->select('party')->distinct()->orderBy('party')->get()->pluck('party');

        $pageTitle = "Add Candidate: {$election->title}";

        return view('admin.candidates.create', compact('election', 'elections', 'positionsList', 'parties', 'pageTitle'));
    }

    public function store(StoreCandidateRequest $request, $election = null)
    {
        $data = $request->validated();
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('candidates', 'public');
        }

        DB::table('candidates')->insert($data);

        $redirect = $election
            ? route('admin.elections.candidates.index', $election->id)
            : route('admin.candidates.index');

        if (request()->ajax()) {
            return response()->json(['message' => 'Candidate added successfully.', 'redirect' => $redirect]);
        }
        return redirect($redirect)
            ->with('success', 'Candidate added successfully.');
    }

    public function update(StoreCandidateRequest $request, $candidate)
    {
        $data = $request->validated();
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            if ($candidate->photo_path) {
                Storage::disk('public')->delete($candidate->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('candidates', 'public');
        }

        DB::table('candidates')->where('id', $candidate->id)->update($data);

        if (request()->ajax()) {
            return response()->json(['message' => 'Candidate updated successfully.', 'redirect' => route('admin.candidates.index')]);
        }
        return redirect()->route('admin.candidates.index')
            ->with('success', 'Candidate updated successfully.');
    }

    public function getJson($candidate)
    {
        return response()->json($candidate);
    }

    public function destroy($candidate)
    {
        if ($candidate->photo_path) {
            Storage::disk('public')->delete($candidate->photo_path);
        }
        DB::table('candidates')->where('id', $candidate->id)->delete();

        if (request()->ajax()) {
            return response()->json(['message' => 'Candidate removed successfully.', 'reload' => true]);
        }
        return redirect()->route('admin.candidates.index')
            ->with('success', 'Candidate removed successfully.');
    }

    public function storePosition(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:positions,name']);
        $maxSort = DB::table('positions')->max('sort_order');
        DB::table('positions')->insert(['name' => $request->name, 'sort_order' => ($maxSort ?: 8) + 1, 'created_at' => now(), 'updated_at' => now()]);
        return response()->json(['message' => 'Position added successfully.', 'position' => $request->name]);
    }

    public function updatePosition(Request $request, $position)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $oldName = urldecode($position);
        $newName = $request->name;

        if ($newName !== $oldName && DB::table('positions')->where('name', $newName)->exists()) {
            return response()->json(['message' => 'A position with this name already exists.'], 422);
        }

        DB::table('candidates')->where('position', $oldName)->update(['position' => $newName]);
        DB::table('positions')->where('name', $oldName)->update(['name' => $newName, 'updated_at' => now()]);

        return response()->json(['message' => 'Position renamed successfully.', 'old_name' => $oldName, 'new_name' => $newName]);
    }

    public function destroyPosition($position)
    {
        $positionName = urldecode($position);

        $candidatesToDelete = DB::table('candidates')->where('position', $positionName)->get();
        foreach ($candidatesToDelete as $candidate) {
            if ($candidate->photo_path) {
                Storage::disk('public')->delete($candidate->photo_path);
            }
        }

        DB::table('candidates')->where('position', $positionName)->delete();
        DB::table('positions')->where('name', $positionName)->delete();

        return response()->json(['message' => "Position \"{$positionName}\" and its candidates removed successfully.", 'position' => $positionName]);
    }
}
