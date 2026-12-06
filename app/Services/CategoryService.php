<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    public function getAllWithMedicineCount(): Collection
    {
        return Category::withCount('medicines')->orderByDesc('id')->get();
    }

    public function loadWithMedicines(Category $category): Category
    {
        return $category->load('medicines:id,category_id,name,price');
    }

    public function createCategory(array $data): Category
    {
        return Category::create($data);
    }

    public function updateCategory(Category $category, array $data): Category
    {
        $category->update($data);

        return $category;
    }

    public function deleteCategory(Category $category): void
    {
        $category->delete();
    }
}
