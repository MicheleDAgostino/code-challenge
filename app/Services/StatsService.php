<?php

namespace App\Services;

use App\Contracts\StatsServiceInterface;
use App\Models\Workshop;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatsService implements StatsServiceInterface
{
    public function getStats(): array
    {
        $topWorkshops = Workshop::withCount([
            'users as enrolled_count' => fn($q) => $q->where('status', 'enrolled'),
            'users as waitlisted_count' => fn($q) => $q->where('status', 'waitlisted'),
        ])
        ->orderByDesc('enrolled_count')
        ->limit(5)
        ->get()
        ->map(fn($w) => [
            'id' => $w->id,
            'title' => $w->title,
            'enrolled_count' => (int) $w->enrolled_count,
            'waitlisted_count' => (int) $w->waitlisted_count,
            'capacity' => $w->capacity,
        ]);

        $mostPopular = $topWorkshops->first();

        $totalEnrolled = (int) DB::table('workshop_user')->where('status', 'enrolled')->count();
        $totalWaitlisted = (int) DB::table('workshop_user')->where('status', 'waitlisted')->count();
        $totalWorkshops = Workshop::count();
        $upcomingCount = Workshop::where('scheduled_at', '>', Carbon::now())->count();

        return [
            'total_workshops' => $totalWorkshops,
            'total_enrolled' => $totalEnrolled,
            'total_waitlisted' => $totalWaitlisted,
            'upcoming_count' => $upcomingCount,
            'most_popular' => $mostPopular,
            'top_workshops' => $topWorkshops,
        ];
    }
}
