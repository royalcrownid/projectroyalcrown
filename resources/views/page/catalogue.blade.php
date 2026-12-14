<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog UPVC | Pipa | Profile | Sistem - Royal Crown</title>
    
    <meta name="description" content="Explore Royal Crown's complete product catalogue: anti-bacterial PVC/uPVC pipes, premium uPVC profiles, and innovative plumbing systems for your construction solutions.">
    <meta name="keywords" content="Pipe Catalogue, uPVC Products, Anti-Bacterial Pipe, Royal Crown Catalogue, Construction Materials, SNI PVC Pipe">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Katalog UPVC | Pipa | Profile | Sistem - Royal Crown">
    <meta property="og:description" content="Explore Royal Crown's complete product catalogue: anti-bacterial PVC/uPVC pipes, premium uPVC profiles, and innovative plumbing systems for your construction solutions.">
    <meta property="og:image" content="{{ asset('seo/pixel.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="Katalog UPVC | Pipa | Profile | Sistem - Royal Crown">
    <meta property="twitter:description" content="Explore Royal Crown's complete product catalogue: anti-bacterial PVC/uPVC pipes, premium uPVC profiles, and innovative plumbing systems for your construction solutions.">
    <meta property="twitter:image" content="{{ asset('seo/pixel.png') }}">

    @if(isset($setting) && $setting->code)
        {!! $setting->code !!}
    @endif

    @include('layouts.posthog')

    @if(isset($setting) && $setting->favicon)
        <link rel="icon" href="{{ asset($setting->favicon) }}">
    @endif
    
    <!-- Google Fonts: Plus Jakarta Sans for a modern corporate look -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        royal: {
                            blue: '#004386',
                            dark: '#002F5D',
                            light: '#E6F0FA',
                        },
                        gold: {
                            DEFAULT: '#C5A059', // Muted Gold for elegance
                            light: '#DBC18B',
                        },
                        slate: {
                            850: '#151F2E', // Deep industrial dark
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    letterSpacing: {
                        tightest: '-.025em',
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Modern Hover Effects */
        .hover-lift {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .hover-lift:hover {
            transform: translateY(-4px);
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">

    @include('layouts.home.navbar')

    <!-- Hero Section: Catalogue -->
    <header class="relative h-[50vh] min-h-[400px] flex items-center overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('build/assets/banner2.jpg') }}" alt="Catalogue Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-royal-blue/95 via-royal-blue/80 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 w-full">
            <div class="max-w-2xl animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold"></span>
                    <span class="text-xs font-medium text-white tracking-wide uppercase">Product Catalogue</span>
                </div>
                <h1 class="text-4xl lg:text-6xl font-bold text-white leading-tight tracking-tight mb-6">
                    Katalog Produk <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400">UPVC & PVC Indonesia</span>
                </h1>
                <p class="text-lg text-blue-100 mb-10 leading-relaxed font-light border-l-2 border-gold pl-6">
                    Explore our comprehensive range of high-quality building products designed for durability and excellence.
                </p>
            </div>
        </div>
    </header>

    <!-- Catalogue Section -->
    <section class="py-24 bg-white" x-data="{ activeTab: 'All' }">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-royal-blue text-sm font-bold tracking-widest uppercase mb-3">Our Products</h2>
                <h3 class="text-3xl font-bold text-slate-800">Premium Building Solutions</h3>
                
                <!-- Tab Filters -->
                <div class="mt-10 flex flex-wrap justify-center gap-3">
                    @php
                        $types = ['All', 'Pipe', 'Profile', 'System'];
                    @endphp
                    @foreach($types as $type)
                        <button 
                            @click="activeTab = '{{ $type }}'"
                            :class="activeTab === '{{ $type }}' 
                                ? 'bg-royal-blue text-white shadow-lg shadow-royal-blue/20' 
                                : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="px-8 py-3 rounded-full text-sm font-bold transition-all duration-300 active:scale-95"
                        >
                            {{ $type }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($products as $product)
                    <div 
                        x-show="activeTab === 'All' || activeTab === '{{ $product->type }}'"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        class="bg-slate-50 rounded-xl overflow-hidden shadow-lg border border-slate-100 hover:shadow-xl transition-shadow duration-300 hover-lift"
                    >
                        <div class="h-64 bg-slate-200 flex items-center justify-center overflow-hidden relative group">
                            @if($product->image_path)
                                <img src="{{ str_starts_with($product->image_path, 'http') ? $product->image_path : asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @else
                                <i data-lucide="package" class="w-12 h-12 text-slate-300"></i>
                            @endif
                            <!-- Type Badge overlay -->
                            <div class="absolute top-4 right-4 px-3 py-1 bg-white/90 backdrop-blur-sm rounded-full text-[10px] font-bold text-royal-blue uppercase tracking-wider shadow-sm">
                                {{ $product->type }}
                            </div>
                        </div>
                        <div class="p-6">
                            <h4 class="text-xl font-bold text-royal-blue mb-2">{{ $product->name }}</h4>
                            <p class="text-slate-600 mb-4 line-clamp-2 text-sm">{{ Str::limit(strip_tags($product->product_detail), 120) }}</p>
                            <a href="{{ route('product.show', $product->slug) }}" class="inline-flex items-center text-gold font-bold hover:text-gold-light transition-colors group">
                                View Details 
                                <i data-lucide="arrow-right" class="ml-2 w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <!-- Empty State for No Products at All -->
                    <div class="col-span-full py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 text-center">
                        <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="package-search" class="w-8 h-8 text-slate-300"></i>
                        </div>
                        <h4 class="text-xl font-bold text-slate-400">No Products Available</h4>
                        <p class="text-slate-400 max-w-sm mx-auto mt-2">Nantikan koleksi produk unggulan kami segera.</p>
                    </div>
                @endforelse

                <!-- Empty State for Filtered Results -->
                <div 
                    x-show="activeTab !== 'All' && !Array.from($el.parentElement.children).some(child => child.style.display !== 'none' && child !== $el)"
                    class="col-span-full py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 text-center"
                    style="display: none;"
                >
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="search-x" class="w-8 h-8 text-slate-300"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-400">No products found in this category</h4>
                    <p class="text-slate-400 max-w-sm mx-auto mt-2">Silakan pilih kategori lain atau kembali ke 'All'.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Corporate Footer -->
    @include('layouts.home.footer')

    <!-- Scripts -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>