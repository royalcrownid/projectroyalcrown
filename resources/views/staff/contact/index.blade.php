@extends('layouts.staff')

@section('title', 'Manajemen Kontak')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gray-50/50">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Daftar Kontak</h2>
            <p class="text-sm text-gray-500">Kelola informasi alamat kantor pusat dan cabang.</p>
        </div>
        <a href="{{ route('staff.contact.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-2 transition-all shadow-sm hover:shadow-md active:scale-95">
            <i data-lucide="plus" class="w-5 h-5"></i>
            Tambah Kontak
        </a>
    </div>

    @if(session('success'))
    <div class="m-6 p-4 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center gap-3 animate-fade-in text-emerald-700">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif

    <div class="p-6">
        <div class="overflow-x-auto">
            <table id="contactTable" class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 border-b">Nama</th>
                        <th class="px-6 py-4 border-b">Email</th>
                        <th class="px-6 py-4 border-b">Telepon</th>
                        <th class="px-6 py-4 border-b">Tipe</th>
                        <th class="px-6 py-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($contacts as $contact)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900">{{ $contact->name }}</div>
                            <div class="text-xs text-gray-400 mt-1 line-clamp-1">{{ $contact->address }}</div>
                        </td>
                        <td class="px-6 py-4 font-medium">{{ $contact->email_contact }}</td>
                        <td class="px-6 py-4 font-medium">{{ $contact->phone }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $contact->type === 'Head Office' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                <i data-lucide="{{ $contact->type === 'Head Office' ? 'building-2' : 'building' }}" class="w-3 h-3 mr-1.5"></i>
                                {{ $contact->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('staff.contact.edit', $contact->id) }}" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('staff.contact.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kontak ini?');" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    /* DataTables Tailwind Styling Overrides */
    .dataTables_wrapper .dataTables_length select {
        @apply bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block p-2 px-3 mr-2;
    }
    .dataTables_wrapper .dataTables_filter input {
        @apply bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block p-2 px-4 ml-2;
    }
    .dataTables_wrapper .dataTables_info {
        @apply text-sm text-gray-500 mt-4;
    }
    .dataTables_wrapper .dataTables_paginate {
        @apply mt-4 flex gap-1;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        @apply px-3 py-1 bg-white border border-gray-200 text-gray-600 rounded hover:bg-gray-100 cursor-pointer transition-colors;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        @apply bg-indigo-600 text-white border-indigo-600 hover:bg-indigo-700;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        @apply text-gray-300 cursor-not-allowed hover:bg-white;
    }
</style>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#contactTable').DataTable({
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari kontak...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    previous: '<i data-lucide="chevron-left" class="w-4 h-4"></i>',
                    next: '<i data-lucide="chevron-right" class="w-4 h-4"></i>'
                }
            },
            drawCallback: function() {
                // Re-initialize Lucide icons after table redraw
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            }
        });
    });
</script>
@endpush
