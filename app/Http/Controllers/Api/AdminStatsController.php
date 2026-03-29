<?php

namespace App\Http\Controllers\Api;

use App\Contracts\StatsServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class AdminStatsController extends Controller
{
    public function __construct(private readonly StatsServiceInterface $statsService)
    {
    }

    public function __invoke(): JsonResponse
    {
        return response()->json($this->statsService->getStats());
    }
}
