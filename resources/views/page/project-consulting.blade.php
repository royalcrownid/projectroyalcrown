<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Consulting - Royal Crown</title>
    
    @if(isset($setting) && $setting->code)
        {!! $setting->code !!}
    @endif

    @include('layouts.posthog')

    @if(isset($setting) && $setting->favicon)
        <link rel="icon" href="{{ asset($setting->favicon) }}">
    @endif
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Expert project consulting services by Royal Crown Indonesia. We help you choose the right materials for optimal performance, durability, and cost efficiency.">
    <meta name="keywords" content="Project Consulting, Construction Support, Material Analysis, UPVC Aluminum Solutions Indonesia">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Project Consulting - Royal Crown">
    <meta property="og:description" content="Professional project consulting from Royal Crown for precise, efficient, and durable construction material selection.">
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
        <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-white to-transparent opacity-20"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-gold/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-3xl mx-auto animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold"></span>
                    <span class="text-[10px] font-bold text-white tracking-widest uppercase">Expert Assistance</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 italic tracking-tight uppercase leading-none">
                    Project <br> <span class="text-gold">Consulting</span>
                </h1>
                <p class="text-lg md:text-xl text-blue-100 leading-relaxed font-light">
                    Transforming blueprints into masterpieces with strategic material selection and professional guidance.
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-24 bg-white relative -mt-10 rounded-t-[50px] z-20">
        <div class="container mx-auto px-6">
            <div class="max-w-6xl mx-auto space-y-24">
                
                <!-- Intro Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="space-y-8 animate-fade-in-up">
                        <h2 class="text-4xl font-black text-royal-blue uppercase italic tracking-tighter leading-tight"> Precision in <span class="text-gold">Selection</span></h2>
                        <div class="space-y-6 text-slate-600 text-lg leading-relaxed">
                            <p>
                                The success of a construction project is determined not only by design but also by precise material selection. Through our Project Consulting services, Royal Crown provides professional guidance to help you find the most suitable, efficient, and long-term material solutions.
                            </p>
                            <p>
                                Our team provides strategic analysis and recommendations for UPVC, Aluminum, and Piping Systems, tailored to your technical requirements, building functions, and quality standards.
                            </p>
                        </div>
                    </div>
                    <div class="relative group">
                        <div class="aspect-video bg-slate-100 rounded-[60px] overflow-hidden shadow-2xl skew-y-3 group-hover:skew-y-0 transition-all duration-700">
                            <img src="{{ asset('build/assets/fabrikasi.jpg') }}" alt="Consulting" class="w-full h-full object-cover">
                        </div>
                        <!-- Floating Card -->
                        <div class="absolute -bottom-10 -right-10 p-10 bg-white border border-slate-100 rounded-[40px] shadow-2xl max-w-xs animate-fade-in-up">
                             <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-gold/10 text-gold rounded-2xl flex items-center justify-center">
                                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                                </div>
                                <h4 class="font-bold text-royal-blue leading-tight uppercase italic tracking-tighter">Quality <br> Assurance</h4>
                             </div>
                             <p class="text-xs text-slate-500 font-medium">Ensuring every decision meets global industry standards.</p>
                        </div>
                    </div>
                </div>

                <!-- Value Proposition Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="p-10 bg-slate-50 rounded-[48px] border border-transparent hover:border-gold/20 hover:bg-white transition-all duration-500 hover:shadow-2xl hover:shadow-royal-blue/5">
                        <div class="w-14 h-14 bg-royal-blue text-white rounded-2xl flex items-center justify-center mb-8 shadow-lg shadow-royal-blue/20">
                            <i data-lucide="bar-chart-big" class="w-6 h-6"></i>
                        </div>
                        <h4 class="text-xl font-black text-royal-blue italic uppercase tracking-tighter mb-4">Optimal Performance</h4>
                        <p class="text-sm text-slate-500 leading-relaxed font-medium">Ensuring every material selection decision delivers maximum performance for your specific needs.</p>
                    </div>
                    <div class="p-10 bg-slate-50 rounded-[48px] border border-transparent hover:border-gold/20 hover:bg-white transition-all duration-500 hover:shadow-2xl hover:shadow-royal-blue/5">
                        <div class="w-14 h-14 bg-royal-blue text-white rounded-2xl flex items-center justify-center mb-8 shadow-lg shadow-royal-blue/20">
                            <i data-lucide="anvil" class="w-6 h-6"></i>
                        </div>
                        <h4 class="text-xl font-black text-royal-blue italic uppercase tracking-tighter mb-4">Superior Durability</h4>
                        <p class="text-sm text-slate-500 leading-relaxed font-medium">Material recommendations with superior durability for secure long-term building investments.</p>
                    </div>
                    <div class="p-10 bg-slate-50 rounded-[48px] border border-transparent hover:border-gold/20 hover:bg-white transition-all duration-500 hover:shadow-2xl hover:shadow-royal-blue/5">
                        <div class="w-14 h-14 bg-royal-blue text-white rounded-2xl flex items-center justify-center mb-8 shadow-lg shadow-royal-blue/20">
                            <i data-lucide="piggy-bank" class="w-6 h-6"></i>
                        </div>
                        <h4 class="text-xl font-black text-royal-blue italic uppercase tracking-tighter mb-4">Cost Efficiency</h4>
                        <p class="text-sm text-slate-500 leading-relaxed font-medium">Experience-based analysis for cost efficiency without ever compromising building quality.</p>
                    </div>
                </div>

                <!-- Commitment Section -->
                <div class="bg-royal-blue rounded-[64px] p-16 md:p-24 text-white relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                    <div class="max-w-3xl mx-auto text-center relative z-10">
                        <h3 class="text-3xl md:text-5xl font-black italic uppercase tracking-tighter mb-8 leading-none">Your Trusted <span class="text-gold">Planning Partner</span></h3>
                        <p class="text-blue-100 text-lg md:text-xl font-light leading-relaxed mb-12">
                            Royal Crown is committed to being your trusted partner at every stage of project planning, delivering material solutions that enhance the overall value and quality of your infrastructure.
                        </p>
                        <hr class="border-white/10 mb-12">
                        <p class="text-gold font-bold italic tracking-widest uppercase text-sm mb-10">Consult your project plan with us today</p>
                        <a href="{{ route('page.contact') }}" class="inline-flex items-center gap-4 px-12 py-6 bg-gold hover:bg-white hover:text-royal-blue text-white font-bold rounded-2xl transition-all shadow-2xl shadow-gold/20 italic tracking-widest uppercase text-xs">
                            Initiate Consultation <i data-lucide="message-square" class="w-5 h-5"></i>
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
