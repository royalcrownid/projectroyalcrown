<!-- Top Bar (Business Info) -->
@php
    $setting = \App\Models\SettingWebsite::first();
@endphp
    

    <!-- Corporate Navbar -->
    <nav class="bg-royal-blue sticky top-0 z-50 shadow-xl border-b border-white/5">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Brand -->
                <a href="{{ route('home.index') }}" class="flex items-center gap-3">
                    @if($setting && $setting->logo)
                        <img src="{{ asset($setting->logo) }}" alt="{{ $setting->site_name }}" class="h-14 w-auto object-contain">
                    @else
                        <div class="w-10 h-10 bg-white rounded flex items-center justify-center">
                            <i data-lucide="crown" class="h-6 w-6 text-royal-blue fill-current"></i>
                        </div>
                    @endif
                </a>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home.index') }}" class="text-sm font-medium text-white/90 hover:text-white hover:border-b-2 border-gold pb-1 transition-all">Home</a>
                    <a href="{{ route('page.history') }}" class="text-sm font-medium text-white/90 hover:text-white hover:border-b-2 border-gold pb-1 transition-all">History</a>
                    <a href="{{ route('page.catalogue') }}" class="text-sm font-medium text-white/90 hover:text-white hover:border-b-2 border-gold pb-1 transition-all">Our Products</a>
                    <a href="{{ route('page.partnership') }}" class="text-sm font-medium text-white/90 hover:text-white hover:border-b-2 border-gold pb-1 transition-all">Partnership</a>
                    <a href="{{ route('page.project-consulting') }}" class="text-sm font-medium text-white/90 hover:text-white hover:border-b-2 border-gold pb-1 transition-all">Project Consulting</a>
                    
                    <!-- Search Icon -->
                    <button id="search-toggle" class="text-white/90 hover:text-gold transition-colors focus:outline-none ml-4">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Mobile Button -->
                <button class="md:hidden text-white" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                    <i data-lucide="menu" class="w-7 h-7"></i>
                </button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-royal-dark border-t border-white/10">
            <div class="px-4 py-4 space-y-2">
                <a href="{{ route('home.index') }}" class="block text-white py-2">Home</a>
                <a href="{{ route('page.history') }}" class="block text-white py-2">History</a>
                <a href="{{ route('page.catalogue') }}" class="block text-white py-2">Our Products</a>
                <a href="{{ route('page.partnership') }}" class="block text-white py-2">Partnership</a>
                <a href="{{ route('page.project-consulting') }}" class="block text-white py-2">Project Consulting</a>
            </div>
        </div>
    </nav>

    <!-- Search Overlay -->
    <div id="search-overlay" class="fixed inset-0 bg-slate-850/95 z-[60] hidden flex items-center justify-center opacity-0 transition-opacity duration-300">
        <div class="w-full max-w-3xl px-6 relative">
            <button id="search-close" class="absolute -top-20 right-0 md:-right-10 text-white hover:text-gold transition-colors">
                <i data-lucide="x" class="w-10 h-10"></i>
            </button>
            <form action="#" method="GET" class="relative">
                <input type="text" name="q" placeholder="Type to search..." class="w-full bg-transparent border-b-2 border-white/20 text-white text-3xl md:text-5xl py-6 focus:outline-none focus:border-gold placeholder-white/20 font-light">
                <button type="submit" class="absolute right-0 top-1/2 -translate-y-1/2 text-gold hover:text-white transition-colors">
                    <i data-lucide="arrow-right" class="w-8 h-8 md:w-12 md:h-12"></i>
                </button>
            </form>
            <p class="mt-4 text-white/40 text-sm">Press ESC to close</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchToggle = document.getElementById('search-toggle');
            const searchClose = document.getElementById('search-close');
            const searchOverlay = document.getElementById('search-overlay');
            const searchInput = searchOverlay.querySelector('input[name="q"]');
            
            function openSearch() {
                searchOverlay.classList.remove('hidden');
                // Small delay to allow display:block to apply before opacity transition
                setTimeout(() => {
                    searchOverlay.classList.remove('opacity-0');
                    if(searchInput) searchInput.focus();
                }, 10);
                document.body.style.overflow = 'hidden'; // Prevent scrolling
            }

            function closeSearch() {
                searchOverlay.classList.add('opacity-0');
                setTimeout(() => {
                    searchOverlay.classList.add('hidden');
                }, 300);
                document.body.style.overflow = ''; // Restore scrolling
            }

            if(searchToggle) searchToggle.addEventListener('click', (e) => {
                e.preventDefault();
                openSearch();
            });
            
            if(searchClose) searchClose.addEventListener('click', (e) => {
                e.preventDefault();
                closeSearch();
            });

            // Close on escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !searchOverlay.classList.contains('hidden')) {
                    closeSearch();
                }
            });
        });
    </script>