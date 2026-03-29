<?php

namespace App\Console\Commands;

use App\Mail\WorkshopReminderMail;
use App\Models\Workshop;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendWorkshopReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'academy:remind';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Invia un promemoria via email agli iscritti dei workshop programmati per domani';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tomorrow = Carbon::tomorrow();

        /** @var \Illuminate\Database\Eloquent\Collection<int, Workshop> $workshops */
        $workshops = Workshop::whereDate('scheduled_at', $tomorrow)
            ->with(['users' => function ($query) {
                $query->wherePivot('status', 'enrolled');
            }])
            ->get();

        if ($workshops->isEmpty()) {
            $this->info("Nessun workshop programmato per domani ({$tomorrow->format('d/m/Y')}).");
            return;
        }

        $sentCount = 0;

        foreach ($workshops as $workshop) {
            foreach ($workshop->users as $user) {
                Mail::to($user->email)->send(new WorkshopReminderMail($workshop));
                $sentCount++;
            }
        }

        $this->info("Completato! Inviati {$sentCount} promemoria per i workshop di domani.");
    }
}
