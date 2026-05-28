<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Admin User',
            'email' => 'admin@votepro.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'voter_id' => null,
        ]);

        $voters = [
            ['name' => 'Alice', 'lastname' => 'Johnson',    'email' => 'alice@example.com',    'course' => 'BSIT', 'year' => '3rd Year'],
            ['name' => 'Bob',   'lastname' => 'Smith',      'email' => 'bob@example.com',      'course' => 'BSCS', 'year' => '2nd Year'],
            ['name' => 'Carol', 'lastname' => 'Williams',   'email' => 'carol@example.com',    'course' => 'BSBA', 'year' => '4th Year'],
            ['name' => 'David', 'lastname' => 'Brown',      'email' => 'david@example.com',    'course' => 'BSIT', 'year' => '1st Year'],
            ['name' => 'Eve',   'lastname' => 'Davis',      'email' => 'eve@example.com',      'course' => 'BSCS', 'year' => '3rd Year'],
        ];

        foreach ($voters as $voter) {
            DB::table('users')->insert([
                'name' => $voter['name'],
                'lastname' => $voter['lastname'],
                'email' => $voter['email'],
                'course' => $voter['course'],
                'year' => $voter['year'],
                'password' => Hash::make('password'),
                'role' => 'voter',
                'voter_id' => strtoupper(Str::random(8)),
            ]);
        }

        $now = Carbon::now();
        $electionId = DB::table('elections')->insertGetId([
            'title' => 'Presidential Election 2026',
            'description' => 'Vote for the next president. This is a demo election to showcase the voting platform capabilities.',
            'start_date' => $now->copy()->subDays(1),
            'end_date' => $now->copy()->addDays(6),
            'status' => 'active',
            'is_public_results' => true,
        ]);

        $candidates = [
            ['name' => 'Jane Foster', 'party' => 'Siklab', 'position' => 'President', 'bio' => 'Student leader with a vision for inclusive campus governance.'],
            ['name' => 'John Marcus', 'party' => 'Alab', 'position' => 'President', 'bio' => 'Passionate advocate for academic excellence and student welfare.'],
            ['name' => 'Sarah Chen', 'party' => 'Siklab', 'position' => 'Vice President', 'bio' => 'Experienced organizer dedicated to transparent leadership.'],
            ['name' => 'Mike Rivera', 'party' => 'Alab', 'position' => 'Vice President', 'bio' => 'Committed to bridging the gap between students and administration.'],
            ['name' => 'Lisa Park', 'party' => 'Siklab', 'position' => 'Secretary', 'bio' => 'Detail-oriented with a passion for efficient governance.'],
            ['name' => 'Tom Bradley', 'party' => 'Alab', 'position' => 'Treasurer', 'bio' => 'Finance-savvy student committed to transparent fund management.'],
            ['name' => 'Nina Santos', 'party' => 'Siklab', 'position' => 'Auditor', 'bio' => 'Keen eye for accountability and proper resource utilization.'],
        ];

        foreach ($candidates as $candidate) {
            DB::table('candidates')->insert([
                'election_id' => $electionId,
                'position' => $candidate['position'],
                'name' => $candidate['name'],
                'party' => $candidate['party'],
                'bio' => $candidate['bio'],
                'photo_path' => null,
                'vote_count' => 0,
            ]);
        }

        foreach ($candidates as $candidate) {
            DB::table('candidates')->insert([
                'election_id' => $electionId,
                'position' => $candidate['position'],
                'name' => $candidate['name'],
                'party' => $candidate['party'],
                'bio' => $candidate['bio'],
                'photo_path' => null,
                'vote_count' => 0,
            ]);
        }
    }
}
