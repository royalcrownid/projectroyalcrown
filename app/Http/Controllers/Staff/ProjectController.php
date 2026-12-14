<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Rules\SafeFilePath;
use App\Support\SafePath;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->paginate(10);
        return view('staff.project.index', compact('projects'));
    }

    public function create()
    {
        return view('staff.project.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => ['nullable', 'string', new SafeFilePath()],
            'status' => 'required|in:Active,Not-Active',
        ]);

        $imagePath = $request->image;

        Project::create([
            'name' => $request->name,
            'image_path' => $imagePath,
            'is_front' => $request->has('is_front'),
            'status' => $request->status,
        ]);

        return redirect()->route('staff.project.index')->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function edit(Project $project)
    {
        return view('staff.project.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => ['nullable', 'string', new SafeFilePath()],
            'status' => 'required|in:Active,Not-Active',
        ]);

        $imagePath = $request->image;
        if ($imagePath != $project->image_path) {
            SafePath::deletePublicFile($project->image_path);
        }

        $project->update([
            'name' => $request->name,
            'image_path' => $imagePath,
            'is_front' => $request->has('is_front'),
            'status' => $request->status,
        ]);

        return redirect()->route('staff.project.index')->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        SafePath::deletePublicFile($project->image_path);
        $project->delete();

        return redirect()->route('staff.project.index')->with('success', 'Proyek berhasil dihapus.');
    }
}
