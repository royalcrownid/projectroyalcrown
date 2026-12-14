@php
    $setting = \App\Models\SettingWebsite::first();
@endphp

<footer class="bg-royal-blue text-white pt-12 pb-8 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 mb-8">
            <!-- Brand & Social -->
            <div class="lg:col-span-4 space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('storage/projects/logo_footer.png') }}" alt="{{ $setting->site_name ?? 'Royal Crown' }}" class="h-20 w-auto object-contain">
                </div>
                
                <p class="text-blue-100/90 text-sm font-medium">
                    SINCE1970 / BUILDING A BETTER WORLD
                </p>

                <div class="flex gap-4">
                    <a href="#" class="text-white hover:text-gold transition-colors">
                        <i data-lucide="facebook" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="text-white hover:text-gold transition-colors">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="text-white hover:text-gold transition-colors">
                        <i data-lucide="linkedin" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="lg:col-span-4 lg:pl-12">
                <h5 class="text-white font-bold text-lg mb-6">Quick Links</h5>
                <div class="grid grid-cols-2 gap-x-8 gap-y-3 text-sm font-medium text-blue-100/70">
                    <ul class="space-y-3">
                        <li><a href="{{ route('page.catalogue') }}" class="hover:text-white transition-colors">Products</a></li>
                        <li><a href="{{ route('page.blog') }}" class="hover:text-white transition-colors">Blog</a></li>
                    </ul>
                    <ul class="space-y-3">
                        
                        <li><a href="{{ route('page.history') }}" class="hover:text-white transition-colors">Our Story</a></li>
                        <li><a href="{{ route('page.contact') }}" class="hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="{{ Route::has('page.careers') ? route('page.careers') : '#' }}" class="hover:text-white transition-colors">Careers</a></li>
                    </ul>
                </div>
            </div>

            <!-- Get In Touch -->
            <div class="lg:col-span-4 lg:pl-12">
                <h5 class="text-white font-bold text-lg mb-6">Get In Touch</h5>
                <ul class="space-y-4 text-sm font-medium text-blue-100/70">
                    <li class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 text-blue-200 shrink-0 mt-0.5"></i>
                        <span class="leading-relaxed">
                            {!! nl2br(e($setting->location ?? 'Sentraland Building\nJl. Ki Mangunsarkoro No.36, Karangkidul, Kec. Semarang Tengah,\nKota Semarang, Jawa Tengah 50136')) !!}
                        </span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-5 h-5 text-blue-200 shrink-0"></i>
                        <span>{{ $setting->contact ?? '(+62) 818-883-588' }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-5 h-5 text-blue-200 shrink-0"></i>
                        <span>{{ strtolower($setting->email ?? 'info@royalcrown.id') }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 text-blue-200 shrink-0 mt-0.5"></i>
                        <a href="https://share.google/ddK8tEqwkDx4CwMOt" target="_blank" class="text-gold hover:text-white transition-colors">Google Business Profile</a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="border-t border-white/10 pt-6 flex flex-col md:flex-row justify-between items-center gap-4 text-sm font-medium text-blue-100/50">
            <p>&copy; {{ date('Y') }} {{ $setting->site_name ?? 'Royal Crown' }}. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                <a href="#" class="hover:text-white transition-colors">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>


