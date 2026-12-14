<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partnership - Royal Crown</title>
    
    @if(isset($setting) && $setting->code)
        {!! $setting->code !!}
    @endif

    @include('layouts.posthog')

    @if(isset($setting) && $setting->favicon)
        <link rel="icon" href="{{ asset($setting->favicon) }}">
    @endif
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Join hands with Royal Crown Indonesia. We are looking for strategic partners to expand our reach and deliver excellence together.">
    <meta name="keywords" content="Partnership Royal Crown, Business Cooperation, Strategic Alliance Indonesia, Construction Partner">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Partnership - Royal Crown">
    <meta property="og:description" content="Join as a strategic partner of Royal Crown and grow your construction business with our network.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('seo/pixel.png') }}">
    @if(isset($base_url))
        <meta property="og:url" content="{{ $base_url }}">
        <link rel="canonical" href="{{ $base_url }}">
    @else
        <meta property="og:url" content="{{ url()->current() }}">
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Tailwind Config -->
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
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased overflow-x-hidden">

    @include('layouts.home.navbar')

    <!-- Hero Section -->
    <section class="relative pt-40 pb-32 bg-royal-blue overflow-hidden text-center">
        <!-- Background Image Layer -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('build/assets/lokasi.png') }}" alt="Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-royal-blue/80 backdrop-blur-[1px]"></div>
        </div>

        <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-white to-transparent opacity-20 z-0"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-gold/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 z-0"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-3xl mx-auto animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold"></span>
                    <span class="text-[10px] font-bold text-white tracking-widest uppercase">Collaborative Growth</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 italic tracking-tight uppercase leading-none">
                    Strategic <br> <span class="text-gold">Alliance</span>
                </h1>
                <p class="text-lg md:text-xl text-blue-100 leading-relaxed font-light">
                    Join the Royal Crown network and grow your business with our premium construction solutions.
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-24 bg-white relative -mt-10 rounded-t-[50px] z-20">
        <div class="container mx-auto px-6">
            <div class="max-w-6xl mx-auto space-y-32">
                
                <!-- 1. Fabricator Partnership -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                    <div class="space-y-8 animate-fade-in-up">
                        <div class="space-y-4">
                            <span class="text-gold font-bold text-lg tracking-tighter italic">01.</span>
                            <h2 class="text-4xl font-black text-royal-blue uppercase italic tracking-tighter">Fabricator <span class="text-gold">Partnership</span></h2>
                            <p class="text-slate-600 leading-relaxed text-lg">
                                Royal Crown opens partnership opportunities for fabricators who want to grow together. We provide high-quality construction materials such as UPVC, Aluminum, and Water Piping Systems for various residential to industrial projects.
                            </p>
                        </div>
                        
                        <div class="bg-royal-blue/5 p-8 rounded-[40px] border border-royal-blue/10">
                            <h3 class="font-bold text-royal-blue mb-6 uppercase tracking-widest text-sm">Partnership Benefits:</h3>
                            <div class="grid grid-cols-1 gap-6">
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-gold">
                                        <i data-lucide="package-check" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-sm">Access to Quality Products</h4>
                                        <p class="text-xs text-slate-500 mt-1">Trusted quality standards for UPVC, Aluminum, and Piping Systems.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-gold">
                                        <i data-lucide="tags" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-sm">Special Fabricator Pricing</h4>
                                        <p class="text-xs text-slate-500 mt-1">Competitive price offers exclusively for official partners.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-gold">
                                        <i data-lucide="settings-2" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-sm">Technical & Product Support</h4>
                                        <p class="text-xs text-slate-500 mt-1">Technical information assistance and project requirements consulting.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-gold">
                                        <i data-lucide="globe" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-sm">Wider Project Opportunities</h4>
                                        <p class="text-xs text-slate-500 mt-1">Get involved in various large-scale projects through the Royal Crown network.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-gold">
                                        <i data-lucide="handshake" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-sm">Long-term Cooperation</h4>
                                        <p class="text-xs text-slate-500 mt-1">Focus on sustainable, mutual professional business growth.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="relative group lg:mt-20">
                        <div class="aspect-[4/5] bg-slate-100 rounded-[60px] overflow-hidden shadow-2xl relative">
                            <img src="https://ik.imagekit.io/ulmmqacvb/simon.jpeg" alt="Fabricator" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-1000">
                            <div class="absolute inset-0 bg-gradient-to-t from-royal-blue/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </div>
                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-gold rounded-full flex items-center justify-center p-6 text-center shadow-xl animate-pulse">
                            <p class="text-white font-black text-xs uppercase leading-tight tracking-tighter italic">Premium Material Standards</p>
                        </div>
                    </div>
                </div>

                <!-- 2. Distributor Partnership -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                    <div class="lg:order-2 space-y-8">
                        <div class="space-y-4">
                            <span class="text-gold font-bold text-lg tracking-tighter italic">02.</span>
                            <h2 class="text-4xl font-black text-royal-blue uppercase italic tracking-tighter">Become Our <span class="text-gold">Distributor</span></h2>
                            <h4 class="text-xl font-bold text-slate-800">Grow Your Business With Royal Crown</h4>
                            <p class="text-slate-600 leading-relaxed text-lg">
                                Royal Crown opens opportunities for construction business actors to become official distributors. With us, you can bring high-quality, trusted material products to a wider market and enhance your business portfolio.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="p-6 border border-slate-100 rounded-3xl hover:border-gold/30 hover:bg-slate-50 transition-all">
                                <i data-lucide="award" class="w-6 h-6 text-gold mb-4"></i>
                                <h5 class="font-bold text-royal-blue text-sm mb-2">Premium Quality</h5>
                                <p class="text-xs text-slate-500">High-standard UPVC, Aluminum, and PPR products.</p>
                            </div>
                            <div class="p-6 border border-slate-100 rounded-3xl hover:border-gold/30 hover:bg-slate-50 transition-all">
                                <i data-lucide="bar-chart-3" class="w-6 h-6 text-gold mb-4"></i>
                                <h5 class="font-bold text-royal-blue text-sm mb-2">Competitive Pricing</h5>
                                <p class="text-xs text-slate-500">Attractive margins while remaining competitive in the market.</p>
                            </div>
                            <div class="p-6 border border-slate-100 rounded-3xl hover:border-gold/30 hover:bg-slate-50 transition-all">
                                <i data-lucide="megaphone" class="w-6 h-6 text-gold mb-4"></i>
                                <h5 class="font-bold text-royal-blue text-sm mb-2">Brand Support</h5>
                                <p class="text-xs text-slate-500">Promotional materials and catalogs for effective regional marketing.</p>
                            </div>
                            <div class="p-6 border border-slate-100 rounded-3xl hover:border-gold/30 hover:bg-slate-50 transition-all">
                                <i data-lucide="archive" class="w-6 h-6 text-gold mb-4"></i>
                                <h5 class="font-bold text-royal-blue text-sm mb-2">Stable Stock</h5>
                                <p class="text-xs text-slate-500">Organized distribution system ensures consistent product availability.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="lg:order-1 space-y-12">
                        <div class="relative group">
                            <div class="aspect-video bg-slate-100 rounded-[60px] overflow-hidden shadow-2xl">
                                <img src="{{ asset('build/assets/1732776789412725.jpg') }}" alt="Distributor" class="w-full h-full object-cover">
                            </div>
                        </div>

                        <div class="bg-royal-blue p-10 rounded-[48px] text-white shadow-2xl relative overflow-hidden">
                            <div class="absolute -top-10 -left-10 w-32 h-32 bg-white/5 rounded-full"></div>
                            <h3 class="text-xl font-bold mb-6 text-gold italic uppercase tracking-widest">Product Range</h3>
                            <ul class="space-y-4">
                                <li class="flex items-center gap-4 border-b border-white/10 pb-4">
                                    <span class="w-6 h-6 rounded-lg bg-gold/20 flex items-center justify-center text-gold text-[10px] font-bold">01</span>
                                    <span class="text-sm font-medium">UPVC Doors & Windows System</span>
                                </li>
                                <li class="flex items-center gap-4 border-b border-white/10 pb-4">
                                    <span class="w-6 h-6 rounded-lg bg-gold/20 flex items-center justify-center text-gold text-[10px] font-bold">02</span>
                                    <span class="text-sm font-medium">Aluminium Doors & Windows System</span>
                                </li>
                                <li class="flex items-center gap-4 border-b border-white/10 pb-4">
                                    <span class="w-6 h-6 rounded-lg bg-gold/20 flex items-center justify-center text-gold text-[10px] font-bold">03</span>
                                    <span class="text-sm font-medium">PPR Anti-Bacterial Piping System</span>
                                </li>
                                <li class="flex items-center gap-4">
                                    <span class="w-6 h-6 rounded-lg bg-gold/20 flex items-center justify-center text-gold text-[10px] font-bold">04</span>
                                    <span class="text-sm font-medium">Accessories & Supporting Systems</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Final CTA -->
                <div class="text-center bg-slate-50 rounded-[64px] p-16 md:p-24 border border-slate-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-royal-blue scale-x-0 group-hover:scale-x-100 transition-transform duration-700 origin-left"></div>
                    <div class="relative z-10 transition-colors duration-500 group-hover:text-white">
                        <h3 class="text-2xl md:text-3xl font-black italic uppercase tracking-tighter mb-8 group-hover:text-gold transition-colors">Join Our Network</h3>
                        <p class="text-slate-500 group-hover:text-blue-100 mb-12 max-w-xl mx-auto transition-colors">
                            Discover opportunities to develop your business with Royal Crown by bringing quality products to a wider market.
                        </p>
                        <a href="{{ route('page.contact') }}" class="inline-flex items-center gap-4 px-12 py-6 bg-royal-blue text-white group-hover:bg-gold group-hover:text-royal-blue font-bold rounded-2xl transition-all shadow-xl shadow-royal-blue/10 italic tracking-[0.2em] uppercase text-xs">
                            Apply for Partnership <i data-lucide="arrow-right" class="w-5 h-5"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    @include('layouts.home.footer')

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
