<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Royal Crown Indonesia</title>
    
    @if(isset($setting) && $setting->code)
        {!! $setting->code !!}
    @endif

    @include('layouts.posthog')

    @if(isset($setting) && $setting->favicon)
        <link rel="icon" href="{{ asset($setting->favicon) }}">
    @endif
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Reach out to Royal Crown Indonesia for product inquiries, technical support, or business partnerships. We are ready to assist with your construction and industrial needs.">
    <meta name="keywords" content="Contact Royal Crown, Pipe PVC Contact, Sales Support, Industrial Solutions Indonesia">
    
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
        .hover-lift { transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .hover-lift:hover { transform: translateY(-5px); }
    </style>

    <!-- JSON-LD Schema: Organization + LocalBusiness -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": ["Organization", "LocalBusiness"],
        "name": "Royal Crown",
        "url": "{{ url()->current() }}",
        "telephone": "{{ $setting->contact ?? '(+62) 818-883-588' }}",
        "email": "{{ strtolower($setting->email ?? 'info@royalcrown.id') }}",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "{{ $setting->location ?? 'Jl. Ki Mangunsarkoro No.36, Karangkidul, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50136' }}",
            "addressLocality": "Semarang",
            "addressRegion": "Jawa Tengah",
            "postalCode": "50136",
            "addressCountry": "ID"
        },
        "sameAs": [
            "https://royalcrown.id",
            "https://share.google/ddK8tEqwkDx4CwMOt"
        ]
    }
    </script>
