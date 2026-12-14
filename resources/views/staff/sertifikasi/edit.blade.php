@extends('layouts.staff')

@section('title', 'Edit Sertifikasi')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-2">
        <a href="{{ route('staff.sertifikasi.index') }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-400 hover:text-royal-blue transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Edit Sertifikasi</h1>
    </div>

    <form action="{{ route('staff.sertifikasi.update', $sertifikasi->id) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        @csrf
        @method('PUT')
        <div class="p-6 space-y-6">
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Sertifikasi</label>
                <input type="text" name="name" id="name" value="{{ old('name', $sertifikasi->name) }}" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 focus:bg-white focus:outline-none focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue transition-all" placeholder="Contoh: ISO 9001:2015">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-4">
                <label for="icon_input" class="block text-sm font-semibold text-gray-700 mb-1">Update Gambar Ikon <span class="text-red-500">*</span></label>
                
                <div class="relative group">
                    @php
                        $iconUrl = str_starts_with($sertifikasi->icon_path, 'http') ? $sertifikasi->icon_path : asset($sertifikasi->icon_path);
                    @endphp
                    
                    <div id="icon-preview-container" class="mb-4 relative aspect-square w-32 rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                        <img id="icon-preview" src="{{ $iconUrl }}" class="w-full h-full object-cover">
                        <button type="button" id="remove-icon" class="absolute top-1 right-1 p-1.5 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors shadow-lg">
                            <i data-lucide="x" class="w-3 h-3"></i>
                        </button>
                    </div>

                    <div id="upload-placeholder" class="hidden flex flex-col items-center justify-center w-full max-w-sm h-32 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 hover:bg-gray-100 transition-all cursor-pointer group-hover:border-royal-blue/50">
                        <div class="flex flex-col items-center justify-center pt-3 pb-4">
                            <div class="p-2 bg-royal-blue/10 rounded-full mb-2 group-hover:scale-110 transition-transform">
                                <i data-lucide="image" class="w-6 h-6 text-royal-blue"></i>
                            </div>
                            <p class="mb-1 text-xs text-gray-700 font-semibold">Klik untuk ganti ikon</p>
                            <p class="text-[10px] text-gray-400">JPG, PNG, WEBP</p>
                        </div>
                        <input type="file" id="icon_input" class="hidden" accept="image/*">
                    </div>

                    <!-- Progress Bar -->
                    <div id="upload-progress-container" class="hidden mt-2 max-w-sm">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[10px] font-medium text-royal-blue">Uploading...</span>
                            <span id="upload-percentage" class="text-[10px] font-medium text-royal-blue">0%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-1">
                            <div id="upload-progress-bar" class="bg-royal-blue h-1 rounded-full transition-all duration-300" style="width: 0%"></div>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="icon" id="icon_url" value="{{ $sertifikasi->icon_path }}">
                @error('icon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end">
            <button type="submit" class="flex items-center gap-2 px-6 py-2 bg-royal-blue text-white font-bold rounded-lg hover:bg-royal-blue/90 transition-all shadow-md">
                <i data-lucide="save" class="w-4 h-4"></i>
                Update Sertifikasi
            </button>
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

    const iconInput = document.getElementById('icon_input');
    const placeholder = document.getElementById('upload-placeholder');
    const previewContainer = document.getElementById('icon-preview-container');
    const previewImg = document.getElementById('icon-preview');
    const removeBtn = document.getElementById('remove-icon');
    const progressContainer = document.getElementById('upload-progress-container');
    const progressBar = document.getElementById('upload-progress-bar');
    const progressText = document.getElementById('upload-percentage');
    const iconUrlInput = document.getElementById('icon_url');

    placeholder.addEventListener('click', () => iconInput.click());

    iconInput.addEventListener('change', async function(e) {
        const file = e.target.files[0];
        if (!file) return;

        progressContainer.classList.remove('hidden');
        progressBar.style.width = '0%';
        progressText.innerText = '0%';
        placeholder.classList.add('opacity-50', 'pointer-events-none');

        try {
            const authResponse = await fetch("{{ route('imagekit.auth') }}", {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!authResponse.ok) throw new Error('Gagal mendapatkan token: ' + authResponse.status);
            const authData = await authResponse.json();

            const result = await imagekit.upload({
                file: file,
                fileName: 'cert_' + Date.now() + '_' + file.name.replace(/\s+/g, '_'),
                folder: '/certifications',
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

            iconUrlInput.value = result.url;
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
        iconUrlInput.value = '';
        previewImg.src = '';
        previewContainer.classList.add('hidden');
        placeholder.classList.remove('hidden', 'opacity-50', 'pointer-events-none');
        iconInput.value = '';
    });
</script>
@endpush
@endsection
