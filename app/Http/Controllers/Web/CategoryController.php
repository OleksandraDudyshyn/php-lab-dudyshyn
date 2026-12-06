<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $categories =$this->categoryService->getAllWithCounts();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'data' => $categories], 200);
        }

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $this->categoryService->create($request->validated());

        return redirect()->route('categories.index')->with('success', 'Категорію успішно створено!');
    }

    public function show(Category $category): JsonResponse
    {
        $category->load('medicines:id,category_id,name,price');

        return response()->json(['status' => 'success', 'data' => $category], 200);
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category$category): RedirectResponse
    {
        $this->categoryService->update($category,$request->validated());

        return redirect()->route('categories.index')->with('success', 'Категорію успішно оновлено!');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->categoryService->delete($category);

        return redirect()->route('categories.index')->with('success', 'Категорію успішно видалено!');
    }
}