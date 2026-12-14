<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Royal Crown Indonesia</title>
    
    @if(isset($setting) && $setting->code)
        {!! $setting->code !!}
    @endif

    @include('layouts.posthog')

    @if(isset($setting) && $setting->favicon)
        <link rel="icon" href="{{ asset($setting->favicon) }}">
    @endif
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ $product->meta_description ?? ($product->name . ' from Royal Crown Industries, high-quality construction material solutions for your project.') }}">
    <meta name="keywords" content="{{ $product->meta_keywords ?? 'Royal Crown, Construction Products, Building Materials, UPVC, Aluminum, Water Pipe' }}">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="{{ $product->name }} - Royal Crown Industries">
    <meta property="og:description" content="{{ $product->meta_description ?? 'Royal Crown product solutions for your construction material needs.' }}">
    <meta property="og:type" content="product">
    <meta property="og:image" content="{{ asset('seo/pixel.png') }}">
    @if(isset($base_url))
        <meta property="og:url" content="{{ $base_url }}">
        <link rel="canonical" href="{{ $base_url }}">
    @else
        <meta property="og:url" content="{{ url()->current() }}">
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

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
                            DEFAULT: '#C5A059',
                            light: '#DBC18B',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- JSON-LD Schema: Product -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Product",
        "name": "{{ $product->name }}",
        "description": "{{ $product->meta_description ?? ($product->name . ' from Royal Crown Indonesia, high-quality construction material solutions.') }}",
        "brand": {
            "@type": "Brand",
            "name": "Royal Crown"
        },
        "category": "{{ $product->type ?? 'Building Material' }}",
        "image": "{{ str_starts_with($product->image_path, 'http') ? $product->image_path : (isset($product->image_path) ? asset('storage/' . $product->image_path) : asset('seo/pixel.png')) }}",
        "url": "{{ url()->current() }}",
        "offers": {
            "@type": "Offer",
            "url": "{{ url()->current() }}",
            "priceCurrency": "IDR",
            "availability": "https://schema.org/InStock",
            "seller": {
                "@type": "Organization",
                "name": "Royal Crown"
            }
        }
    }
    </script>
</head>
<body class="bg-white text-slate-800 antialiased">

    @include('layouts.home.navbar')

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 bg-slate-50 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Product Image -->
                <div class="relative group">
                    <div class="absolute -inset-4 bg-royal-blue/5 rounded-3xl blur-2xl group-hover:bg-royal-blue/10 transition-colors duration-500"></div>
                    <div class="relative aspect-square rounded-2xl overflow-hidden bg-white shadow-2xl border border-slate-100">
                        @if($product->image_path)
                            <img src="{{ str_starts_with($product->image_path, 'http') ? $product->image_path : asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-slate-100">
                                <i data-lucide="package" class="w-20 h-20 text-slate-300"></i>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Product Content -->
                <div class="flex flex-col">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-royal-blue/5 text-royal-blue rounded-full text-xs font-bold uppercase tracking-wider mb-6 w-fit">
                        <span class="w-2 h-2 rounded-full bg-gold animate-pulse"></span>
                        {{ $product->type }}
                    </div>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-slate-900 leading-tight mb-6">
                        {{ $product->name }}
                    </h1>
                    
                    <div class="grid grid-cols-2 gap-6 mb-8">
                        @if($product->model)
                        <div class="p-4 bg-white rounded-xl border border-slate-100 shadow-sm">
                            <span class="block text-xs text-slate-400 font-bold uppercase tracking-widest mb-1">Model</span>
                            <span class="text-slate-700 font-semibold">{{ $product->model }}</span>
                        </div>
                        @endif
                        @if($product->colour)
                        <div class="p-4 bg-white rounded-xl border border-slate-100 shadow-sm">
                            <span class="block text-xs text-slate-400 font-bold uppercase tracking-widest mb-1">Colour</span>
                            <span class="text-slate-700 font-semibold">{{ $product->colour }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed mb-10">
                        {!! \App\Support\HtmlSanitizer::clean($product->product_detail) !!}
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <a href="#contact" class="px-8 py-4 bg-royal-blue text-white font-bold rounded-lg shadow-lg hover:bg-royal-dark transition-all flex items-center gap-2">
                            Request Quotation <i data-lucide="send" class="w-4 h-4"></i>
                        </a>
                        <a href="{{ route('page.catalogue') }}" class="px-8 py-4 bg-white border border-slate-200 text-slate-700 font-bold rounded-lg shadow-sm hover:border-royal-blue hover:text-royal-blue transition-all flex items-center gap-2">
                            Back to Catalogue
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery Section -->
    @if($product->image_gallery && count($product->image_gallery) > 0)
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-slate-900 mb-10">Product Gallery</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($product->image_gallery as $image)
                <div class="aspect-square rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <img src="{{ str_starts_with($image, 'http') ? $image : asset('storage/' . $image) }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @include('layouts.home.footer')

    <script>
        lucide.createIcons();
    </script>
</body>
</html>