<?php

namespace App\Services;

use App\Models\Election;
use Illuminate\Support\Facades\DB;

class VoteService
{
    public function castVotes(int $userId, int $electionId, array $votes, ?string $ipAddress = null): array
    {
        return DB::transaction(function () use ($userId, $electionId, $votes, $ipAddress) {
            $election = DB::table('elections')->find($electionId);

            if (!$election || !Election::isActive($election)) {
                throw new \RuntimeException('This election is not currently active.');
            }

            $created = [];

            foreach ($votes as $voteData) {
                $candidateId = $voteData['candidate_id'];
                $position = $voteData['position'] ?? null;

                $existing = DB::table('votes')
                    ->where('user_id', $userId)
                    ->where('election_id', $electionId)
                    ->where('position', $position)
                    ->exists();

                if ($existing) {
                    throw new \RuntimeException("You have already voted for the {$position} position.");
                }

                $candidate = DB::table('candidates')
                    ->where('id', $candidateId)
                    ->where('election_id', $electionId)
                    ->first();

                if (!$candidate) {
                    throw new \RuntimeException("Candidate not found for the {$position} position.");
                }

                DB::table('votes')->insert([
                    'user_id' => $userId,
                    'election_id' => $electionId,
                    'candidate_id' => $candidate->id,
                    'position' => $position,
                    'ip_address' => $ipAddress,
                ]);

                DB::table('candidates')
                    ->where('id', $candidate->id)
                    ->increment('vote_count');

                $created[] = (object) [
                    'user_id' => $userId,
                    'election_id' => $electionId,
                    'candidate_id' => $candidate->id,
                    'position' => $position,
                ];
            }

            return $created;
        });
    }

    public function hasVoted(int $userId, int $electionId, ?string $position = null): bool
    {
        $query = DB::table('votes')->where('user_id', $userId)->where('election_id', $electionId);
        if ($position) {
            $query->where('position', $position);
        }
        return $query->exists();
    }

    public function hasCompletedVoting(int $userId, int $electionId, array $positions): bool
    {
        $votedPositions = DB::table('votes')
            ->where('user_id', $userId)
            ->where('election_id', $electionId)
            ->whereIn('position', $positions)
            ->pluck('position')
            ->toArray();

        return empty(array_diff($positions, $votedPositions));
    }
}
