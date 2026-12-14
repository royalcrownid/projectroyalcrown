<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\SertifikasiPipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SertifikasiPipeController extends Controller
{
    public function index()
    {
        $sertifikasi = SertifikasiPipe::latest()->paginate(10);
        return view('staff.sertifikasi.index', compact('sertifikasi'));
    }

    public function create()
    {
        return view('staff.sertifikasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|string',
        ]);

        SertifikasiPipe::create([
            'name' => $request->name,
            'icon_path' => $request->icon,
        ]);

        return redirect()->route('staff.sertifikasi.index')->with('success', 'Sertifikasi berhasil ditambahkan.');
    }

    public function edit(SertifikasiPipe $sertifikasi)
    {
        return view('staff.sertifikasi.edit', compact('sertifikasi'));
    }

    public function update(Request $request, SertifikasiPipe $sertifikasi)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|string',
        ]);

        $iconPath = $request->icon;
        if ($iconPath != $sertifikasi->icon_path) {
            if ($sertifikasi->icon_path && !in_array($sertifikasi->icon_path, ['leaf', 'recycle', 'factory', 'sprout', 'droplet']) && !str_starts_with($sertifikasi->icon_path, 'http')) {
                if (File::exists(public_path($sertifikasi->icon_path))) {
                    File::delete(public_path($sertifikasi->icon_path));
                }
            }
        }

        $sertifikasi->update([
            'name' => $request->name,
            'icon_path' => $iconPath,
        ]);

        return redirect()->route('staff.sertifikasi.index')->with('success', 'Sertifikasi berhasil diperbarui.');
    }

    public function destroy(SertifikasiPipe $sertifikasi)
    {
        if ($sertifikasi->icon_path && !in_array($sertifikasi->icon_path, ['leaf', 'recycle', 'factory', 'sprout', 'droplet']) && !str_starts_with($sertifikasi->icon_path, 'http')) {
            if (File::exists(public_path($sertifikasi->icon_path))) {
                File::delete(public_path($sertifikasi->icon_path));
            }
        }
        $sertifikasi->delete();

        return redirect()->route('staff.sertifikasi.index')->with('success', 'Sertifikasi berhasil dihapus.');
    }
}
