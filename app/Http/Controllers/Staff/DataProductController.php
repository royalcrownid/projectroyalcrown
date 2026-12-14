<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\DataProduct;
use App\Rules\SafeFilePath;
use App\Support\HtmlSanitizer;
use App\Support\SafePath;
use App\Support\Slug;
use Illuminate\Http\Request;

class DataProductController extends Controller
{
    public function index()
    {
        $products = DataProduct::latest()->paginate(10);
        return view('staff.produk.index', compact('products'));
    }

    public function create()
    {
        return view('staff.produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => ['required', 'string', new SafeFilePath()],
            'type' => 'required|in:Pipe,Profile,System',
            'colour' => 'required|string|max:255',
            'product_detail' => 'required|string',
            'status' => 'required|in:Active,Not-Active',
            'gallery' => 'nullable|array',
            'gallery.*' => ['nullable', 'string', new SafeFilePath()],
        ]);

        $imagePath = $request->image;
        $gallery = $request->gallery ?? [];

        DataProduct::create([
            'name' => $request->name,
            'slug' => Slug::unique(DataProduct::class, $request->name),
            'image_path' => $imagePath,
            'type' => $request->type,
            'model' => $request->model,
            'material' => $request->material,
            'purpose' => $request->purpose,
            'colour' => $request->colour,
            'product_detail' => HtmlSanitizer::clean($request->product_detail),
            'is_front' => $request->has('is_front'),
            'status' => $request->status,
            'image_gallery' => $gallery,
        ]);

        return redirect()->route('staff.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(DataProduct $produk)
    {
        return view('staff.produk.edit', compact('produk'));
    }

    public function update(Request $request, DataProduct $produk)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => ['nullable', 'string', new SafeFilePath()],
            'type' => 'required|in:Pipe,Profile,System',
            'colour' => 'required|string|max:255',
            'product_detail' => 'required|string',
            'status' => 'required|in:Active,Not-Active',
            'gallery' => 'nullable|array',
            'gallery.*' => ['nullable', 'string', new SafeFilePath()],
        ]);

        // Keep the existing image when the update form leaves it empty.
        $imagePath = $request->filled('image') ? $request->image : $produk->image_path;

        if ($imagePath != $produk->image_path) {
            SafePath::deletePublicFile($produk->image_path);
        }

        $gallery = $request->gallery ?? [];

        $produk->update([
            'name' => $request->name,
            'slug' => Slug::unique(DataProduct::class, $request->name, $produk->id),
            'image_path' => $imagePath,
            'type' => $request->type,
            'model' => $request->model,
            'material' => $request->material,
            'purpose' => $request->purpose,
            'colour' => $request->colour,
            'product_detail' => HtmlSanitizer::clean($request->product_detail),
            'is_front' => $request->has('is_front'),
            'status' => $request->status,
            'image_gallery' => $gallery,
        ]);

        return redirect()->route('staff.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(DataProduct $produk)
    {
        SafePath::deletePublicFile($produk->image_path);

        if ($produk->image_gallery) {
            foreach ($produk->image_gallery as $file) {
                SafePath::deletePublicFile($file);
            }
        }
        $produk->delete();

        return redirect()->route('staff.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
