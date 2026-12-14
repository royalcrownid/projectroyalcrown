@extends('layouts.staff')

@section('title', 'Manajemen Sertifikasi')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Sertifikasi</h1>
            <p class="text-sm text-gray-500">Kelola ikon sertifikasi yang tampil di slider beranda.</p>
        </div>
        <a href="{{ route('staff.sertifikasi.create') }}" class="flex items-center gap-2 px-4 py-2 bg-royal-blue text-white rounded-lg hover:bg-royal-blue/90 transition-all shadow-lg">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Sertifikasi
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2 animate-fade-in">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Ikon</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Sertifikasi</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Icon Path / File</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    @forelse($sertifikasi as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="w-12 h-12 flex items-center justify-center bg-gray-100 rounded-lg border border-gray-200 text-royal-blue">
                                @if(Str::startsWith($item->icon_path, 'uploads/'))
                                    <img src="{{ asset($item->icon_path) }}" class="w-8 h-8 object-contain">
                                @else
                                    <i data-lucide="{{ $item->icon_path ?? 'award' }}" class="w-8 h-8 text-royal-blue"></i>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $item->name }}</div>
                            <div class="text-xs text-gray-400">Dibuat: {{ $item->create_at }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-500 font-mono text-xs">
                            {{ $item->icon_path }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 text-gray-400">
                                <a href="{{ route('staff.sertifikasi.edit', $item->id) }}" class="p-1 hover:text-royal-blue transition-colors" title="Edit">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('staff.sertifikasi.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus sertifikasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 hover:text-red-500 transition-colors" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic font-light">Belum ada data sertifikasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sertifikasi->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            {{ $sertifikasi->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
