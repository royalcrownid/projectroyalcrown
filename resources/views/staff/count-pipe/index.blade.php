@extends('layouts.staff')

@section('title', 'Manajemen Count Pipe')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">History Count Pipe</h1>
            <p class="text-sm text-gray-500">Kelola jumlah botol plastik yang dialihkan dari TPA.</p>
        </div>
        <a href="{{ route('staff.count_pipe.create') }}" class="flex items-center gap-2 px-4 py-2 bg-royal-blue text-white rounded-lg hover:bg-royal-blue/90 transition-all shadow-lg">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Data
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
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Dibuat</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Diupdate</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    @forelse($counts as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-bold text-royal-blue text-lg">
                            {{ number_format($item->total) }}
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            {{ $item->create_at }}
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                             {{ $item->update_at }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 text-gray-400">
                                <a href="{{ route('staff.count_pipe.edit', $item->id) }}" class="p-1 hover:text-royal-blue transition-colors" title="Edit">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('staff.count_pipe.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data ini?')">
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
                        <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic font-light">Belum ada data count pipe.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($counts->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            {{ $counts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
