@extends('layouts.staff')

@section('title', 'Edit Produk')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('staff.produk.index') }}" class="p-2 text-gray-500 hover:text-gray-700 bg-white border border-gray-200 rounded-lg transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Edit Produk</h1>
    </div>

    <form action="{{ route('staff.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 pb-12">
        @csrf
        @method('PUT')
        
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm shadow-royal-blue/5">
            <div class="p-6 space-y-8">
                <!-- Row 1: Basic Info -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Produk <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $produk->name) }}" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                        @error('name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="type" class="block text-sm font-medium text-gray-700">Tipe <span class="text-red-500">*</span></label>
                        <select name="type" id="type" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                            <option value="Pipe" {{ old('type', $produk->type) == 'Pipe' ? 'selected' : '' }}>Pipe</option>
                            <option value="Profile" {{ old('type', $produk->type) == 'Profile' ? 'selected' : '' }}>Profile</option>
                            <option value="System" {{ old('type', $produk->type) == 'System' ? 'selected' : '' }}>System</option>
                        </select>
                        @error('type') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="colour" class="block text-sm font-medium text-gray-700">Warna <span class="text-red-500">*</span></label>
                        <input type="text" name="colour" id="colour" value="{{ old('colour', $produk->colour) }}" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                        @error('colour') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Row 2: Specs -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label for="model" class="block text-sm font-medium text-gray-700">Model</label>
                        <input type="text" name="model" id="model" value="{{ old('model', $produk->model) }}" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label for="material" class="block text-sm font-medium text-gray-700">Material</label>
                        <input type="text" name="material" id="material" value="{{ old('material', $produk->material) }}" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label for="purpose" class="block text-sm font-medium text-gray-700">Purpose / Kegunaan</label>
                        <input type="text" name="purpose" id="purpose" value="{{ old('purpose', $produk->purpose) }}" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all">
                    </div>
                </div>

                <!-- Detail / Description -->
                <div class="space-y-2">
                    <label for="product_detail" class="block text-sm font-medium text-gray-700">Detail Produk <span class="text-red-500">*</span></label>
                    <textarea name="product_detail" id="product_detail" rows="6" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>{{ old('product_detail', $produk->product_detail) }}</textarea>
                    @error('product_detail') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Images Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-4">
                    <!-- Main Image -->
                    <div class="space-y-4">
                        <label class="block text-sm font-semibold text-slate-800">Foto Utama <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            @php
                                $hasMain = !empty($produk->image_path);
                                $mainUrl = $hasMain ? (str_starts_with($produk->image_path, 'http') ? $produk->image_path : asset($produk->image_path)) : '';
                            @endphp
                            
                            <div id="main-preview-container" class="{{ $hasMain ? '' : 'hidden' }} mb-4 relative aspect-video rounded-xl overflow-hidden border border-gray-200 bg-gray-50 max-w-sm">
                                <img id="main-preview" src="{{ $mainUrl }}" class="w-full h-full object-cover">
                                <button type="button" id="remove-main" class="absolute top-2 right-2 p-1.5 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors shadow-lg">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                            </div>

                            <div id="main-placeholder" class="{{ $hasMain ? 'hidden' : '' }} border-2 border-dashed border-slate-200 rounded-xl p-8 flex flex-col items-center justify-center text-slate-400 cursor-pointer hover:border-royal-blue/50 hover:bg-royal-light/10 transition-all">
                                <i data-lucide="image-plus" class="w-10 h-10 mb-2"></i>
                                <span class="text-xs font-medium text-center">Klik untuk upload foto utama</span>
                            </div>
                            <input type="file" id="main_input" class="hidden" accept="image/*">
                            
                            <!-- Progress Bar -->
                            <div id="main-progress-container" class="hidden mt-2">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-[10px] font-medium text-royal-blue">Uploading...</span>
                                    <span id="main-percentage" class="text-[10px] font-medium text-royal-blue">0%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-1">
                                    <div id="main-progress-bar" class="bg-royal-blue h-1 rounded-full transition-all" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="image" id="main_url" value="{{ $produk->image_path }}">
                        @error('image') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    
                    <!-- Gallery Images -->
                    <div class="space-y-4">
                        <label class="block text-sm font-semibold text-slate-800">Galeri Foto (Bisa banyak)</label>
                        
                        <!-- Uploaded Gallery Preview -->
                        <div id="gallery-preview-container" class="flex flex-wrap gap-2 mb-2">
                            <!-- Existing gallery will be appended via JS below -->
                        </div>
                        
                        <div class="relative group">
                            <div id="gallery-placeholder" class="border-2 border-dashed border-slate-200 rounded-xl p-8 flex flex-col items-center justify-center text-slate-400 cursor-pointer hover:border-royal-blue/50 hover:bg-royal-light/10 transition-all">
                                <i data-lucide="images" class="w-10 h-10 mb-2 mt-2"></i>
                                <span class="text-xs font-medium text-center">Klik untuk upload foto galeri</span>
                            </div>
                            <input type="file" id="gallery_input" class="hidden" accept="image/*" multiple>
                            
                            <!-- Progress Container -->
                            <div id="gallery-progress-list" class="mt-2 space-y-2"></div>
                        </div>
                        
                        <div id="gallery-inputs" class="hidden">
                            <!-- Hidden inputs appended via JS -->
                        </div>
                        @error('gallery.*') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Settings -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-slate-100">
                    <div class="flex items-center gap-6">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_front" class="sr-only peer" {{ $produk->is_front ? 'checked' : '' }}>
                            <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-royal-blue/20 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-royal-blue"></div>
                            <span class="ms-3 text-sm font-medium text-gray-700">Tampilkan di Halaman Utama</span>
                        </label>
                    </div>
                    <div class="flex items-center gap-3 justify-end">
                        <label class="text-sm font-medium text-gray-700">Status:</label>
                        <select name="status" class="px-4 py-1.5 text-sm border border-gray-300 rounded-full outline-none focus:border-royal-blue transition-all">
                            <option value="Active" {{ $produk->status == 'Active' ? 'selected' : '' }}>Aktif</option>
                            <option value="Not-Active" {{ $produk->status == 'Not-Active' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Form Footer -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('staff.produk.index') }}" class="px-6 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg transition-all">Batal</a>
                <button type="submit" class="px-8 py-2 bg-royal-blue text-white text-sm font-bold rounded-lg hover:shadow-lg hover:shadow-royal-blue/30 transition-all">Perbarui Produk</button>
            </div>
        </div>
    </form>
