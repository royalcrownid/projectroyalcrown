<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our History - Royal Crown</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Explore the history of Royal Crown's innovation. From its beginnings in Toronto to becoming a global leader in building products and polymer solutions.">
    <meta name="keywords" content="Royal Crown, Royal Crown History, Royal Crown Indonesia, Building Materials, PVC Pipe, Building Profiles, Construction Innovation, Building Products">
    <meta name="author" content="Royal Crown Indonesia">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('page.history') }}">
    <meta property="og:title" content="Our History - Royal Crown Indonesia">
    <meta property="og:description" content="Explore the history of Royal Crown's innovation. From its beginnings in Toronto to becoming a global leader in building products and polymer solutions.">
    <meta property="og:image" content="{{ asset('seo/pixel.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ route('page.history') }}">
    <meta property="twitter:title" content="Our History - Royal Crown Indonesia">
    <meta property="twitter:description" content="Explore the history of Royal Crown's innovation. From its beginnings in Toronto to becoming a global leader in building products and polymer solutions.">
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

    <!-- Hero Section: History -->
    <header class="relative h-[60vh] min-h-[400px] flex items-center overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <video autoplay muted loop playsinline class="w-full h-full object-cover">
                <source src="https://ik.imagekit.io/bfrfvbniv/1770696854415.mp4" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-gradient-to-r from-royal-blue/95 via-royal-blue/80 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 w-full">
            <div class="max-w-2xl animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold"></span>
                    <span class="text-xs font-medium text-white tracking-wide uppercase">Since 1970</span>
                </div>
                <h1 class="text-4xl lg:text-6xl font-bold text-white leading-tight tracking-tight mb-6">
                    Our Legacy of <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400">Excellence</span>
                </h1>
                <p class="text-lg text-blue-100 mb-10 leading-relaxed font-light border-l-2 border-gold pl-6">
                    From humble beginnings to a global leader in polymer solutions, our journey is defined by innovation and integrity.
                </p>
            </div>
        </div>
    </header>

    <!-- History Timeline Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-royal-blue text-sm font-bold tracking-widest uppercase mb-3">Our Journey</h2>
                <h3 class="text-3xl font-bold text-slate-800">Milestones of Innovation</h3>
            </div>

            <div class="relative max-w-4xl mx-auto">
                <!-- Vertical line connecting the dots -->
                <div class="absolute left-8 top-8 bottom-8 w-0.5 bg-gray-200 transform -translate-x-1/2"></div>

                <!-- 1970 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <!-- Badge with Year -->
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">1970</span>
                    </div>
                    <!-- Content -->
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">Beginnings in Toronto</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            Royal began in Toronto, Canada, laying the foundation for what would become a global leader in building products.
                        </p>
                    </div>
                </div>

                <!-- 1994 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">1994</span>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">Go Public</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            Royal Building Products went public on the Toronto Stock Exchange (TSE) and New York Stock Exchange (NYSE), marking a new era of growth.
                        </p>
                    </div>
                </div>

                <!-- 1997 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">1997</span>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">Leading Supplier in North America</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            Royal became the leading supplier of plastic building systems in North America, strengthening its market position.
                        </p>
                    </div>
                </div>

                <!-- 1998 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">1998</span>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">Expansion into China</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            Royal established a factory to produce high-quality plastic profiles in Shanghai, China, initiating its global expansion.
                        </p>
                    </div>
                </div>

                <!-- 2006 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">2006</span>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">GGC Acquires Royal</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            GGC acquired Royal, creating the most vertically integrated building products company in North America.
                        </p>
                    </div>
                </div>

                <!-- 2010 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">2010</span>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">Tianjin Factory Established</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            The Royal Tianjin factory was established as a strategic base for the Royal Canadian family in China.
                        </p>
                    </div>
                </div>

                <!-- 2012 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">2012</span>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">PPG Merger</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            GGC announced a merger with PPG Commodity Chemicals Divisions, further strengthening its global chemical and material portfolio.
                        </p>
                    </div>
                </div>

                <!-- 2013 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">2013</span>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">Axiall Corporation Formed</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            GGC became Axiall Corporation, listed on the NYSE under the ticker AXLL.
                        </p>
                    </div>
                </div>

                <!-- 2014 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">2014</span>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">Entry into the Pipe Business in China</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            Royal officially entered the piping business in China, further diversifying its product offerings in the region.
                        </p>
                    </div>
                </div>

                <!-- 2015 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">2015</span>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">Strategic Real Estate Partnerships</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            Royal achieved strategic partnerships with top 100 real estate companies, increasing its presence in large-scale global projects.
                        </p>
                    </div>
                </div>

                <!-- 2020 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">2020</span>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">Celebrating 50 Years</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            Royal reached its 50th anniversary, celebrating half a century of achievement and our relentless commitment to future innovation.
                        </p>
                    </div>
                </div>

                <!-- 2025 -->
                <div class="relative pl-24 mb-16 last:mb-0">
                    <div class="absolute left-0 top-0 w-16 h-16 rounded-full bg-[#1e3a8a] flex items-center justify-center z-10 border-4 border-white shadow-sm">
                        <span class="text-white font-bold text-sm tracking-tight text-center">2025</span>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">A Better Future in Indonesia</h4>
                        <p class="text-base text-slate-600 leading-relaxed font-light">
                            Entering the Indonesian market, PT Partner Properti was appointed as the sole importer for Indonesia, committed to continuing Royal Crown's legacy of excellence.
                        </p>
                    </div>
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
