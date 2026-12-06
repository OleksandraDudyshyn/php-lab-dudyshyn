<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class HealthCheckController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'status' => 'OK',
            'service' => 'Electronic Pharmacy Sales System',
            'timestamp' => now()->toISOString(),
        ], 200);
    }
}
