<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\CategoryCareer;
use App\Support\Slug;
use Illuminate\Http\Request;

class CategoryCareerController extends Controller
{
    public function index()
    {
        $categories = CategoryCareer::withCount('careers')->latest()->paginate(10);
        return view('staff.kategori-karir.index', compact('categories'));
    }

    public function create()
    {
        return view('staff.kategori-karir.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:category_careers,name',
            'status' => 'required|in:Active,Not-Active',
        ]);

        CategoryCareer::create([
            'name' => $request->name,
            'slug' => Slug::unique(CategoryCareer::class, $request->name),
            'status' => $request->status,
        ]);

        return redirect()->route('staff.kategori-karir.index')->with('success', 'Kategori karir berhasil ditambahkan.');
    }

    public function edit(CategoryCareer $kategori_karir)
    {
        return view('staff.kategori-karir.edit', compact('kategori_karir'));
    }

    public function update(Request $request, CategoryCareer $kategori_karir)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:category_careers,name,' . $kategori_karir->id,
            'status' => 'required|in:Active,Not-Active',
        ]);

        $kategori_karir->update([
            'name' => $request->name,
            'slug' => Slug::unique(CategoryCareer::class, $request->name, $kategori_karir->id),
            'status' => $request->status,
        ]);

        return redirect()->route('staff.kategori-karir.index')->with('success', 'Kategori karir berhasil diperbarui.');
    }

    public function destroy(CategoryCareer $kategori_karir)
    {
        if ($kategori_karir->careers()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki lowongan terkait.');
        }

        $kategori_karir->delete();

        return redirect()->route('staff.kategori-karir.index')->with('success', 'Kategori karir berhasil dihapus.');
    }
}
