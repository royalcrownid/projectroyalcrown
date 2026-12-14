<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\CareerPost;
use App\Models\CategoryCareer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class CareerPostController extends Controller
{
    public function index()
    {
        $careers = CareerPost::with('categoryCareer')->latest()->paginate(10);
        return view('staff.karir.index', compact('careers'));
    }

    public function create()
    {
        $categories = CategoryCareer::where('status', 'Active')->get();
        return view('staff.karir.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'id_category_career' => 'required|exists:category_careers,id',
            'banner_image' => 'nullable|string',
            'description' => 'required',
            'location' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'salary' => 'nullable|string|max:255',
            'responsibilities' => 'nullable',
            'requirements' => 'nullable',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:50',
            'expired' => 'nullable|date',
            'status' => 'required|in:Active,Not-Active',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'id_category_career' => $request->id_category_career,
            'decs' => [
                'description' => $request->description,
                'location' => $request->location,
                'type' => $request->type,
                'salary' => $request->salary,
                'responsibilities' => $request->responsibilities,
                'requirements' => $request->requirements,
            ],
            'contact' => [
                'email' => $request->contact_email,
                'phone' => $request->contact_phone,
            ],
            'expired' => $request->expired,
            'status' => $request->status,
            'banner_image' => $request->banner_image,
        ];

        CareerPost::create($data);

        return redirect()->route('staff.karir.index')->with('success', 'Karir berhasil ditambahkan.');
    }

    public function edit(CareerPost $karir)
    {
        $categories = CategoryCareer::where('status', 'Active')->get();
        return view('staff.karir.edit', compact('karir', 'categories'));
    }

    public function update(Request $request, CareerPost $karir)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'id_category_career' => 'required|exists:category_careers,id',
            'banner_image' => 'nullable|string',
            'description' => 'required',
            'location' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'salary' => 'nullable|string|max:255',
            'responsibilities' => 'nullable',
            'requirements' => 'nullable',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:50',
            'expired' => 'nullable|date',
            'status' => 'required|in:Active,Not-Active',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'id_category_career' => $request->id_category_career,
            'decs' => [
                'description' => $request->description,
                'location' => $request->location,
                'type' => $request->type,
                'salary' => $request->salary,
                'responsibilities' => $request->responsibilities,
                'requirements' => $request->requirements,
            ],
            'contact' => [
                'email' => $request->contact_email,
                'phone' => $request->contact_phone,
            ],
            'expired' => $request->expired,
            'status' => $request->status,
            'banner_image' => $request->banner_image,
        ];

        // Delete old local image if it was replaced and was local
        if ($request->banner_image != $karir->banner_image) {
            if ($karir->banner_image && !str_starts_with($karir->banner_image, 'http') && File::exists(public_path($karir->banner_image))) {
                File::delete(public_path($karir->banner_image));
            }
        }

        $karir->update($data);

        return redirect()->route('staff.karir.index')->with('success', 'Karir berhasil diperbarui.');
    }

    public function destroy(CareerPost $karir)
    {
        if ($karir->banner_image && !str_starts_with($karir->banner_image, 'http') && File::exists(public_path($karir->banner_image))) {
            File::delete(public_path($karir->banner_image));
        }
        $karir->delete();

        return redirect()->route('staff.karir.index')->with('success', 'Karir berhasil dihapus.');
    }
}
