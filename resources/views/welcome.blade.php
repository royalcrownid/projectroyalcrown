
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PVC & uPVC Dengan Kualitas Kanada Harga Cina | Royal Crown</title>
    
    <meta name="description" content="Royal Crown specializes in high-quality PVC and uPVC products, providing antibacterial pipes, uPVC profiles, and modern door systems that are strong and durable. With high production standards and competitive pricing, Royal Crown is the ideal solution for residential, commercial, and industrial construction needs.">
    <meta name="keywords" content="PVC, u-PVC, Antibacterial Pipe, Antibacterial Piping, Profile, Door Systems, Affordable Pipes, Quality Pipes, Royal Crown, Pipe Manufacturer, u-PVC Indonesia, SNI PVC Pipe">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="PVC & uPVC Dengan Kualitas Kanada Harga Cina | Royal Crown">
    <meta property="og:description" content="Royal Crown specializes in high-quality PVC and uPVC products, providing antibacterial pipes, uPVC profiles, and modern door systems that are strong and durable. With high production standards and competitive pricing, Royal Crown is the ideal solution for residential, commercial, and industrial construction needs.">
    <meta property="og:image" content="{{ asset('seo/pixel.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="PVC & uPVC Dengan Kualitas Kanada Harga Cina | Royal Crown">
    <meta property="twitter:description" content="Royal Crown specializes in high-quality PVC and uPVC products, providing antibacterial pipes, uPVC profiles, and modern door systems that are strong and durable. With high production standards and competitive pricing, Royal Crown is the ideal solution for residential, commercial, and industrial construction needs.">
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
        
        /* Corporate Slider Animation */
        .scroller {
            mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
        }
        .scroller-inner {
            display: flex;
            gap: 4rem;
            width: max-content;
            animation: scroll 40s linear infinite;
        }
        @keyframes scroll {
            to { transform: translate(calc(-50% - 2rem)); }
        }
        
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

    <!-- Hero Section: Industrial & Clean -->
    <header class="relative h-[85vh] min-h-[600px] flex items-center overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('storage/projects/homebanner.jpg') }}" alt="Industrial Facility" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-royal-blue/95 via-royal-blue/80 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 w-full">
            <div class="max-w-5xl animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold"></span>
                    <span class="text-xs font-medium text-white tracking-wide uppercase">Welcome to Your Property Partner</span>
                </div>
                <h1 class="text-5xl lg:text-7xl font-bold text-white leading-tight tracking-tight mb-6">
                    Building Material Solutions |
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400"> Your Project Partner</span>
                </h1>
                <p class="text-xl text-blue-100 mb-10 leading-relaxed font-light border-l-4 border-gold pl-6 max-w-xl">
                    Official Importer of Royal Crown | Premium Aluminium, UPVC, and Piping Systems for every stage of construction.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('page.product') }}" class="px-8 py-4 bg-gold hover:bg-white hover:text-royal-blue text-white font-semibold transition-all rounded shadow-lg text-center">
                        Our Products
                    </a>
                    <a href="{{ route('page.history') }}" class="px-8 py-4 border border-white/30 hover:bg-white/10 text-white font-semibold transition-all rounded text-center backdrop-blur-sm">
                        Our History
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Projects / Portfolio Section -->
    <section id="portfolio" class="py-24 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                <div class="max-w-2xl">
                    <h2 class="text-royal-blue text-sm font-bold tracking-widest uppercase mb-3">Portfolio</h2>
                    <h3 class="text-4xl lg:text-5xl font-bold text-slate-800 leading-tight">Featured Projects</h3>
                    <p class="text-slate-600 mt-4 leading-relaxed text-lg border-l-4 border-gold pl-6">
                        Explore various flagship construction and infrastructure projects that trust Royal Crown's high-quality solutions for maximum durability.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('page.portofolio') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-royal-blue text-white font-semibold rounded-lg hover:bg-royal-dark transition-all shadow-lg">
                        All Projects <i data-lucide="layout-grid" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($projects as $project)
                    <div class="group relative bg-slate-200 rounded-3xl overflow-hidden aspect-[4/5] md:aspect-[3/4] shadow-sm hover:shadow-2xl transition-all duration-700">
                        @if($project->image_path)
                            <img src="{{ str_starts_with($project->image_path, 'http') ? $project->image_path : asset('storage/' . $project->image_path) }}" alt="{{ $project->name }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center bg-royal-blue/5">
                                <i data-lucide="image" class="w-12 h-12 text-royal-blue/20"></i>
                            </div>
                        @endif
                        
                        <!-- Overlay Gradient -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/20 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500"></div>
                        
                        <!-- Content -->
                        <div class="absolute inset-0 p-8 flex flex-col justify-end transform translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                            <h4 class="text-2xl font-bold text-white mb-2 leading-tight">{{ $project->name }}</h4>
                            <div class="w-12 h-1.5 bg-gold mb-2 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-700 origin-left"></div>
                        </div>
                    </div>
                @empty
                    <!-- Empty State Placeholder -->
                    <div class="col-span-full py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 text-center">
                        <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="layers" class="w-8 h-8 text-slate-300"></i>
                        </div>
                        <h4 class="text-xl font-bold text-slate-400">No Featured Portfolio Yet</h4>
                        <p class="text-slate-400 max-w-sm mx-auto mt-2">Stay tuned for updates on our latest high-profile construction projects.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CSR / Sustainability Section (Redesigned) -->
    <section id="sustainability" class="py-24 bg-slate-900 text-white relative overflow-hidden">
        <!-- Abstract Bg -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-royal-blue/10 skew-x-12 transform origin-top-right pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <!-- Content -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="px-3 py-1 bg-green-500/20 text-green-400 text-xs font-bold uppercase rounded border border-green-500/30">Sustainability Report 2024</span>
                    </div>
                    <h2 class="text-4xl lg:text-5xl font-bold mb-6">Responsibility in Action.</h2>
                    <p class="text-slate-300 text-lg leading-relaxed mb-8 font-light">
                        At Royal Crown, we don't just manufacture; we manage resources. Our commitment to a circular economy has significantly reduced our industrial waste footprint.
                    </p>
                    
                    <!-- The Counter Dashboard -->
                    <div class="bg-white/5 border border-white/10 rounded-lg p-8 backdrop-blur-sm">
                        <div class="flex items-end gap-2 mb-2">
                            <h3 class="text-6xl font-bold text-white" id="plastic-counter">0</h3>
                            <span class="text-2xl text-green-400 font-medium mb-2">+</span>
                        </div>
                        <p class="text-slate-400 uppercase text-xs tracking-widest font-bold">Plastic Bottles Diverted from Landfill</p>
                        <div class="w-full bg-white/10 h-1 mt-6 rounded-full overflow-hidden">
                            <div class="bg-green-500 h-full w-3/4 rounded-full"></div>
                        </div>
                    </div>
                </div>

                <!-- Slider for Partners -->
                <div class="lg:pl-10">
                    <p class="text-sm text-slate-400 mb-6 uppercase tracking-wider font-semibold">Ecological Partners & Certifications</p>
                    
                    <!-- Infinite Slider -->
                    <div class="scroller w-full overflow-hidden">
                        <div class="scroller-inner text-slate-400">
                            @forelse($certifications as $cert)
                                <div class="flex flex-col items-center gap-2 hover:text-white transition-colors">
                                    @if(Str::startsWith($cert->icon_path, 'http') || Str::contains($cert->icon_path, '/'))
                                        <img src="{{ Str::startsWith($cert->icon_path, 'http') ? $cert->icon_path : asset('storage/' . $cert->icon_path) }}" alt="{{ $cert->name }}" class="w-12 h-12 object-contain">
                                    @else
                                        <i data-lucide="{{ $cert->icon_path ?? 'certificate' }}" class="w-12 h-12"></i>
                                    @endif
                                    <span class="text-xs font-bold text-center">{{ $cert->name }}</span>
                                </div>
                            @empty
                                <!-- Fallback if no real data -->
                                <div class="flex flex-col items-center gap-2 opacity-50">
                                    <i data-lucide="award" class="w-12 h-12"></i>
                                    <span class="text-xs font-bold text-center">Certification</span>
                                </div>
                            @endforelse

                            <!-- Duplicates for loop -->
                            @foreach($certifications as $cert)
                                <div class="flex flex-col items-center gap-2 hover:text-white transition-colors">
                                    @if(Str::startsWith($cert->icon_path, 'http') || Str::contains($cert->icon_path, '/'))
                                        <img src="{{ Str::startsWith($cert->icon_path, 'http') ? $cert->icon_path : asset('storage/' . $cert->icon_path) }}" alt="{{ $cert->name }}" class="w-12 h-12 object-contain">
                                    @else
                                        <i data-lucide="{{ $cert->icon_path ?? 'certificate' }}" class="w-12 h-12"></i>
                                    @endif
                                    <span class="text-xs font-bold text-center">{{ $cert->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-12 p-6 bg-green-900/20 border border-green-500/20 rounded border-l-4 border-l-green-500">
                        <p class="text-sm text-green-100 italic">
                            "Innovation without sustainability is not progress. We are redefining how polymers serve the modern world."
                        </p>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Products Section -->
    <section id="solutions" class="py-24 bg-slate-50 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute top-0 left-0 w-64 h-64 bg-royal-blue/5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                <div class="max-w-xl">
                    <h2 class="text-royal-blue text-sm font-bold tracking-widest uppercase mb-3">Product Catalog</h2>
                    <h3 class="text-4xl font-bold text-slate-800 leading-tight">High-Performance Solutions</h3>
                </div>
                <a href="{{ route('page.catalogue') }}" class="group flex items-center gap-2 px-6 py-3 bg-white border border-slate-200 rounded-full text-slate-700 font-semibold hover:border-royal-blue hover:text-royal-blue transition-all shadow-sm">
                    View Full Catalog <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($products as $product)
                    <a href="{{ route('product.show', $product->slug) }}" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-gold/50 transition-all duration-500 hover:shadow-2xl hover:shadow-royal-blue/5 block">
                        <!-- Image Container -->
                        <div class="aspect-square overflow-hidden relative">
                            @if($product->image_path)
                                <img src="{{ str_starts_with($product->image_path, 'http') ? $product->image_path : asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                <div class="w-full h-full bg-slate-100 flex items-center justify-center">
                                    <i data-lucide="package" class="w-12 h-12 text-slate-300"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Product Info -->
                        <div class="p-6 text-center">
                            <h4 class="text-lg font-bold text-slate-800 line-clamp-1 capitalize mb-3 group-hover:text-royal-blue transition-all">{{ $product->name }}</h4>
                            
                            <div class="flex items-center justify-center gap-3">
                                <!-- Model Label -->
                                <span class="text-[10px] font-bold text-gold uppercase tracking-wider">{{ $product->model ?? 'Royal' }}</span>
                                
                                <!-- Dot Separator -->
                                <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                                
                                <!-- Colour Badge -->
                                <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-100 rounded-full px-2 py-0.5 group-hover:bg-royal-blue/5 group-hover:border-royal-blue/10 transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $product->colour ? 'bg-royal-blue' : 'bg-slate-300' }}"></span>
                                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">{{ $product->colour ?? 'Standard' }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <i data-lucide="package-search" class="w-12 h-12 text-slate-300 mx-auto mb-4"></i>
                        <p class="text-slate-400 italic">No featured products currently displayed.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Professional Contact Section -->
    <section id="contact" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                
                <div>
                    <h2 class="text-3xl font-bold text-royal-blue mb-4">Start Your Project</h2>
                    <p class="text-slate-600 mb-8">
                        Our engineering team is ready to assist with technical specifications and high-volume inquiries.
                    </p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-royal-light rounded flex items-center justify-center shrink-0 text-royal-blue">
                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-bold text-slate-800">Headquarters</h4>
                                <p class="text-sm text-slate-600">{{ $setting->location ?? "Kawasan Industri Pulogadung,\nJakarta 13930, Indonesia" }}</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-royal-light rounded flex items-center justify-center shrink-0 text-royal-blue">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-bold text-slate-800">Email Inquiries</h4>
                                <p class="text-sm text-slate-600">{{ $setting->email ?? 'sales@royalcrown.co.id' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-royal-light rounded flex items-center justify-center shrink-0 text-royal-blue">
                                <i data-lucide="phone" class="w-5 h-5"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-bold text-slate-800">Direct Contact</h4>
                                <p class="text-sm text-slate-600">{{ $setting->contact ?? '+62 21 555-0199' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-8 rounded-xl border border-gray-200">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    <form class="space-y-4" action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">First Name</label>
                                <input type="text" name="first_name" required class="w-full bg-white border border-gray-300 text-slate-800 rounded px-4 py-2 focus:outline-none focus:border-royal-blue focus:ring-1 focus:ring-royal-blue" placeholder="Budi">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Last Name</label>
                                <input type="text" name="last_name" required class="w-full bg-white border border-gray-300 text-slate-800 rounded px-4 py-2 focus:outline-none focus:border-royal-blue focus:ring-1 focus:ring-royal-blue" placeholder="Santoso">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Company Email</label>
                            <input type="email" name="email" required class="w-full bg-white border border-gray-300 text-slate-800 rounded px-4 py-2 focus:outline-none focus:border-royal-blue focus:ring-1 focus:ring-royal-blue" placeholder="name@company.com">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Subject</label>
                            <input type="text" name="subject" required class="w-full bg-white border border-gray-300 text-slate-800 rounded px-4 py-2 focus:outline-none focus:border-royal-blue focus:ring-1 focus:ring-royal-blue" placeholder="Inquiry Subject">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Message</label>
                            <textarea name="message" required rows="4" class="w-full bg-white border border-gray-300 text-slate-800 rounded px-4 py-2 focus:outline-none focus:border-royal-blue focus:ring-1 focus:ring-royal-blue" placeholder="Tell us about your project..."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-royal-blue text-white font-bold py-3 rounded hover:bg-royal-dark transition-colors shadow-lg mt-2">
                            Send Inquiry
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- Corporate Footer -->
    @include('layouts.home.footer')

    <!-- Scripts -->
    <script>
        lucide.createIcons();

        // Professional Counter Animation
        const observerOptions = { threshold: 0.5 };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateValue("plastic-counter", 0, {{ $plastic_count ?? 0 }}, 2000);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        const counterSection = document.getElementById('sustainability');
        if (counterSection) observer.observe(counterSection);

        function animateValue(id, start, end, duration) {
            const obj = document.getElementById(id);
            if (!obj) return;
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);
                // Formatting with comma for professional look (10,000)
                obj.innerHTML = value.toLocaleString('en-US'); 
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }
    </script>
</body>
</html>