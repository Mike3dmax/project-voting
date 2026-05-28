<?php

namespace App\Models;

use Carbon\Carbon;

class Election
{
    public static function computeStatus($election): string
    {
        $end = Carbon::parse($election->end_date);
        $start = Carbon::parse($election->start_date);
        if ($end->isPast()) return 'closed';
        if (!$start->isFuture()) return 'active';
        return 'draft';
    }

    public static function isActive($election): bool
    {
        $start = Carbon::parse($election->start_date);
        $end = Carbon::parse($election->end_date);
        return !$start->isFuture() && $end->isFuture();
    }

    public static function isClosed($election): bool
    {
        return Carbon::parse($election->end_date)->isPast();
    }

    public static function enrich($election)
    {
        if (!$election) return null;
        $election->start_date = Carbon::parse($election->start_date);
        $election->end_date = Carbon::parse($election->end_date);
        $election->is_active = static::isActive($election);
        $election->is_closed = static::isClosed($election);
        $election->status = $election->is_closed ? 'closed' : ($election->is_active ? 'active' : 'draft');
        return $election;
    }

    public static function enrichCollection($elections)
    {
        return $elections->map(fn($e) => static::enrich($e));
    }
}
