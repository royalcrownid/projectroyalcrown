@extends('layouts.admin')

@section('title', 'Website Settings')

@section('content')
<div class="w-full">
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 flex items-center gap-3 rounded-r-lg shadow-sm">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 flex items-center gap-3 rounded-r-lg shadow-sm">
            <i data-lucide="alert-circle" class="w-5 h-5"></i>
            <p class="font-medium">{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Website Configuration</h2>
            <p class="text-sm text-gray-500 mt-1">Manage your website's general information and appearance.</p>
        </div>
        
        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-8">
            @csrf
            @method('PUT')
            
            <!-- General Information -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">General Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Site Name -->
                    <div class="md:col-span-2">
                        <label for="site_name" class="block text-sm font-medium text-gray-700 mb-1">Site Name</label>
                        <input type="text" name="site_name" id="site_name" value="{{ old('site_name', $setting->site_name ?? '') }}" required 
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm px-4 py-2 border">
                        @error('site_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $setting->email ?? '') }}" required 
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm px-4 py-2 border">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contact -->
                    <div>
                        <label for="contact" class="block text-sm font-medium text-gray-700 mb-1">Contact Number</label>
                        <input type="text" name="contact" id="contact" value="{{ old('contact', $setting->contact ?? '') }}" required 
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm px-4 py-2 border">
                        @error('contact')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location -->
                    <div class="md:col-span-2">
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location / Address</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $setting->location ?? '') }}" required 
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm px-4 py-2 border">
                        @error('location')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Visual Assets -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Visual Assets</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Favicon -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Favicon</label>
                        @php
                            $hasFavicon = !empty($setting->favicon);
                            $favUrl = $hasFavicon ? (str_starts_with($setting->favicon, 'http') ? $setting->favicon : asset($setting->favicon)) : '';
                        @endphp
                        
                        <div id="fav-preview-container" class="{{ $hasFavicon ? '' : 'hidden' }} mb-3 relative max-w-[100px] rounded border border-gray-200 p-2 bg-gray-50">
                            <img id="fav-preview" src="{{ $favUrl }}" class="w-full h-auto object-contain">
                            <button type="button" id="remove-fav" class="absolute -top-2 -right-2 p-1 bg-red-500 text-white rounded-full hover:bg-red-600 shadow-md">
                                <i data-lucide="x" class="w-3 h-3"></i>
                            </button>
                        </div>

                        <div id="fav-placeholder" class="{{ $hasFavicon ? 'hidden' : '' }} border-2 border-dashed border-gray-300 rounded-xl p-4 flex flex-col items-center justify-center text-gray-500 cursor-pointer hover:bg-indigo-50 hover:border-indigo-300 transition-colors">
                            <i data-lucide="image-plus" class="w-6 h-6 mb-1"></i>
                            <span class="text-xs text-center font-medium">Upload Favicon</span>
                        </div>
                        <input type="file" id="fav_input" class="hidden" accept=".ico,.png,.svg,.jpg,.webp">
                        <input type="hidden" name="favicon" id="fav_url" value="{{ $setting->favicon ?? '' }}">
                        
                        <div id="fav-progress-container" class="hidden mt-2">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[10px] font-medium text-indigo-600">Uploading...</span>
                                <span id="fav-percentage" class="text-[10px] font-medium text-indigo-600">0%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-1">
                                <div id="fav-progress-bar" class="bg-indigo-600 h-1 rounded-full transition-all" style="width: 0%"></div>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Recommended size: 16x16 / 32x32 pixels.</p>
                        @error('favicon') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Logo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                        @php
                            $hasLogo = !empty($setting->logo);
                            $logoUrl = $hasLogo ? (str_starts_with($setting->logo, 'http') ? $setting->logo : asset($setting->logo)) : '';
                        @endphp
                        
                        <div id="logo-preview-container" class="{{ $hasLogo ? '' : 'hidden' }} mb-3 relative max-w-[200px] rounded border border-gray-200 p-3 bg-gray-50">
                            <img id="logo-preview" src="{{ $logoUrl }}" class="w-full h-auto object-contain">
                            <button type="button" id="remove-logo" class="absolute -top-2 -right-2 p-1 bg-red-500 text-white rounded-full hover:bg-red-600 shadow-md">
                                <i data-lucide="x" class="w-3 h-3"></i>
                            </button>
                        </div>

                        <div id="logo-placeholder" class="{{ $hasLogo ? 'hidden' : '' }} border-2 border-dashed border-gray-300 rounded-xl p-5 flex flex-col items-center justify-center text-gray-500 cursor-pointer hover:bg-indigo-50 hover:border-indigo-300 transition-colors">
                            <i data-lucide="image-plus" class="w-8 h-8 mb-2"></i>
                            <span class="text-sm text-center font-medium">Upload Logo Utama</span>
                        </div>
                        <input type="file" id="logo_input" class="hidden" accept=".png,.svg,.jpg,.webp">
                        <input type="hidden" name="logo" id="logo_url" value="{{ $setting->logo ?? '' }}">
                        
                        <div id="logo-progress-container" class="hidden mt-2 max-w-[200px]">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[10px] font-medium text-indigo-600">Uploading...</span>
                                <span id="logo-percentage" class="text-[10px] font-medium text-indigo-600">0%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-1">
                                <div id="logo-progress-bar" class="bg-indigo-600 h-1 rounded-full transition-all" style="width: 0%"></div>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Logo utama website (header).</p>
                        @error('logo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            @php
                $socials = old('social_media', $setting->social_media ?? []);
                $socials = collect($socials);
                
                // Check if it's the old key-value format (where values are strings)
                if ($socials->isNotEmpty() && is_string($socials->first())) {
                    $socials = $socials->map(fn($url, $platform) => [
                        'platform' => ucfirst($platform), 
                        'url' => $url
                    ])->values();
                } else {
                    $socials = $socials->values();
                }
            @endphp
            
            <div x-data="{ socials: {{ json_encode($socials) }} }">
                <div class="flex items-center justify-between mb-4 pb-2 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Social Media Links</h3>
                    <button type="button" @click="socials.push({platform: '', url: ''})" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium flex items-center gap-1">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i> Add New
                    </button>
                </div>
                
                @if($errors->has('social_media.*'))
                    <div class="mb-4 p-3 bg-red-50 text-red-700 text-sm rounded-lg border border-red-200">
                        Please check the social media fields. Ensure all platforms have names and valid URLs (starting with http:// or https://).
                    </div>
                @endif
                
                <div class="space-y-4">
                    <template x-for="(social, index) in socials" :key="index">
                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200 group">
                            <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Platform Name</label>
                                    <input type="text" :name="'social_media[' + index + '][platform]'" x-model="social.platform" required placeholder="e.g. Facebook"
                                           class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm text-sm px-3 py-2 border">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">URL Profile</label>
                                    <input type="url" :name="'social_media[' + index + '][url]'" x-model="social.url" required placeholder="https://..."
                                           class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm text-sm px-3 py-2 border">
                                </div>
                            </div>
                            <button type="button" @click="confirm('Are you sure?') && socials.splice(index, 1)" class="text-gray-400 hover:text-red-500 transition-colors mt-7" title="Delete">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                            </button>
                        </div>
                    </template>
                    
                    <div x-show="socials.length === 0" class="text-center py-8 text-gray-500 text-sm bg-gray-50 rounded-lg border border-dashed border-gray-300">
                        No social media links added yet. Click "Add New" to start.
                    </div>
                </div>
            </div>

            <!-- Custom Code -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Custom Code</h3>
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Custom Script / Meta Tags</label>
                    <textarea name="code" id="code" rows="4" 
                              class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm px-4 py-2 border font-mono text-sm"
                              placeholder="<script>...</script>">{{ old('code', $setting->code ?? '') }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">Code entered here will be injected into the website (e.g., Google Analytics).</p>
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-8 rounded-lg shadow-sm transition-colors">
                    Save Settings
                </button>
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

    async function getAuth() {
        const authResponse = await fetch("{{ route('imagekit.auth') }}", {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!authResponse.ok) throw new Error('Gagal mendapatkan token: ' + authResponse.status);
        return await authResponse.json();
    }

    // --- Template Upload Logic ---
    function setupImageKitUploader(prefix, folderPath) {
        const input = document.getElementById(prefix + '_input');
        const placeholder = document.getElementById(prefix + '-placeholder');
        const previewContainer = document.getElementById(prefix + '-preview-container');
        const previewImg = document.getElementById(prefix + '-preview');
        const removeBtn = document.getElementById('remove-' + prefix);
        const progressContainer = document.getElementById(prefix + '-progress-container');
        const progressBar = document.getElementById(prefix + '-progress-bar');
        const progressText = document.getElementById(prefix + '-percentage');
        const urlInput = document.getElementById(prefix + '_url');

        placeholder.addEventListener('click', () => input.click());

        input.addEventListener('change', async function(e) {
            const file = e.target.files[0];
            if (!file) return;

            progressContainer.classList.remove('hidden');
            progressBar.style.width = '0%';
            progressText.innerText = '0%';
            placeholder.classList.add('opacity-50', 'pointer-events-none');

            try {
                const authData = await getAuth();
                const result = await imagekit.upload({
                    file: file,
                    fileName: prefix + '_' + Date.now() + '_' + file.name.replace(/\s+/g, '_'),
                    folder: folderPath,
                    useUniqueFileName: true,
                    token: authData.token,
                    signature: authData.signature,
                    expire: parseInt(authData.expire),
                    onUploadProgress: function(evt) {
                        const percentage = Math.round((evt.loaded * 100) / evt.total);
                        progressBar.style.width = percentage + '%';
                        progressText.innerText = percentage + '%';
                    }
                });

                urlInput.value = result.url;
                previewImg.src = result.url;
                previewContainer.classList.remove('hidden');
                placeholder.classList.add('hidden');
                progressContainer.classList.add('hidden');
            } catch (err) {
                console.error('Upload failed:', err);
                alert('Upload gagal: ' + (err.message || 'Error tidak diketahui'));
                progressContainer.classList.add('hidden');
            } finally {
                placeholder.classList.remove('opacity-50', 'pointer-events-none');
                input.value = ''; // Reset input
            }
        });

        removeBtn.addEventListener('click', () => {
            urlInput.value = '';
            previewImg.src = '';
            previewContainer.classList.add('hidden');
            placeholder.classList.remove('hidden');
        });
    }

    // Initialize both uploaders
    setupImageKitUploader('fav', '/settings/favicon');
    setupImageKitUploader('logo', '/settings/logo');
</script>
@endpush
@endsection
