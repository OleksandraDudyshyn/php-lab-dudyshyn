<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => Category::withCount('medicines')->get(),
        ], 200);
    }

    public function show(Category $category): JsonResponse
    {
        $category->load('medicines:id,category_id,name,price');

        return response()->json(['status' => 'success', 'data' => $category], 200);
    }
}
