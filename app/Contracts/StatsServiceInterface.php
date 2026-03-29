<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

interface StatsServiceInterface
{
    /**
     * Get aggregated statistics for the admin dashboard.
     *
     * @return array{
     *     total_workshops: int,
     *     total_enrolled: int,
     *     total_waitlisted: int,
     *     upcoming_count: int,
     *     most_popular: array|null,
     *     top_workshops: Collection
     * }
     */
    public function getStats(): array;
}
