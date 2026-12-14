@extends('layouts.staff')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('staff.blog.article.index') }}" class="p-2 text-gray-500 hover:text-gray-700 bg-white border border-gray-200 rounded-lg transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Artikel</h1>
            <p class="text-sm text-gray-500">Perbarui konten artikel blog.</p>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <form action="{{ route('staff.blog.article.update', $articlePost->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6" id="edit-article-form">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="title" class="block text-sm font-medium text-gray-700">Judul Artikel <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $articlePost->title) }}" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" placeholder="Masukkan judul artikel" required>
                    @error('title')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="id_category" class="block text-sm font-medium text-gray-700">Kategori <span class="text-red-500">*</span></label>
                    <select name="id_category" id="id_category" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('id_category', $articlePost->id_category) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('id_category')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="short_desc" class="block text-sm font-medium text-gray-700">Deskripsi Singkat</label>
                <textarea name="short_desc" id="short_desc" rows="2" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" placeholder="Ringkasan singkat artikel...">{{ old('short_desc', $articlePost->short_desc) }}</textarea>
                @error('short_desc')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700">Konten Artikel <span class="text-red-500">*</span></label>
                <div class="bg-white border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-royal-blue/20 focus-within:border-royal-blue transition-all">
                    <div id="editor-container" class="h-96 text-base text-gray-800">
                        {!! \App\Support\HtmlSanitizer::clean(old('content', $articlePost->content)) !!}
                    </div>
                </div>
                <input type="hidden" name="content" id="content" value="{{ old('content', $articlePost->content) }}">
                @error('content')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="seo_title" class="block text-sm font-medium text-gray-700">SEO Title</label>
                    <input type="text" name="seo_title" id="seo_title" value="{{ old('seo_title', $articlePost->seo_title) }}" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" placeholder="Judul untuk SEO">
                    @error('seo_title')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="status" class="block text-sm font-medium text-gray-700">Status <span class="text-red-500">*</span></label>
                    <select name="status" id="status" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-royal-blue/20 focus:border-royal-blue outline-none transition-all" required>
                        <option value="Active" {{ old('status', $articlePost->status) == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Not-Active" {{ old('status', $articlePost->status) == 'Not-Active' ? 'selected' : '' }}>Not-Active</option>
                    </select>
                    @error('status')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-4">
                <label for="banner_image_input" class="block text-sm font-medium text-gray-700">Gambar Banner</label>
                
                <div class="relative group">
                    @php
                        $hasBanner = !empty($articlePost->banner_image);
                        $bannerUrl = $hasBanner ? (str_starts_with($articlePost->banner_image, 'http') ? $articlePost->banner_image : asset($articlePost->banner_image)) : '';
                    @endphp

                    <div id="banner-preview-container" class="{{ $hasBanner ? '' : 'hidden' }} mb-4 relative aspect-video rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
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

                <input type="hidden" name="banner_image" id="banner_image_url" value="{{ $articlePost->banner_image }}">
                <p class="text-xs text-gray-500">Note: Banner akan disimpan saat Anda menekan tombol Simpan Perubahan.</p>
                @error('banner_image')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <a href="{{ route('staff.blog.article.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-royal-blue rounded-lg hover:bg-royal-blue/90 transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    /* Custom Quill Styles */
    .ql-toolbar.ql-snow {
        border-top: none;
        border-left: none;
        border-right: none;
        border-bottom: 1px solid #e5e7eb;
        background-color: #f9fafb;
    }
    .ql-container.ql-snow {
        border: none;
    }
    .ql-editor {
        min-height: 24rem;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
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
                fileName: 'banner_' + Date.now() + '_' + file.name.replace(/\s+/g, '_'),
                folder: '/articles/banners',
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

    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'script': 'sub'}, { 'script': 'super' }],
                [{ 'indent': '-1'}, { 'indent': '+1' }],
                [{ 'direction': 'rtl' }],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'align': [] }],
                ['link', 'image', 'video'],
                ['clean']
            ]
        },
        placeholder: 'Tulis konten artikel di sini...'
    });

    // Update hidden input on form submit
    var form = document.getElementById('edit-article-form');
    form.onsubmit = function() {
        var content = document.querySelector('input[name=content]');
        if (quill.getText().trim().length === 0) {
            content.value = '';
        } else {
            content.value = quill.root.innerHTML;
        }
    };

    // Also update on change
    quill.on('text-change', function() {
        var content = document.querySelector('input[name=content]');
        content.value = quill.root.innerHTML;
    });
</script>
@endpush
@endsection
