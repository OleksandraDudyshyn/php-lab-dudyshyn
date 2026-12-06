<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ActiveSubstance;
use Illuminate\Http\JsonResponse;

class ActiveSubstanceController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => ActiveSubstance::withCount('medicines')->get(),
        ], 200);
    }
}