<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\DataProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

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
            'image' => 'required|string',
            'type' => 'required|in:Pipe,Profile,System',
            'colour' => 'required|string|max:255',
            'product_detail' => 'required|string',
            'status' => 'required|in:Active,Not-Active',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|string',
        ]);

        $imagePath = $request->image;
        $gallery = $request->gallery ?? [];

        DataProduct::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'image_path' => $imagePath,
            'type' => $request->type,
            'model' => $request->model,
            'material' => $request->material,
            'purpose' => $request->purpose,
            'colour' => $request->colour,
            'product_detail' => $request->product_detail,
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
            'image' => 'nullable|string',
            'type' => 'required|in:Pipe,Profile,System',
            'colour' => 'required|string|max:255',
            'product_detail' => 'required|string',
            'status' => 'required|in:Active,Not-Active',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|string',
        ]);

        $imagePath = $request->image;
        if ($imagePath != $produk->image_path) {
            if ($produk->image_path && !str_starts_with($produk->image_path, 'http') && File::exists(public_path($produk->image_path))) {
                File::delete(public_path($produk->image_path));
            }
        }

        $gallery = $request->gallery ?? [];

        $produk->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . $produk->id,
            'image_path' => $imagePath,
            'type' => $request->type,
            'model' => $request->model,
            'material' => $request->material,
            'purpose' => $request->purpose,
            'colour' => $request->colour,
            'product_detail' => $request->product_detail,
            'is_front' => $request->has('is_front'),
            'status' => $request->status,
            'image_gallery' => $gallery,
        ]);

        return redirect()->route('staff.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(DataProduct $produk)
    {
        if ($produk->image_path && !str_starts_with($produk->image_path, 'http') && File::exists(public_path($produk->image_path))) {
            File::delete(public_path($produk->image_path));
        }
        if ($produk->image_gallery) {
            foreach ($produk->image_gallery as $file) {
                if ($file && !str_starts_with($file, 'http') && File::exists(public_path($file))) {
                    File::delete(public_path($file));
                }
            }
        }
        $produk->delete();

        return redirect()->route('staff.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
