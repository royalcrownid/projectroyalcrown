<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\CareerPost;
use App\Models\CategoryCareer;
use App\Rules\SafeFilePath;
use App\Support\SafePath;
use App\Support\Slug;
use Illuminate\Http\Request;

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
            'banner_image' => ['nullable', 'string', new SafeFilePath()],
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
            'slug' => Slug::unique(CareerPost::class, $request->name),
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
            'banner_image' => ['nullable', 'string', new SafeFilePath()],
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
            'slug' => Slug::unique(CareerPost::class, $request->name, $karir->id),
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
            SafePath::deletePublicFile($karir->banner_image);
        }

        $karir->update($data);

        return redirect()->route('staff.karir.index')->with('success', 'Karir berhasil diperbarui.');
    }

    public function destroy(CareerPost $karir)
    {
        SafePath::deletePublicFile($karir->banner_image);
        $karir->delete();

        return redirect()->route('staff.karir.index')->with('success', 'Karir berhasil dihapus.');
    }
}
