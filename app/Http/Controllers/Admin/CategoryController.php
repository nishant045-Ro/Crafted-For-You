<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;

class CategoryController extends AdminController
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('products')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.categories.create', ['category' => new Category(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = Category::create($this->payload($request));

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category "'.$category->name.'" was created.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', [
            'category' => $category,
            'productsCount' => $category->products()->count(),
        ]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($this->payload($request));

        return $this->done('Category "'.$category->name.'" was updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->products()->count();

        if ($count > 0) {
            return $this->failed('Move or delete the '.$count.' product(s) in this category first.');
        }

        $category->delete();

        return $this->done('Category "'.$category->name.'" was deleted.');
    }

    public function toggle(Category $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);

        return $this->done($category->name.' is now '.($category->is_active ? 'active.' : 'hidden.'));
    }

    private function payload(CategoryRequest $request): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