</head>
<body class="bg-white text-slate-800 antialiased overflow-x-hidden">

    @include('layouts.home.navbar')

    <!-- Hero Section: Professional Light -->
    <section class="relative pt-40 pb-32 bg-royal-blue overflow-hidden text-center">
        <!-- Background Elements -->
        <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-white to-transparent opacity-20"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-gold/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-3xl mx-auto animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold"></span>
                    <span class="text-[10px] font-bold text-white tracking-widest uppercase">Reach Out to Us</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 italic tracking-tight uppercase">
                    Kontak <span class="text-gold">Royal Crown Indonesia</span>
                </h1>
                <p class="text-lg md:text-xl text-blue-100 leading-relaxed font-light">
                    Providing high-quality solutions for your industrial and building needs across Indonesia.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Navigation -->
    <section class="py-24 bg-white relative -mt-10 rounded-t-[50px] z-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-xs font-bold text-gold uppercase tracking-[0.3em] mb-3">Direct Channels</h2>
                <h3 class="text-3xl md:text-4xl font-black text-royal-blue italic uppercase tracking-tighter">Connecting Excellence</h3>
            </div>

            <!-- Integrated Dynamic Contact Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-10 max-w-7xl mx-auto mb-24">
                @foreach($contacts as $contact)
                    <div class="group relative flex flex-col p-10 bg-white border border-slate-100 rounded-[40px] hover:shadow-2xl hover:shadow-royal-blue/10 transition-all duration-500 hover:border-gold/20 animate-fade-in-up">
                        <div class="flex items-start justify-between mb-8">
                            <div class="w-16 h-16 bg-royal-blue/5 text-royal-blue rounded-[24px] flex items-center justify-center group-hover:bg-royal-blue group-hover:text-white transition-all duration-300">
                                @if(str_contains(strtolower($contact->type), 'head'))
                                    <i data-lucide="building-2" class="w-7 h-7"></i>
                                @else
                                    <i data-lucide="map-pin" class="w-7 h-7"></i>
                                @endif
                            </div>
                            <span class="px-4 py-1.5 bg-gold/5 text-gold text-[10px] font-bold rounded-full border border-gold/10 tracking-widest uppercase">
                                {{ $contact->type }}
                            </span>
                        </div>
                        
                        <div class="space-y-6 flex-grow">
                            <div>
                                <h4 class="text-2xl font-black text-royal-blue italic uppercase tracking-tighter mb-4">{{ $contact->name }}</h4>
                                <div class="flex gap-4 items-start text-slate-500 leading-relaxed">
                                    <i data-lucide="map" class="w-5 h-5 text-slate-300 mt-1 flex-shrink-0"></i>
                                    <p class="text-sm font-medium">{{ $contact->address }}</p>
                                </div>
                            </div>
                            
                            <div class="pt-6 border-t border-slate-50 space-y-4">
                                <a href="mailto:{{ $contact->email_contact }}" class="flex items-center gap-4 group/item">
                                    <div class="w-10 h-10 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover/item:text-royal-blue group-hover/item:border-royal-blue/20 transition-all">
                                        <i data-lucide="mail" class="w-4 h-4"></i>
                                    </div>
                                    <span class="text-slate-900 font-bold text-sm tracking-tight">{{ strtolower($contact->email_contact) }}</span>
                                </a>
                                
                                <a href="tel:{{ $contact->phone }}" class="flex items-center gap-4 group/item">
                                    <div class="w-10 h-10 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover/item:text-royal-blue group-hover/item:border-royal-blue/20 transition-all">
                                        <i data-lucide="phone" class="w-4 h-4"></i>
                                    </div>
                                    <span class="text-slate-900 font-bold text-sm tracking-tight">{{ $contact->phone }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Map Section -->
            <div class="max-w-6xl mx-auto">
                <div class="rounded-[40px] overflow-hidden border border-slate-100 shadow-2xl shadow-royal-blue/5 bg-slate-50 relative group">
                    <div class="h-[450px] w-full">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.146678631869!2d110.42680907587687!3d-6.991999268478217!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708d2484250397%3A0x50b8d4da8618c909!2sSentraland%20Mall!5e0!3m2!1sid!2sid!4v1774600140355!5m2!1sid!2sid" 
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                    <div class="absolute inset-x-8 bottom-8 p-6 bg-white/95 backdrop-blur-md rounded-2xl border border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 shadow-xl">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-royal-blue text-white rounded-xl flex items-center justify-center">
                                <i data-lucide="navigation" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h5 class="text-sm font-bold text-slate-900">Visit Our Strategic Base</h5>
                                <p class="text-xs text-slate-500 font-medium tracking-wide">Semarang, Central Java, Indonesia</p>
                            </div>
                        </div>
                        <a href="https://maps.google.com" target="_blank" class="px-6 py-3 bg-royal-blue hover:bg-royal-dark text-white text-xs font-bold rounded-xl transition-all shadow-lg shadow-royal-blue/20">
                            GET DIRECTIONS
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

    <!-- JSON-LD Schema: FAQPage (AEO / AI Search Optimization) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "Bagaimana cara menghubungi Royal Crown?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Anda dapat menghubungi Royal Crown melalui telepon (+62) 818-883-588 atau email info@royalcrown.id. Kantor pusat berada di Semarang, dengan cabang di Solo dan Yogyakarta."
                }
            },
            {
                "@type": "Question",
                "name": "Di mana lokasi kantor Royal Crown?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Kantor pusat: Jl. Ki Mangunsarkoro No.36, Karangkidul, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50136. Cabang Solo: Center Point Solo, Jl. Slamet Riyadi No. 373. Cabang Yogyakarta: Jl. Magelang No. 32-34."
                }
            },
            {
                "@type": "Question",
                "name": "Apakah Royal Crown menyediakan konsultasi proyek?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Ya, Royal Crown menyediakan konsultasi proyek untuk kebutuhan bahan bangunan PVC & uPVC. Kunjungi https://royalcrown.id/project-consulting atau kontak langsung melalui telepon dan email."
                }
            },
            {
                "@type": "Question",
                "name": "Apakah Royal Crown menerima partnership?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Ya, Royal Crown membuka peluang partnership untuk distributor dan mitra bisnis. Kunjungi https://royalcrown.id/partnership untuk informasi selengkapnya."
                }
            }
        ]
    }
    </script>
</body>
</html>
