@extends('layouts.staff')

@section('title', 'Edit Kontak')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Breadcrumb & Title -->
    <div class="mb-6">
        <a href="{{ route('staff.contact.index') }}" class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i>
            Kembali ke Daftar
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Edit Kontak: {{ $contact->name }}</h2>
        <p class="text-gray-500">Perbarui informasi kontak di bawah ini.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <form action="{{ route('staff.contact.update', $contact->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="space-y-2">
                    <label for="name" class="text-sm font-bold text-gray-700">Nama Kantor / Lokasi <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i data-lucide="building-2" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                        <input type="text" name="name" id="name" value="{{ old('name', $contact->name) }}" placeholder="Contoh: Royal Crown Jakarta" 
                            class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border @error('name') border-red-300 @else border-gray-200 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all" required>
                    </div>
                    @error('name') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Type -->
                <div class="space-y-2">
                    <label for="type" class="text-sm font-bold text-gray-700">Tipe Kantor <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i data-lucide="layers" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                        <select name="type" id="type" 
                            class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border @error('type') border-red-300 @else border-gray-200 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all appearance-none cursor-pointer" required>
                            <option value="Head Office" {{ old('type', $contact->type) == 'Head Office' ? 'selected' : '' }}>Head Office</option>
                            <option value="Branch Office" {{ old('type', $contact->type) == 'Branch Office' ? 'selected' : '' }}>Branch Office</option>
                        </select>
                        <i data-lucide="chevron-down" class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
                    </div>
                    @error('type') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email_contact" class="text-sm font-bold text-gray-700">Email Kontak <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i data-lucide="mail" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                        <input type="email" name="email_contact" id="email_contact" value="{{ old('email_contact', $contact->email_contact) }}" placeholder="info@royalcrown.id" 
                            class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border @error('email_contact') border-red-300 @else border-gray-200 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all" required>
                    </div>
                    @error('email_contact') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Phone -->
                <div class="space-y-2">
                    <label for="phone" class="text-sm font-bold text-gray-700">Nomor Telepon <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i data-lucide="phone" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $contact->phone) }}" placeholder="021-xxxxxxx" 
                            class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border @error('phone') border-red-300 @else border-gray-200 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all" required>
                    </div>
                    @error('phone') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Address -->
            <div class="space-y-2">
                <label for="address" class="text-sm font-bold text-gray-700">Alamat Lengkap <span class="text-red-500">*</span></label>
                <div class="relative">
                    <i data-lucide="map-pin" class="absolute left-3 top-4 w-4 h-4 text-gray-400"></i>
                    <textarea name="address" id="address" rows="4" placeholder="Masukkan alamat lengkap kantor..." 
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border @error('address') border-red-300 @else border-gray-200 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all resize-none" required>{{ old('address', $contact->address) }}</textarea>
                </div>
                @error('address') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- Actions -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100">
                <a href="{{ route('staff.contact.index') }}" class="px-6 py-2.5 text-sm font-bold text-gray-500 hover:bg-gray-100 rounded-lg transition-all">Batal</a>
                <button type="submit" class="px-8 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg shadow-sm hover:shadow-lg active:scale-95 transition-all flex items-center gap-2">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    Perbarui Kontak
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
