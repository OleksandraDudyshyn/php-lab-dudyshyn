<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class SystemController extends Controller
{
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'OK',
            'service' => 'Electronic Pharmacy Sales System',
            'timestamp' => now(),
        ], 200);
    }
}
