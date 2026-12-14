<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career | {{ $setting->site_name ?? 'Royal Crown Indonesia' }}</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Explore career opportunities at {{ $setting->site_name ?? 'Royal Crown' }}. Join our team and build your future with us.">
    <meta name="keywords" content="career, jobs, hiring, {{ $setting->site_name ?? 'Royal Crown' }}, vacancies, work">
    <meta name="author" content="{{ $setting->site_name ?? 'Royal Crown' }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Career | {{ $setting->site_name ?? 'Royal Crown Indonesia' }}">
    <meta property="og:description" content="Explore career opportunities at {{ $setting->site_name ?? 'Royal Crown' }}. Join our team and build your future with us.">
    @if(isset($setting) && $setting->logo)
    <meta property="og:image" content="{{ asset('storage/' . $setting->logo) }}">
    @endif

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="Career | {{ $setting->site_name ?? 'Royal Crown Indonesia' }}">
    <meta property="twitter:description" content="Explore career opportunities at {{ $setting->site_name ?? 'Royal Crown' }}. Join our team and build your future with us.">
    @if(isset($setting) && $setting->logo)
    <meta property="twitter:image" content="{{ asset('storage/' . $setting->logo) }}">
    @endif
    
    @if(isset($setting) && $setting->code)
        {!! $setting->code !!}
    @endif

    @include('layouts.posthog')

    @if(isset($setting) && $setting->favicon)
        <link rel="icon" href="{{ asset('storage/' . $setting->favicon) }}">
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
                        },
                        slate: {
                            850: '#151F2E',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('layouts.home.navbar')

    <!-- Header Section -->
    <div class="relative bg-royal-blue py-20 lg:py-24 overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-1/2 -right-1/2 w-full h-full bg-gradient-to-b from-white/10 to-transparent rotate-12 transform scale-150"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h1 class="text-4xl lg:text-5xl font-bold text-white mb-4">Join Our Team</h1>
            <p class="text-lg text-blue-100 max-w-2xl mx-auto">
                Build your future with Royal Crown. Explore our current openings and become part of our legacy.
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-grow py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            
            <div class="space-y-6">
                @forelse($careers as $career)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 hover:shadow-md transition-shadow duration-300 flex flex-col md:flex-row md:items-center justify-between gap-6 group">
                        
                        <!-- Job Info -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="px-3 py-1 bg-royal-light text-royal-blue text-xs font-semibold rounded-full">
                                    {{ $career->categoryCareer->name ?? 'General' }}
                                </span>
                                @if($career->expired)
                                    <span class="flex items-center gap-1 text-xs text-gray-500">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                        Ends {{ $career->expired->format('M d, Y') }}
                                    </span>
                                @endif
                            </div>
                            
                            <h2 class="text-xl font-bold text-slate-800 mb-2 group-hover:text-royal-blue transition-colors">
                                <a href="{{ route('career.show', $career->slug) }}">
                                    {{ $career->name }}
                                </a>
                            </h2>
                            
                            <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-gray-600">
                                @if(isset($career->decs['location']))
                                    <span class="flex items-center gap-1.5">
                                        <i data-lucide="map-pin" class="w-4 h-4 text-gray-400"></i>
                                        {{ $career->decs['location'] }}
                                    </span>
                                @endif
                                @if(isset($career->decs['type']))
                                    <span class="flex items-center gap-1.5">
                                        <i data-lucide="briefcase" class="w-4 h-4 text-gray-400"></i>
                                        {{ $career->decs['type'] }}
                                    </span>
                                @endif
                                @if(isset($career->decs['experience']))
                                    <span class="flex items-center gap-1.5">
                                        <i data-lucide="award" class="w-4 h-4 text-gray-400"></i>
                                        {{ $career->decs['experience'] }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Action -->
                        <div class="flex-shrink-0">
                            <a href="{{ route('career.show', $career->slug) }}" class="inline-flex items-center justify-center w-full md:w-auto px-6 py-3 bg-white border-2 border-royal-blue text-royal-blue font-semibold rounded-lg hover:bg-royal-blue hover:text-white transition-all duration-300">
                                View Details
                                <i data-lucide="arrow-right" class="w-4 h-4 ml-2"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
                        <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="search-x" class="w-10 h-10 text-gray-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Openings Available</h3>
                        <p class="text-gray-500 max-w-md mx-auto">
                            We currently don't have any open positions. Please check back later or follow us on social media for updates.
                        </p>
                    </div>
                @endforelse

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $careers->links() }}
                </div>
            </div>

        </div>
    </main>

    @include('layouts.home.footer')

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
