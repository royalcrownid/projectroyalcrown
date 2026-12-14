@extends('layouts.staff')

@section('title', 'Tambah Count Pipe')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-2">
        <a href="{{ route('staff.count_pipe.index') }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-400 hover:text-royal-blue transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Input Data Count Pipe Baru</h1>
    </div>

    <form action="{{ route('staff.count_pipe.store') }}" method="POST" class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        @csrf
        <div class="p-6 space-y-6">
            <div>
                <label for="total" class="block text-sm font-semibold text-gray-700 mb-1">Total Bottle Reflected (Number only)</label>
                <div class="relative">
                    <i data-lucide="hash" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                    <input type="number" name="total" id="total" required class="w-full bg-gray-50 border border-gray-200 rounded-lg pl-10 pr-4 py-2.5 focus:bg-white focus:outline-none focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue transition-all" placeholder="Contoh: 5000000">
                </div>
                <p class="text-xs text-gray-400 mt-2 italic">Ini adalah angka total botol plastik yang dialihkan dari TPA. Angka ini akan dijumlahkan (`SUM`) untuk counter beranda jika Anda memiliki lebih dari satu entry.</p>
                @error('total') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end">
            <button type="submit" class="flex items-center gap-2 px-6 py-2 bg-royal-blue text-white font-bold rounded-lg hover:bg-royal-blue/90 transition-all shadow-md">
                <i data-lucide="save" class="w-4 h-4"></i>
                Simpan Data
            </button>
        </div>
    </form>
</div>
@endsection
