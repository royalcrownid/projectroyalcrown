<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog & News | Royal Crown</title>
    
    @if(isset($setting) && $setting->code)
        {!! $setting->code !!}
    @endif

    @include('layouts.posthog')

    @if(isset($setting) && $setting->favicon)
        <link rel="icon" href="{{ asset($setting->favicon) }}">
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
            <h1 class="text-4xl lg:text-5xl font-bold text-white mb-4">News & Insights</h1>
            <p class="text-lg text-blue-100 max-w-2xl mx-auto">
                Stay updated with the latest trends, industry news, and updates from Royal Crown.
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-grow py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <!-- Blog Posts (Left Column) -->
                <div class="lg:col-span-2 space-y-10">
                    @forelse($posts as $post)
                        <article class="flex flex-col md:flex-row gap-6 bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300 border border-gray-100">
                            <!-- Image -->
                            <div class="w-full md:w-1/3 h-56 md:h-auto relative overflow-hidden group">
                                <a href="{{ route('blog.show', $post->slug) }}">
                                    @if($post->banner_image)
                                        <img src="{{ str_starts_with($post->banner_image, 'http') ? $post->banner_image : asset('storage/' . $post->banner_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                            <i data-lucide="image" class="w-10 h-10 text-gray-400"></i>
                                        </div>
                                    @endif
                                </a>
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 bg-white/90 backdrop-blur text-xs font-semibold text-royal-blue rounded-full">
                                        {{ $post->category->name ?? 'Uncategorized' }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Content -->
                            <div class="flex-1 p-6 flex flex-col justify-center">
                                <div class="flex items-center gap-4 text-xs text-gray-500 mb-3">
                                    <span class="flex items-center gap-1">
                                        <i data-lucide="calendar" class="w-3 h-3"></i>
                                        {{ $post->created_at->format('M d, Y') }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <i data-lucide="eye" class="w-3 h-3"></i>
                                        {{ $post->view_count }} views
                                    </span>
                                </div>
                                
                                <h2 class="text-xl font-bold text-slate-800 mb-3 line-clamp-2 hover:text-royal-blue transition-colors">
                                    <a href="{{ route('blog.show', $post->slug) }}">
                                        {{ $post->title }}
                                    </a>
                                </h2>
                                
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                    {{ $post->short_desc ?? Str::limit(strip_tags($post->content), 120) }}
                                </p>
                                
                                <a href="{{ route('blog.show', $post->slug) }}" class="inline-flex items-center text-sm font-semibold text-gold hover:text-gold-light transition-colors group">
                                    Read Article 
                                    <i data-lucide="arrow-right" class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="text-center py-12 bg-white rounded-2xl border border-gray-100">
                            <div class="bg-gray-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i data-lucide="file-x" class="w-8 h-8 text-gray-400"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">No Articles Found</h3>
                            <p class="text-gray-500">We haven't published any articles yet. Check back soon!</p>
                        </div>
                    @endforelse

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $posts->links() }}
                    </div>
                </div>

                <!-- Sidebar (Right Column) -->
                <aside class="space-y-8">
                    
                    <!-- Search Widget -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <i data-lucide="search" class="w-5 h-5 text-gold"></i> Search
                        </h3>
                        <form action="{{ route('page.blog') }}" method="GET" class="relative">
                            <input type="text" name="search" placeholder="Search articles..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-royal-blue focus:ring-1 focus:ring-royal-blue transition-all">
                            <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-3"></i>
                        </form>
                    </div>

                    <!-- New Posts Widget (Sidebar Request) -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <i data-lucide="sparkles" class="w-5 h-5 text-gold"></i> New Posts
                        </h3>
                        <div class="space-y-4">
                            @foreach($recentPosts as $recent)
                                <a href="{{ route('blog.show', $recent->slug) }}" class="group flex gap-3 items-start">
                                    <div class="w-16 h-16 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100">
                                        @if($recent->banner_image)
                                            <img src="{{ str_starts_with($recent->banner_image, 'http') ? $recent->banner_image : asset('storage/' . $recent->banner_image) }}" alt="{{ $recent->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                <i data-lucide="image" class="w-6 h-6"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900 group-hover:text-royal-blue line-clamp-2 transition-colors">
                                            {{ $recent->title }}
                                        </h4>
                                        <span class="text-xs text-gray-500 mt-1 block">{{ $recent->created_at->diffForHumans() }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Trending Posts Widget -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <i data-lucide="trending-up" class="w-5 h-5 text-gold"></i> Trending
                        </h3>
                        <div class="space-y-4">
                            @foreach($trendingPosts as $index => $trending)
                                <a href="{{ route('blog.show', $trending->slug) }}" class="flex items-center gap-3 group">
                                    <span class="text-2xl font-bold text-gray-200 group-hover:text-gold transition-colors">0{{ $index + 1 }}</span>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900 group-hover:text-royal-blue line-clamp-2 transition-colors">
                                            {{ $trending->title }}
                                        </h4>
                                        <span class="text-xs text-gray-500 mt-1 block">{{ $trending->view_count }} Views</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Categories Widget -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <i data-lucide="folder" class="w-5 h-5 text-gold"></i> Categories
                        </h3>
                        <ul class="space-y-2">
                            @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('blog.category', $category->slug) }}" class="flex items-center justify-between text-sm text-gray-600 hover:text-royal-blue hover:bg-gray-50 px-3 py-2 rounded-lg transition-colors group">
                                        <span>{{ $category->name }}</span>
                                        <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full group-hover:bg-blue-100 group-hover:text-royal-blue transition-colors">
                                            {{ $category->posts_count }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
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
