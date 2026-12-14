@extends('layouts.staff')

@section('title', 'Manajemen Karir')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Lowongan Karir</h1>
            <p class="text-sm text-gray-500">Kelola informasi lowongan pekerjaan perusahaan.</p>
        </div>
        <a href="{{ route('staff.karir.create') }}" class="flex items-center gap-2 px-4 py-2 bg-royal-blue text-white rounded-lg hover:bg-royal-blue/90 transition-all shadow-lg">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Karir
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Banner</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Posisi</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Expired</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    @forelse($careers as $career)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            @if($career->banner_image)
                                <img src="{{ asset($career->banner_image) }}" alt="Banner" class="w-16 h-10 object-cover rounded-md shadow-sm">
                            @else
                                <div class="w-16 h-10 bg-gray-100 rounded-md flex items-center justify-center text-gray-400">
                                    <i data-lucide="image" class="w-4 h-4"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $career->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $career->categoryCareer->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $career->expired ? \Carbon\Carbon::parse($career->expired)->format('d M Y') : 'N/A' }}</td>
                        <td class="px-6 py-4">
                            @if($career->status === 'Active')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 text-gray-400">
                                <a href="{{ route('staff.karir.edit', $career->id) }}" class="p-1 hover:text-royal-blue transition-colors" title="Edit">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('staff.karir.destroy', $career->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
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
                        <td colspan="6" class="px-6 py-10 text-center text-gray-500 italic">Belum ada data karir.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($careers->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            {{ $careers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
