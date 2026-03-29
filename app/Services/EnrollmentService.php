<?php

namespace App\Services;

use App\Contracts\EnrollmentServiceInterface;
use App\Events\EnrollmentChanged;
use App\Models\Workshop;
use App\Models\User;
use Exception;

class EnrollmentService implements EnrollmentServiceInterface
{
    public function enrollUser(Workshop $workshop, User $user): void
    {
        // Controllo Ubiquità
        $overlapping = $user->workshops()
            ->where('workshops.id', '!=', $workshop->id)
            ->where(function ($query) use ($workshop) {
                // Sovrapposizione temporale: Inizio A < Fine B AND Fine A > Inizio B
                $query->where('scheduled_at', '<', $workshop->ends_at)
                      ->where('ends_at', '>', $workshop->scheduled_at);
            })->exists();

        if ($overlapping) {
            throw new Exception("Non puoi iscriverti perché si sovrappone temporalmente a un altro workshop a cui partecipi.");
        }

        if ($workshop->users()->where('user_id', $user->id)->exists()) {
            throw new Exception("Sei già registrato a questo workshop.");
        }

        // Conteggio effettivo dei soli iscritti confermati
        $enrolledCount = $workshop->users()->wherePivot('status', 'enrolled')->count();
        $status = ($enrolledCount >= $workshop->capacity) ? 'waitlisted' : 'enrolled';

        $workshop->users()->attach($user->id, ['status' => $status]);

        EnrollmentChanged::dispatch($workshop->fresh());
    }

    public function unenrollUser(Workshop $workshop, User $user): void
    {
        $pivot = $workshop->users()->where('user_id', $user->id)->first()?->pivot;
        
        if (!$pivot) return;
        
        $wasEnrolled = $pivot->status === 'enrolled';
        
        $workshop->users()->detach($user->id);

        // Se era un iscritto ufficiale, promuoviamo il primo in lista d'attesa
        if ($wasEnrolled) {
            $nextUser = $workshop->users()
                ->wherePivot('status', 'waitlisted')
                ->orderBy('workshop_user.created_at', 'asc')
                ->first();

            if ($nextUser) {
                $workshop->users()->updateExistingPivot($nextUser->id, ['status' => 'enrolled']);
            }
        }

        EnrollmentChanged::dispatch($workshop->fresh());
    }
}
