<?php

namespace App\Policies;

use App\Models\Election;
use App\Models\User;

class VotePolicy
{
    public function cast(User $user, Election $election): bool
    {
        if ($user->isAdmin()) {
            return false;
        }

        if (!$election->isActive()) {
            return false;
        }

        return !$election->votes()->where('user_id', $user->id)->exists();
    }
}
