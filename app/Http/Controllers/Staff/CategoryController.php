<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Slug;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('staff.blog.category.index', compact('categories'));
    }

    public function create()
    {
        return view('staff.blog.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:Active,Not-Active',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Slug::unique(Category::class, $request->name),
            'status' => $request->status,
        ]);

        return redirect()->route('staff.blog.category.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('staff.blog.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:Active,Not-Active',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Slug::unique(Category::class, $request->name, $category->id),
            'status' => $request->status,
        ]);

        return redirect()->route('staff.blog.category.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->posts()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki artikel terkait.');
        }

        $category->delete();
        return redirect()->route('staff.blog.category.index')->with('success', 'Category deleted successfully.');
    }
}
