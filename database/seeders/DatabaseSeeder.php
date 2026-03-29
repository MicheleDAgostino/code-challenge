<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Workshop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Creazione dell'Amministratore
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Creazione di un Dipendente
        User::firstOrCreate(
            ['email' => 'employee@example.com'],
            [
                'name' => 'Employee User',
                'password' => Hash::make('password'),
                'role' => 'employee',
            ]
        );

        // Creazione Workshop Demo
        Workshop::firstOrCreate(
            ['title' => 'Introduzione a Laravel 11'],
            [
                'description' => 'Un workshop per imparare le basi di Laravel 11 e la sua nuova architettura.',
                'scheduled_at' => Carbon::now()->addDays(2)->setHour(10)->setMinute(0),
                'ends_at' => Carbon::now()->addDays(2)->setHour(12)->setMinute(0),
                'capacity' => 10,
            ]
        );

        Workshop::firstOrCreate(
            ['title' => 'Vue.js e Inertia.js Avanzato'],
            [
                'description' => 'Scopri come creare SPA fluide senza API esterne.',
                'scheduled_at' => Carbon::now()->addDays(5)->setHour(14)->setMinute(30),
                'ends_at' => Carbon::now()->addDays(5)->setHour(17)->setMinute(30),
                'capacity' => 20,
            ]
        );

        Workshop::firstOrCreate(
            ['title' => 'Workshop Esaurito Demo'],
            [
                'description' => 'Questo workshop ha solo 1 posto ed è già occupato per testare i limiti.',
                'scheduled_at' => Carbon::now()->addDays(7)->setHour(9)->setMinute(0),
                'ends_at' => Carbon::now()->addDays(7)->setHour(11)->setMinute(0),
                'capacity' => 1,
            ]
        );

        // Occupare il posto del Workshop Demo Esaurito
        $fullWorkshop = Workshop::where('capacity', 1)->first();
        if ($fullWorkshop && $fullWorkshop->users()->count() === 0) {
            $admin = User::where('role', 'admin')->first();
            $fullWorkshop->users()->attach($admin);
        }
    }
}
