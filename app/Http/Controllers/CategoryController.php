<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display categories
     */
    public function index()
    {
        $categories = Category::withCount('books')
            ->latest('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Create category
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store category
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories,name',
            'description' => 'nullable|string',
            'color' => 'required|string|regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
            'icon' => 'nullable|string',
        ]);

        Category::create($validated);
        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    /**
     * Display category details and books
     */
    public function show(Category $category)
    {
        $category->loadCount('books');
        $books = $category->books()
            ->with(['author', 'location', 'copies'])
            ->latest()
            ->paginate(12);

        return view('admin.categories.show', compact('category', 'books'));
    }

    /**
     * Edit category
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update category
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'color' => 'required|string|regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
            'icon' => 'nullable|string',
        ]);

        $category->update($validated);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    /**
     * Delete category
     */
    public function destroy(Request $request, Category $category)
    {
        $newCategoryId = $request->get('reassign_to');

        if ($newCategoryId) {
            $category->books()->update(['category_id' => $newCategoryId]);
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }

    /**
     * Reorder categories
     */
    public function reorder(Request $request)
    {
        $order = $request->get('order', []);

        foreach ($order as $position => $id) {
            Category::find($id)->update(['position' => $position]);
        }

        return response()->json(['success' => true]);
    }
}
