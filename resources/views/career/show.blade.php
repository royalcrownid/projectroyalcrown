<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $career->name }} | {{ $setting->site_name ?? 'Royal Crown Indonesia' }}</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($career->decs['description'] ?? 'Join our team as ' . $career->name . ' at ' . ($setting->site_name ?? 'Royal Crown')), 160) }}">
    <meta name="keywords" content="{{ $career->name }}, career, jobs, hiring, {{ $setting->site_name ?? 'Royal Crown' }}, {{ $career->categoryCareer->name ?? 'job' }}">
    <meta name="author" content="{{ $setting->site_name ?? 'Royal Crown' }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $career->name }} | {{ $setting->site_name ?? 'Royal Crown Indonesia' }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($career->decs['description'] ?? 'Join our team as ' . $career->name . ' at ' . ($setting->site_name ?? 'Royal Crown')), 160) }}">
    @if($career->banner_image)
    <meta property="og:image" content="{{ str_starts_with($career->banner_image, 'http') ? $career->banner_image : asset('storage/' . $career->banner_image) }}">
    @elseif(isset($setting) && $setting->logo)
    <meta property="og:image" content="{{ asset('storage/' . $setting->logo) }}">
    @endif

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="{{ $career->name }} | {{ $setting->site_name ?? 'Royal Crown Indonesia' }}">
    <meta property="twitter:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($career->decs['description'] ?? 'Join our team as ' . $career->name . ' at ' . ($setting->site_name ?? 'Royal Crown')), 160) }}">
    @if($career->banner_image)
    <meta property="twitter:image" content="{{ str_starts_with($career->banner_image, 'http') ? $career->banner_image : asset('storage/' . $career->banner_image) }}">
    @elseif(isset($setting) && $setting->logo)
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
        .prose h3 { color: #151F2E; font-weight: 700; font-size: 1.25rem; margin-top: 2em; margin-bottom: 0.75em; }
        .prose p { color: #4B5563; margin-bottom: 1em; line-height: 1.7; }
        .prose ul { list-style-type: disc; padding-left: 1.5em; margin-bottom: 1.5em; color: #4B5563; }
        .prose li { margin-bottom: 0.5em; }
    </style>
</head>
<body class="bg-gray-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('layouts.home.navbar')

    <!-- Breadcrumb / Header -->
    <div class="bg-royal-blue pt-24 pb-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-blue-200 text-sm mb-4 flex items-center gap-2">
                <a href="{{ route('home.index') }}" class="hover:text-white transition-colors">Home</a>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <a href="{{ route('page.careers') }}" class="hover:text-white transition-colors">Careers</a>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <span class="text-white truncate max-w-xs">{{ $career->name }}</span>
            </div>
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold text-white mb-4">
                        {{ $career->name }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-4 md:gap-6 text-blue-100 text-sm">
                        <span class="flex items-center gap-2 px-3 py-1 bg-white/10 rounded-full">
                            <i data-lucide="folder" class="w-4 h-4 text-gold"></i>
                            {{ $career->categoryCareer->name ?? 'General' }}
                        </span>
                        @if(isset($career->decs['location']))
                            <span class="flex items-center gap-2">
                                <i data-lucide="map-pin" class="w-4 h-4 text-gold"></i>
                                {{ $career->decs['location'] }}
                            </span>
                        @endif
                        @if(isset($career->decs['type']))
                            <span class="flex items-center gap-2">
                                <i data-lucide="briefcase" class="w-4 h-4 text-gold"></i>
                                {{ $career->decs['type'] }}
                            </span>
                        @endif
                    </div>
                </div>
                
                @if(isset($career->contact['email']))
                    <a href="mailto:{{ $career->contact['email'] }}" class="inline-flex items-center justify-center px-6 py-3 bg-gold hover:bg-gold-light text-white font-semibold rounded-lg transition-colors shadow-lg shadow-gold/20">
                        Apply Now
                        <i data-lucide="send" class="w-4 h-4 ml-2"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-grow py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <!-- Job Description (Left Column) -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 lg:p-10">
                        @if($career->banner_image)
                            <div class="rounded-xl overflow-hidden mb-8">
                                <img src="{{ str_starts_with($career->banner_image, 'http') ? $career->banner_image : asset('storage/' . $career->banner_image) }}" alt="{{ $career->name }}" class="w-full h-64 object-cover">
                            </div>
                        @endif

                        <div class="prose max-w-none">
                            @if(isset($career->decs['description']))
                                <h3>About the Role</h3>
                                <p>{!! nl2br(e($career->decs['description'])) !!}</p>
                            @endif

                            @if(isset($career->decs['responsibilities']))
                                <h3>Key Responsibilities</h3>
                                <ul>
                                    @foreach(explode("\n", $career->decs['responsibilities']) as $item)
                                        @if(trim($item))
                                            <li>{{ trim($item) }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif

                            @if(isset($career->decs['requirements']))
                                <h3>Requirements</h3>
                                <ul>
                                    @foreach(explode("\n", $career->decs['requirements']) as $item)
                                        @if(trim($item))
                                            <li>{{ trim($item) }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar (Right Column) -->
                <aside class="space-y-8">
                    
                    <!-- Job Summary Widget -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <i data-lucide="info" class="w-5 h-5 text-gold"></i> Job Summary
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-start gap-4 pb-4 border-b border-gray-50 last:border-0 last:pb-0">
                                <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="calendar" class="w-5 h-5 text-royal-blue"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Posted On</p>
                                    <p class="text-sm font-medium text-gray-900">{{ $career->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                            
                            @if($career->expired)
                            <div class="flex items-start gap-4 pb-4 border-b border-gray-50 last:border-0 last:pb-0">
                                <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="timer" class="w-5 h-5 text-red-500"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Deadline</p>
                                    <p class="text-sm font-medium text-gray-900">{{ $career->expired->format('M d, Y') }}</p>
                                </div>
                            </div>
                            @endif

                            @if(isset($career->decs['salary']))
                            <div class="flex items-start gap-4 pb-4 border-b border-gray-50 last:border-0 last:pb-0">
                                <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="dollar-sign" class="w-5 h-5 text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Salary</p>
                                    <p class="text-sm font-medium text-gray-900">{{ $career->decs['salary'] }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Contact / Apply Widget -->
                    <div class="bg-royal-blue p-8 rounded-2xl shadow-lg text-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10 pattern-dots"></div>
                        <div class="relative z-10">
                            <h3 class="text-xl font-bold text-white mb-2">Interested?</h3>
                            <p class="text-blue-100 text-sm mb-6">
                                Send your CV and portfolio to our HR department.
                            </p>
                            
                            @if(isset($career->contact['email']))
                                <a href="mailto:{{ $career->contact['email'] }}" class="inline-flex items-center justify-center w-full px-6 py-3 bg-gold hover:bg-gold-light text-white font-semibold rounded-lg transition-colors mb-4">
                                    <i data-lucide="mail" class="w-4 h-4 mr-2"></i>
                                    Email Application
                                </a>
                            @endif
                            
                            @if(isset($career->contact['phone']))
                                <div class="text-white text-sm">
                                    <span class="opacity-70">or call us at</span><br>
                                    <span class="font-semibold">{{ $career->contact['phone'] }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                </aside>
            </div>
        </div>
    </main>

    @include('layouts.home.footer')

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
