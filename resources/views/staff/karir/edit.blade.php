@extends('layouts.staff')

@section('title', 'Edit Karir')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('staff.karir.index') }}" class="p-2 text-gray-500 hover:text-gray-700 bg-white border border-gray-200 rounded-lg transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Lowongan Karir</h1>
            <p class="text-sm text-gray-500">Perbarui informasi lowongan pekerjaan.</p>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <form action="{{ route('staff.karir.update', $karir->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6" id="career-form">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Posisi <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $karir->name) }}" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                    @error('name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="id_category_career" class="block text-sm font-medium text-gray-700">Kategori <span class="text-red-500">*</span></label>
                    <select name="id_category_career" id="id_category_career" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('id_category_career', $karir->id_category_career) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('id_category_career') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label for="location" class="block text-sm font-medium text-gray-700">Lokasi</label>
                    <input type="text" name="location" id="location" value="{{ old('location', $karir->decs['location'] ?? '') }}" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" placeholder="Contoh: Jakarta, Indonesia">
                    @error('location') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="type" class="block text-sm font-medium text-gray-700">Tipe Pekerjaan</label>
                    <select name="type" id="type" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all">
                        <option value="Full-time" {{ old('type', $karir->decs['type'] ?? '') == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                        <option value="Part-time" {{ old('type', $karir->decs['type'] ?? '') == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                        <option value="Contract" {{ old('type', $karir->decs['type'] ?? '') == 'Contract' ? 'selected' : '' }}>Contract</option>
                        <option value="Internship" {{ old('type', $karir->decs['type'] ?? '') == 'Internship' ? 'selected' : '' }}>Internship</option>
                    </select>
                    @error('type') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="salary" class="block text-sm font-medium text-gray-700">Gaji (Opsi)</label>
                    <input type="text" name="salary" id="salary" value="{{ old('salary', $karir->decs['salary'] ?? '') }}" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" placeholder="Contoh: Competitive / 5jt - 7jt">
                    @error('salary') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-gray-100">
                <div class="space-y-2">
                    <label for="contact_email" class="block text-sm font-medium text-gray-700">Email Kontak</label>
                    <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $karir->contact['email'] ?? '') }}" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" placeholder="hrd@company.com">
                    @error('contact_email') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="contact_phone" class="block text-sm font-medium text-gray-700">Telepon Kontak</label>
                    <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', $karir->contact['phone'] ?? '') }}" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" placeholder="+62 821...">
                    @error('contact_phone') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="expired" class="block text-sm font-medium text-gray-700">Tanggal Expired</label>
                    <input type="date" name="expired" id="expired" value="{{ old('expired', $karir->expired ? $karir->expired->format('Y-m-d') : '') }}" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all">
                    @error('expired') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="status" class="block text-sm font-medium text-gray-700">Status <span class="text-red-500">*</span></label>
                    <select name="status" id="status" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                        <option value="Active" {{ old('status', $karir->status) == 'Active' ? 'selected' : '' }}>Aktif</option>
                        <option value="Not-Active" {{ old('status', $karir->status) == 'Not-Active' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-4">
                <label for="banner_image_input" class="block text-sm font-medium text-gray-700">Gambar Banner</label>
                
                <div class="relative group">
                    @php
                        $hasBanner = !empty($karir->banner_image);
                        $bannerUrl = $hasBanner ? (str_starts_with($karir->banner_image, 'http') ? $karir->banner_image : asset($karir->banner_image)) : '';
                    @endphp

                    <div id="banner-preview-container" class="{{ $hasBanner ? '' : 'hidden' }} mb-4 relative aspect-video rounded-xl overflow-hidden border border-gray-200 bg-gray-50 max-w-md">
                        <img id="banner-preview" src="{{ $bannerUrl }}" class="w-full h-full object-cover">
                        <button type="button" id="remove-banner" class="absolute top-2 right-2 p-2 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors shadow-lg">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div id="upload-placeholder" class="{{ $hasBanner ? 'hidden' : '' }} flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 hover:bg-gray-100 transition-all cursor-pointer group-hover:border-royal-blue/50">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <div class="p-3 bg-royal-blue/10 rounded-full mb-3 group-hover:scale-110 transition-transform">
                                <i data-lucide="image" class="w-8 h-8 text-royal-blue"></i>
                            </div>
                            <p class="mb-2 text-sm text-gray-700 font-semibold">Klik untuk ganti banner</p>
                            <p class="text-xs text-gray-400">JPG, PNG, WEBP (Maks. 2MB)</p>
                        </div>
                        <input type="file" id="banner_image_input" class="hidden" accept="image/*">
                    </div>

                    <!-- Progress Bar -->
                    <div id="upload-progress-container" class="hidden mt-4">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-medium text-royal-blue">Uploading...</span>
                            <span id="upload-percentage" class="text-xs font-medium text-royal-blue">0%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-1.5">
                            <div id="upload-progress-bar" class="bg-royal-blue h-1.5 rounded-full transition-all duration-300" style="width: 0%"></div>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="banner_image" id="banner_image_url" value="{{ $karir->banner_image }}">
                <p class="text-xs text-gray-500">Note: Banner akan disimpan saat Anda menekan tombol Simpan Perubahan.</p>
                @error('banner_image')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700">Tentang Peran (Deskripsi) <span class="text-red-500">*</span></label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>{{ old('description', $karir->decs['description'] ?? '') }}</textarea>
                @error('description') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="responsibilities" class="block text-sm font-medium text-gray-700">Tanggung Jawab Utama</label>
                    <textarea name="responsibilities" id="responsibilities" rows="6" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" placeholder="Gunakan baris baru untuk setiap poin...">{{ old('responsibilities', $karir->decs['responsibilities'] ?? '') }}</textarea>
                </div>

                <div class="space-y-2">
                    <label for="requirements" class="block text-sm font-medium text-gray-700">Persyaratan</label>
                    <textarea name="requirements" id="requirements" rows="6" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" placeholder="Gunakan baris baru untuk setiap poin...">{{ old('requirements', $karir->decs['requirements'] ?? '') }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="{{ route('staff.karir.index') }}" class="px-6 py-2 text-sm font-medium text-gray-600 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-royal-blue rounded-lg hover:bg-royal-blue/90 transition-all shadow-md">Perbarui Karir</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/imagekit-javascript@4.0.1/dist/imagekit.min.js"></script>
<script>
    // Initialize ImageKit
    const imagekit = new ImageKit({
        publicKey: "{{ config('services.imagekit.public_key') }}",
        urlEndpoint: "{{ config('services.imagekit.url_endpoint') }}"
    });

    const bannerInput = document.getElementById('banner_image_input');
    const placeholder = document.getElementById('upload-placeholder');
    const previewContainer = document.getElementById('banner-preview-container');
    const previewImg = document.getElementById('banner-preview');
    const removeBtn = document.getElementById('remove-banner');
    const progressContainer = document.getElementById('upload-progress-container');
    const progressBar = document.getElementById('upload-progress-bar');
    const progressText = document.getElementById('upload-percentage');
    const bannerUrlInput = document.getElementById('banner_image_url');

    placeholder.addEventListener('click', () => bannerInput.click());

    bannerInput.addEventListener('change', async function(e) {
        const file = e.target.files[0];
        if (!file) return;

        // Reset progress
        progressContainer.classList.remove('hidden');
        progressBar.style.width = '0%';
        progressText.innerText = '0%';
        placeholder.classList.add('opacity-50', 'pointer-events-none');

        try {
            // Get ImageKit token
            const authResponse = await fetch("{{ route('imagekit.auth') }}", {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!authResponse.ok) {
                const errorText = await authResponse.text();
                throw new Error('Gagal mendapatkan token: ' + authResponse.status);
            }
            const authData = await authResponse.json();

            const result = await imagekit.upload({
                file: file,
                fileName: 'karir_banner_' + Date.now() + '_' + file.name.replace(/\s+/g, '_'),
                folder: '/careers/banners',
                useUniqueFileName: true,
                token: authData.token,
                signature: authData.signature,
                expire: parseInt(authData.expire),
                onUploadProgress: function(progressEvent) {
                    const percentage = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                    progressBar.style.width = percentage + '%';
                    progressText.innerText = percentage + '%';
                }
            });

            bannerUrlInput.value = result.url;
            previewImg.src = result.url;
            previewContainer.classList.remove('hidden');
            placeholder.classList.add('hidden');
            progressContainer.classList.add('hidden');

        } catch (err) {
            console.error('Upload failed:', err);
            alert('Upload gagal: ' + (err.message || 'Error tidak diketahui'));
            placeholder.classList.remove('opacity-50', 'pointer-events-none');
            progressContainer.classList.add('hidden');
        }
    });

    removeBtn.addEventListener('click', () => {
        bannerUrlInput.value = '';
        previewImg.src = '';
        previewContainer.classList.add('hidden');
        placeholder.classList.remove('hidden', 'opacity-50', 'pointer-events-none');
        bannerInput.value = '';
    });
</script>
@endpush
@endsection
