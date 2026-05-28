<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function createStudent(): View
    {
        return view('auth.register-student');
    }

    public function storeStudent(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'course' => ['required', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $id = DB::table('users')->insertGetId([
            'name' => $request->name,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'course' => $request->course,
            'year' => $request->year,
            'password' => Hash::make($request->password),
            'role' => 'voter',
            'voter_id' => strtoupper(Str::random(8)),
        ]);

        $user = new User();
        $user->id = $id;
        $user->name = $request->name;
        $user->lastname = $request->lastname;
        $user->email = $request->email;
        $user->role = 'voter';
        $user->exists = true;

        event(new Registered($user));
        Auth::login($user);

        if ($request->ajax()) {
            return response()->json(['message' => 'Registration successful! Welcome to VotePro.', 'redirect' => route('voter.dashboard')]);
        }
        return redirect()->route('voter.dashboard')->with('success', 'Registration successful! Welcome to VotePro.');
    }

    public function createAdmin(): View
    {
        return view('auth.register-admin');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $id = DB::table('users')->insertGetId([
            'name' => $request->email,
            'lastname' => '',
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        $user = new User();
        $user->id = $id;
        $user->name = $request->email;
        $user->email = $request->email;
        $user->role = 'admin';
        $user->exists = true;

        event(new Registered($user));
        Auth::login($user);

        if ($request->ajax()) {
            return response()->json(['message' => 'Admin registration successful!', 'redirect' => route('admin.dashboard')]);
        }
        return redirect()->route('admin.dashboard')->with('success', 'Admin registration successful!');
    }
}