</div>
@push('scripts')
<script src="https://unpkg.com/imagekit-javascript@4.0.1/dist/imagekit.min.js"></script>
<script>
    const imagekit = new ImageKit({
        publicKey: "{{ config('services.imagekit.public_key') }}",
        urlEndpoint: "{{ config('services.imagekit.url_endpoint') }}"
    });

    async function getAuth() {
        const authResponse = await fetch("{{ route('imagekit.auth') }}", {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!authResponse.ok) throw new Error('Gagal mendapatkan token: ' + authResponse.status);
        return await authResponse.json();
    }

    // --- Main Image Logic ---
    const mainInput = document.getElementById('main_input');
    const mainPlaceholder = document.getElementById('main-placeholder');
    const mainPreviewContainer = document.getElementById('main-preview-container');
    const mainPreview = document.getElementById('main-preview');
    const removeMainBtn = document.getElementById('remove-main');
    const mainProgressContainer = document.getElementById('main-progress-container');
    const mainProgressBar = document.getElementById('main-progress-bar');
    const mainProgressText = document.getElementById('main-percentage');
    const mainUrlInput = document.getElementById('main_url');

    mainPlaceholder.addEventListener('click', () => mainInput.click());

    mainInput.addEventListener('change', async function(e) {
        const file = e.target.files[0];
        if (!file) return;

        mainProgressContainer.classList.remove('hidden');
        mainProgressBar.style.width = '0%';
        mainProgressText.innerText = '0%';
        mainPlaceholder.classList.add('opacity-50', 'pointer-events-none');

        try {
            const authData = await getAuth();
            const result = await imagekit.upload({
                file: file,
                fileName: 'product_' + Date.now() + '_' + file.name.replace(/\s+/g, '_'),
                folder: '/products/main',
                useUniqueFileName: true,
                token: authData.token,
                signature: authData.signature,
                expire: parseInt(authData.expire),
                onUploadProgress: function(evt) {
                    const percentage = Math.round((evt.loaded * 100) / evt.total);
                    mainProgressBar.style.width = percentage + '%';
                    mainProgressText.innerText = percentage + '%';
                }
            });

            mainUrlInput.value = result.url;
            mainPreview.src = result.url;
            mainPreviewContainer.classList.remove('hidden');
            mainPlaceholder.classList.add('hidden');
            mainProgressContainer.classList.add('hidden');
        } catch (err) {
            console.error('Upload failed:', err);
            alert('Upload gagal: ' + (err.message || 'Error tidak diketahui'));
            mainPlaceholder.classList.remove('opacity-50', 'pointer-events-none');
            mainProgressContainer.classList.add('hidden');
        }
    });

    removeMainBtn.addEventListener('click', () => {
        mainUrlInput.value = '';
        mainPreview.src = '';
        mainPreviewContainer.classList.add('hidden');
        mainPlaceholder.classList.remove('hidden', 'opacity-50', 'pointer-events-none');
        mainInput.value = '';
    });

    // --- Gallery Logic ---
    const galleryInput = document.getElementById('gallery_input');
    const galleryPlaceholder = document.getElementById('gallery-placeholder');
    const galleryPreviewContainer = document.getElementById('gallery-preview-container');
    const galleryInputsContainer = document.getElementById('gallery-inputs');
    const galleryProgressList = document.getElementById('gallery-progress-list');

    function addGalleryImage(url, preserveOriginalValue = false) {
        const inputId = 'gal-in-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
        const originalUrl = preserveOriginalValue ? url : url; 
        const displayUrl = url.startsWith('http') ? url : '{{ asset('') }}' + url;
        
        galleryInputsContainer.insertAdjacentHTML('beforeend', `<input type="hidden" name="gallery[]" value="${originalUrl}" id="${inputId}">`);
        
        const thumbId = 'gal-th-' + inputId;
        galleryPreviewContainer.insertAdjacentHTML('beforeend', `
            <div id="${thumbId}" class="relative w-16 h-16 rounded-lg overflow-hidden border border-slate-200 group/item">
                <img src="${displayUrl}" class="w-full h-full object-cover">
                <button type="button" onclick="removeGalleryItem('${inputId}', '${thumbId}')" class="absolute inset-0 bg-red-500/80 text-white flex items-center justify-center opacity-0 group-hover/item:opacity-100 transition-opacity">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
            </div>
        `);
        lucide.createIcons();
    }

    window.removeGalleryItem = function(inputId, thumbId) {
        document.getElementById(inputId)?.remove();
        document.getElementById(thumbId)?.remove();
    };

    galleryPlaceholder.addEventListener('click', () => galleryInput.click());

    galleryInput.addEventListener('change', async function(e) {
        const files = Array.from(e.target.files);
        if (files.length === 0) return;

        galleryPlaceholder.classList.add('opacity-50', 'pointer-events-none');

        try {
            // Upload multiple files concurrently tapi ambil auth token tiap file secara terpisah
            const uploadPromises = files.map(async (file, index) => {
                const progressDivId = 'gal-prog-' + Date.now() + '-' + index;
                galleryProgressList.insertAdjacentHTML('beforeend', `
                    <div id="${progressDivId}" class="flex items-center justify-between text-[10px] text-royal-blue bg-royal-light/20 p-1.5 rounded">
                        <span class="truncate max-w-[150px]">${file.name}</span>
                        <span class="font-medium progress-text">0%</span>
                    </div>
                `);
                
                const progTextEl = document.querySelector(`#${progressDivId} .progress-text`);
                
                try {
                    const authData = await getAuth(); // <-- AWESOME FIX: Request new token PER FILE
                    const result = await imagekit.upload({
                        file: file,
                        fileName: 'gallery_' + Date.now() + '_' + file.name.replace(/\s+/g, '_'),
                        folder: '/products/gallery',
                        useUniqueFileName: true,
                        token: authData.token,
                        signature: authData.signature,
                        expire: parseInt(authData.expire),
                        onUploadProgress: function(evt) {
                            const percentage = Math.round((evt.loaded * 100) / evt.total);
                            progTextEl.innerText = percentage + '%';
                        }
                    });
                    document.getElementById(progressDivId).remove();
                    addGalleryImage(result.url, false);
                } catch (err) {
                    progTextEl.innerText = 'Failed';
                    progTextEl.classList.replace('text-royal-blue', 'text-red-500');
                    console.error('Gallery file failed:', file.name, err);
                }
            });

            await Promise.all(uploadPromises);

        } catch (err) {
            console.error('Auth error for gallery:', err);
            alert('Upload galeri gagal auth.');
        } finally {
            galleryPlaceholder.classList.remove('opacity-50', 'pointer-events-none');
            galleryInput.value = '';
        }
    });

    // Populate existing gallery images on load
    document.addEventListener('DOMContentLoaded', () => {
        const existingGallery = @json($produk->image_gallery ?? []);
        existingGallery.forEach(url => {
            if(url) addGalleryImage(url, true);
        });
    });
</script>
@endpush
@endsection
