<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboardService)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $data = $this->dashboardService->getDashboardData();

        return response()->json(['data' => $data]);
    }
}
