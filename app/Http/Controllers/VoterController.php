<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class VoterController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $voters = DB::table('users')
            ->where('role', 'voter')
            ->when($search, fn($q) => $q->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('lastname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('voter_id', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            }))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.voters.index', compact('voters', 'search'));
    }

    public function create()
    {
        return view('admin.voters.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'student_id' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'course' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'string', 'max:255'],
        ]);

        $password = Str::random(10);
        $voterId = strtoupper(Str::random(8));

        DB::table('users')->insert([
            'name' => $data['name'],
            'lastname' => $data['lastname'],
            'student_id' => $data['student_id'],
            'email' => $data['email'],
            'course' => $data['course'],
            'year' => $data['year'],
            'password' => Hash::make($password),
            'role' => 'voter',
            'voter_id' => $voterId,
        ]);

        $msg = "Voter created. Student ID: {$data['student_id']}, Voter ID: $voterId, Password: $password";
        if (request()->ajax()) {
            return response()->json(['message' => $msg, 'redirect' => route('admin.voters.index')]);
        }
        return redirect()->route('admin.voters.index')
            ->with('success', $msg);
    }

    public function import(\App\Http\Requests\ImportVotersRequest $request)
    {
        $file = $request->file('csv_file');
        $handle = fopen($file->getPathname(), 'r');
        $headers = fgetcsv($handle);

        $imported = 0;
        $errors = [];

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($headers, $row);

            try {
                $password = Str::random(10);
                $voterId = strtoupper(Str::random(8));

                DB::table('users')->insert([
                    'name' => $data['name'] ?? ($data['Name'] ?? ''),
                    'lastname' => $data['lastname'] ?? ($data['Lastname'] ?? $data['last_name'] ?? ''),
                    'student_id' => $data['student_id'] ?? ($data['Student ID'] ?? ''),
                    'email' => $data['email'] ?? ($data['Email'] ?? ''),
                    'course' => $data['course'] ?? ($data['Course'] ?? ''),
                    'year' => $data['year'] ?? ($data['Year'] ?? ''),
                    'password' => Hash::make($password),
                    'role' => 'voter',
                    'voter_id' => $voterId,
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Row " . ($imported + 2) . ": " . $e->getMessage();
            }
        }

        fclose($handle);

        if (request()->ajax()) {
            return response()->json(['message' => "$imported voters imported successfully.", 'redirect' => route('admin.voters.index')]);
        }
        return redirect()->route('admin.voters.index')
            ->with('success', "$imported voters imported successfully.")
            ->with('errors', $errors);
    }

    public function resetPassword($voter)
    {
        $password = Str::random(10);
        DB::table('users')->where('id', $voter->id)->update(['password' => Hash::make($password)]);

        $msg = "Password reset for {$voter->name}. New password: $password";
        if (request()->ajax()) {
            return response()->json(['message' => $msg, 'redirect' => route('admin.voters.index')]);
        }
        return redirect()->route('admin.voters.index')
            ->with('success', $msg);
    }

    public function edit($voter)
    {
        return view('admin.voters.edit', compact('voter'));
    }

    public function update(Request $request, $voter)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'student_id' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'course' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'string', 'max:255'],
        ]);

        DB::table('users')->where('id', $voter->id)->update($data);

        if (request()->ajax()) {
            return response()->json(['message' => "Voter {$voter->name} updated successfully.", 'redirect' => route('admin.voters.index')]);
        }
        return redirect()->route('admin.voters.index')
            ->with('success', "Voter {$voter->name} updated successfully.");
    }

    public function destroy($voter)
    {
        DB::table('users')->where('id', $voter->id)->delete();
        if (request()->ajax()) {
            return response()->json(['message' => 'Voter removed successfully.', 'reload' => true]);
        }
        return redirect()->route('admin.voters.index')->with('success', 'Voter removed successfully.');
    }
}
