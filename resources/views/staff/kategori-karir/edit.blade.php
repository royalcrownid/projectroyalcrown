@extends('layouts.staff')

@section('title', 'Edit Kategori Karir')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('staff.kategori-karir.index') }}" class="p-2 text-gray-500 hover:text-gray-700 bg-white border border-gray-200 rounded-lg transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Kategori Karir</h1>
            <p class="text-sm text-gray-500">Perbarui informasi kategori karir.</p>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <form action="{{ route('staff.kategori-karir.update', $kategori_karir->id) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-2">
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Kategori <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $kategori_karir->name) }}" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                @error('name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="status" class="block text-sm font-medium text-gray-700">Status <span class="text-red-500">*</span></label>
                <select name="status" id="status" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                    <option value="Active" {{ old('status', $kategori_karir->status) == 'Active' ? 'selected' : '' }}>Aktif</option>
                    <option value="Not-Active" {{ old('status', $kategori_karir->status) == 'Not-Active' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                @error('status') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="{{ route('staff.kategori-karir.index') }}" class="px-6 py-2 text-sm font-medium text-gray-600 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-royal-blue rounded-lg hover:bg-royal-blue/90 transition-all shadow-md">Perbarui Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection
