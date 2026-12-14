@extends('layouts.staff')

@section('title', 'Edit Project')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('staff.project.index') }}" class="p-2 text-gray-500 hover:text-gray-700 bg-white border border-gray-200 rounded-lg transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Project</h1>
            <p class="text-sm text-gray-500">Perbarui informasi proyek.</p>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <form action="{{ route('staff.project.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Project -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Project <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                    @error('name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Status -->
                <div class="space-y-2">
                    <label for="status" class="block text-sm font-medium text-gray-700">Status <span class="text-red-500">*</span></label>
                    <select name="status" id="status" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                        <option value="Active" {{ old('status', $project->status) == 'Active' ? 'selected' : '' }}>Aktif</option>
                        <option value="Not-Active" {{ old('status', $project->status) == 'Not-Active' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Image Upload -->
                <div class="space-y-4">
                    <label for="image_input" class="block text-sm font-medium text-gray-700">Gambar Proyek</label>
                    
                    <div class="relative group">
                        @php
                            $hasImage = !empty($project->image_path);
                            $imageUrl = $hasImage ? (str_starts_with($project->image_path, 'http') ? $project->image_path : asset($project->image_path)) : '';
                        @endphp

                        <div id="image-preview-container" class="{{ $hasImage ? '' : 'hidden' }} mb-4 relative aspect-video rounded-xl overflow-hidden border border-gray-200 bg-gray-50 max-w-md">
                            <img id="image-preview" src="{{ $imageUrl }}" class="w-full h-full object-cover">
                            <button type="button" id="remove-image" class="absolute top-2 right-2 p-2 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors shadow-lg">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div id="upload-placeholder" class="{{ $hasImage ? 'hidden' : '' }} flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 hover:bg-gray-100 transition-all cursor-pointer group-hover:border-royal-blue/50">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <div class="p-3 bg-royal-blue/10 rounded-full mb-3 group-hover:scale-110 transition-transform">
                                    <i data-lucide="image" class="w-8 h-8 text-royal-blue"></i>
                                </div>
                                <p class="mb-1 text-sm text-gray-700 font-semibold">Klik untuk ganti gambar</p>
                                <p class="text-xs text-gray-400">JPG, PNG, GIF (Maks. 2MB)</p>
                            </div>
                            <input type="file" id="image_input" class="hidden" accept="image/*">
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

                    <input type="hidden" name="image" id="image_url" value="{{ $project->image_path }}">
                    @error('image')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Is Front Toggle -->
                <div class="space-y-2 flex flex-col justify-end">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_front" class="sr-only peer" {{ $project->is_front ? 'checked' : '' }}>
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-royal-blue/20 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-royal-blue"></div>
                        <span class="ms-3 text-sm font-medium text-gray-700">Tampilkan di Halaman Depan</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="{{ route('staff.project.index') }}" class="px-6 py-2 text-sm font-medium text-gray-600 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-royal-blue rounded-lg hover:bg-royal-blue/90 transition-all shadow-md">Perbarui Project</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/imagekit-javascript@4.0.1/dist/imagekit.min.js"></script>
<script>
    const imagekit = new ImageKit({
        publicKey: "{{ config('services.imagekit.public_key') }}",
        urlEndpoint: "{{ config('services.imagekit.url_endpoint') }}"
    });

    const imageInput = document.getElementById('image_input');
    const placeholder = document.getElementById('upload-placeholder');
    const previewContainer = document.getElementById('image-preview-container');
    const previewImg = document.getElementById('image-preview');
    const removeBtn = document.getElementById('remove-image');
    const progressContainer = document.getElementById('upload-progress-container');
    const progressBar = document.getElementById('upload-progress-bar');
    const progressText = document.getElementById('upload-percentage');
    const imageUrlInput = document.getElementById('image_url');

    placeholder.addEventListener('click', () => imageInput.click());

    imageInput.addEventListener('change', async function(e) {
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
                fileName: 'project_' + Date.now() + '_' + file.name.replace(/\s+/g, '_'),
                folder: '/projects',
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

            imageUrlInput.value = result.url;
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
        imageUrlInput.value = '';
        previewImg.src = '';
        previewContainer.classList.add('hidden');
        placeholder.classList.remove('hidden', 'opacity-50', 'pointer-events-none');
        imageInput.value = '';
    });
</script>
@endpush
@endsection
