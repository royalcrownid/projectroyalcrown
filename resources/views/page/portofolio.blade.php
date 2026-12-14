<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Portfolio - Royal Crown</title>
    
    @if(isset($setting) && $setting->code)
        {!! $setting->code !!}
    @endif

    @include('layouts.posthog')

    @if(isset($setting) && $setting->favicon)
        <link rel="icon" href="{{ asset($setting->favicon) }}">
    @endif

    <!-- SEO Meta Tags -->
    <meta name="description" content="Royal Crown's premier project portfolio featuring various technical building material solutions for residential, commercial, and industrial projects.">
    <meta name="keywords" content="Project Portfolio, Royal Crown, Building Materials, UPVC, Aluminum, Water Pipes, Construction Projects">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Project Portfolio - Royal Crown">
    <meta property="og:description" content="View Royal Crown's premier project portfolio and find inspiration for the best building material solutions for your project.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('seo/pixel.png') }}">
    @if(isset($base_url))
        <meta property="og:url" content="{{ $base_url }}">
        <link rel="canonical" href="{{ $base_url }}">
    @else
        <meta property="og:url" content="{{ url()->current() }}">
        <link rel="canonical" href="{{ url()->current() }}">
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
        
        .hover-lift {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .hover-lift:hover {
            transform: translateY(-4px);
        }

        .portfolio-item:hover .portfolio-overlay {
            opacity: 1;
        }
        .portfolio-item:hover img {
            transform: scale(1.1);
        }
        
        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in-up {
            animation: fade-in-up 0.8s ease-out forwards;
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">

    @include('layouts.home.navbar')

    <!-- Hero Section -->
    <header class="relative h-[40vh] min-h-[350px] flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('storage/projects/homebanner.jpg') }}" alt="Portfolio Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-royal-blue/95 via-royal-blue/80 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 w-full">
            <div class="max-w-2xl animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold animate-pulse"></span>
                    <span class="text-xs font-bold text-white tracking-widest uppercase">Our Projects</span>
                </div>
                <h1 class="text-4xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight mb-4">
                    Flagship <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold via-white to-gold-light">Projects</span>
                </h1>
                <p class="text-lg text-blue-100 leading-relaxed font-light border-l-4 border-gold pl-6">
                    Inspiration and proof of our dedication in providing the best building material solutions for various construction scales.
                </p>
            </div>
        </div>
    </header>

    <!-- Portfolio Grid Section -->
    <section class="py-24 bg-slate-50 relative overflow-hidden">
        <!-- Background accents -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-royal-blue/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-gold/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/3"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
                <div class="max-w-xl">
                    <h2 class="text-gold text-sm font-black tracking-[0.3em] uppercase mb-4">Showcase Registry</h2>
                    <h3 class="text-4xl lg:text-5xl font-bold text-slate-900 leading-none">Project Registry</h3>
                    <div class="w-20 h-1.5 bg-royal-blue mt-6 rounded-full"></div>
                </div>
                <div class="inline-flex items-center gap-3 px-5 py-2.5 bg-white rounded-full shadow-sm border border-slate-200">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-royal-blue opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-royal-blue"></span>
                    </span>
                    <span class="text-slate-600 text-sm font-bold tracking-wide uppercase">
                        {{ $projects->count() }} Registered Projects
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($projects as $project)
                    <div class="group relative aspect-[4/3] rounded-3xl overflow-hidden bg-white shadow-lg hover:shadow-2xl transition-all duration-500 border border-slate-100">
                        @if($project->image_path)
                            <img src="{{ str_starts_with($project->image_path, 'http') ? $project->image_path : asset('storage/' . $project->image_path) }}" 
                                 alt="{{ $project->name }}" 
                                 class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-slate-100 flex items-center justify-center">
                                <i data-lucide="layers" class="w-12 h-12 text-slate-300"></i>
                            </div>
                        @endif

                        <!-- Premium Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-royal-dark/95 via-royal-dark/40 to-transparent opacity-60 group-hover:opacity-90 transition-opacity duration-500 flex flex-col justify-end p-8">
                            <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                <h4 class="text-white font-bold text-xl mb-3 leading-tight">
                                    {{ $project->name }}
                                </h4>
                                <div class="flex items-center gap-3">
                                    <div class="h-[2px] w-8 bg-gold rounded-full transform origin-left group-hover:scale-x-150 transition-transform duration-700"></div>
                                    <span class="text-gold-light text-[10px] font-black uppercase tracking-[0.2em] opacity-0 group-hover:opacity-100 transition-opacity duration-700 delay-100">Royal Crown Project</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-32 text-center bg-white rounded-[3rem] border-2 border-dashed border-slate-200">
                        <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-inner">
                            <i data-lucide="hard-drive-download" class="w-10 h-10 text-slate-300"></i>
                        </div>
                        <h4 class="text-2xl font-bold text-slate-400">Registry Empty</h4>
                        <p class="text-slate-400 mt-2 max-w-sm mx-auto">The list of construction projects will be updated soon to support your reference.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Professional CTA Section -->
    <section class="py-24 bg-royal-blue relative overflow-hidden">
        <!-- Decorative grid pattern -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 30px 30px;"></div>
        
        <div class="max-w-5xl mx-auto px-6 text-center relative z-10">
            <h2 class="text-4xl lg:text-5xl font-extrabold text-white mb-8 tracking-tight">Develop Your Project With Us</h2>
            <p class="text-royal-light/90 text-lg lg:text-xl mb-12 font-light max-w-3xl mx-auto leading-relaxed">
                Consult your technical building material needs with our expert team to get the most efficient, economical, and sustainable solutions.
            </p>
            <div class="flex flex-wrap justify-center gap-6">
                <a href="{{ route('page.contact') }}" class="px-10 py-5 bg-gold hover:bg-white hover:text-royal-blue text-white font-black rounded-2xl transition-all shadow-2xl hover:-translate-y-1 active:translate-y-0 tracking-wider">
                    FREE CONSULTATION
                </a>
                @if($setting && $setting->contact)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->contact) }}" target="_blank" class="px-10 py-5 bg-white/10 backdrop-blur-md hover:bg-white/20 text-white font-bold rounded-2xl transition-all border border-white/20 flex items-center gap-3 hover:-translate-y-1 active:translate-y-0">
                    <i data-lucide="message-circle" class="w-6 h-6 text-green-400"></i> CONTACT VIA WHATSAPP
                </a>
                @endif
            </div>
        </div>
    </section>

    @include('layouts.home.footer')

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
