<?php

namespace App\Http\Controllers;

use App\Contracts\StatsServiceInterface;
use Inertia\Inertia;

class AdminDashboardController extends Controller
{
    public function __construct(private readonly StatsServiceInterface $statsService)
    {
    }

    public function index()
    {
        return Inertia::render('Admin/Dashboard', [
            'initialStats' => $this->statsService->getStats(),
        ]);
    }
}
