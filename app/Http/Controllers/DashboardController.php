<?php

namespace App\Http\Controllers;

use App\Contracts\WorkshopServiceInterface;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __construct(private readonly WorkshopServiceInterface $workshopService)
    {
    }

    public function index(Request $request)
    {
        $workshops = $this->workshopService->getWorkshopsForDashboard($request->user());

        return Inertia::render('Dashboard', [
            'workshops' => $workshops,
        ]);
    }
}
