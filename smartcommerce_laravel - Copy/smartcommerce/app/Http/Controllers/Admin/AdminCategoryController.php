<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminCategoryController extends AdminController
{
    public function index()
    {
        return $this->page('admin.categories.index', [
            'categories' => Category::withCount(['products', 'activeProducts'])->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        $data['slug'] = Category::generateSlug($data['name']);
        Category::create($data);

        return response()->json($this->savedData('Category added.'));
    }

    public function edit(Category $category)
    {
        return $this->page('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['name'] !== $category->name) {
            $data['slug'] = Category::generateSlug($data['name'], $category->id);
        }

        $category->update($data);

        return response()->json($this->savedData('Category updated.', 'admin.categories'));
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json($this->savedData('Category removed. Its products were kept and are now uncategorised.'));
    }
}
