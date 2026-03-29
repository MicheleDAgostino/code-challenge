<?php

namespace App\Services;

use App\Contracts\WorkshopServiceInterface;
use App\Models\Workshop;
use App\Models\User;
use Illuminate\Support\Collection;

class WorkshopService implements WorkshopServiceInterface
{
    public function getWorkshopsForDashboard(User $user): Collection
    {
        return Workshop::withCount([
                'users as enrolled_count' => function ($query) {
                    $query->where('status', 'enrolled');
                },
                'users as waitlisted_count' => function ($query) {
                    $query->where('status', 'waitlisted');
                }
            ])
            ->orderBy('scheduled_at', 'asc')
            ->get()
            ->map(function (Workshop $workshop) use ($user) {
                $userPivot = $workshop->users()->where('user_id', $user->id)->first();
                $userStatus = $userPivot ? $userPivot->pivot->status : null;

                return [
                    'id' => $workshop->id,
                    'title' => $workshop->title,
                    'description' => $workshop->description,
                    'scheduled_at' => $workshop->scheduled_at->translatedFormat('d F Y, H:i'),
                    'ends_at' => $workshop->ends_at->translatedFormat('d F Y, H:i'),
                    'capacity' => $workshop->capacity,
                    'enrolled_count' => $workshop->enrolled_count,
                    'waitlisted_count' => $workshop->waitlisted_count,
                    'user_status' => $userStatus,
                ];
            });
    }

    public function getAllWorkshopsWithCount(): Collection
    {
        return Workshop::withCount([
            'users as enrolled_count' => function ($query) {
                $query->where('status', 'enrolled');
            },
            'users as waitlisted_count' => function ($query) {
                $query->where('status', 'waitlisted');
            }
        ])->latest()->get();
    }

    public function createWorkshop(array $data): Workshop
    {
        return Workshop::create($data);
    }

    public function updateWorkshop(Workshop $workshop, array $data): bool
    {
        return $workshop->update($data);
    }

    public function deleteWorkshop(Workshop $workshop): ?bool
    {
        return $workshop->delete();
    }
}
