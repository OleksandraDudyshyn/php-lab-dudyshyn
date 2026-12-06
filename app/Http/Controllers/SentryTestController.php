<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use RuntimeException;

class SentryTestController extends Controller
{
    public function __invoke(): JsonResponse
    {
        if (app()->isLocal()) {
            throw new RuntimeException('Тестовий виняток для перевірки інтеграції Sentry (ЛР №9)');
        }

        return response()->json(['status' => 'disabled_outside_local'], 403);
    }
}