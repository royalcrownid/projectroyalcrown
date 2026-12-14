<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\CountPipe;
use Illuminate\Http\Request;

class CountPipeController extends Controller
{
    public function index()
    {
        $counts = CountPipe::latest()->paginate(10);
        return view('staff.count-pipe.index', compact('counts'));
    }

    public function create()
    {
        return view('staff.count-pipe.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'total' => 'required|integer|min:0',
        ]);

        CountPipe::create([
            'total' => $request->total,
        ]);

        return redirect()->route('staff.count_pipe.index')->with('success', 'Data count berhasil ditambahkan.');
    }

    public function edit(CountPipe $countPipe)
    {
        return view('staff.count-pipe.edit', compact('countPipe'));
    }

    public function update(Request $request, CountPipe $countPipe)
    {
        $request->validate([
            'total' => 'required|integer|min:0',
        ]);

        $countPipe->update([
            'total' => $request->total,
        ]);

        return redirect()->route('staff.count_pipe.index')->with('success', 'Data count berhasil diperbarui.');
    }

    public function destroy(CountPipe $countPipe)
    {
        $countPipe->delete();
        return redirect()->route('staff.count_pipe.index')->with('success', 'Data count berhasil dihapus.');
    }
}
