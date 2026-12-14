<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->seo_title ?? $post->title }} | Royal Crown</title>
    
    @if(isset($setting) && $setting->code)
        {!! $setting->code !!}
    @endif

    @include('layouts.posthog')

    @if(isset($setting) && $setting->favicon)
        <link rel="icon" href="{{ asset($setting->favicon) }}">
    @endif

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS with Typography Plugin -->
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Quill Styles (For rendering blog content correctly) -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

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
        
        /* Custom Prose / Quill Fixes */
        .prose {
            max-width: none;
            color: #374151;
            line-height: 1.6;
        }
        
        /* Reduce excessive margins from Tailwind Typography */
        .prose p {
            margin-top: 0.5em !important;
            margin-bottom: 0.5em !important;
        }
        .prose h1, .prose h2, .prose h3 { 
            color: #111827; 
            font-weight: 800; 
            margin-top: 1.5em !important;
            margin-bottom: 0.5em !important;
        }
        .prose ul, .prose ol {
            margin-top: 0.5em !important;
            margin-bottom: 0.5em !important;
        }
        
        .prose a { color: #004386; text-decoration: underline; font-weight: 500; }
        .prose img { border-radius: 0.75rem; margin-top: 1.5em !important; margin-bottom: 1.5em !important; }
        
        /* Handling Code Blocks from Quill */
        .prose pre.ql-syntax {
            background-color: #1f2937;
            color: #f9fafb;
            padding: 1.5rem;
            border-radius: 0.75rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 0.875rem;
            line-height: 1.7142857;
            margin-top: 1.7142857em;
            margin-bottom: 1.7142857em;
            overflow-x: auto;
        }
        .prose code {
            color: #ef4444;
            background-color: #f3f4f6;
            padding: 0.2rem 0.4rem;
            border-radius: 0.25rem;
            font-weight: 600;
            font-size: 0.875em;
        }
        .prose pre code {
            background-color: transparent;
            color: inherit;
            padding: 0;
            font-weight: inherit;
        }

        /* Quill Alignment Classes */
        .ql-align-center { text-align: center; }
        .ql-align-right { text-align: right; }
        .ql-align-justify { text-align: justify; }
        
        /* Video / Embeds */
        .ql-video {
            width: 100%;
            aspect-ratio: 16/9;
            border-radius: 0.75rem;
            margin: 2rem 0;
        }

        /* Quill Indentation & Lists */
        .prose .ql-indent-1 { padding-left: 3em; }
        .prose .ql-indent-2 { padding-left: 6em; }
        .prose .ql-indent-3 { padding-left: 9em; }
        .prose .ql-indent-4 { padding-left: 12em; }
        .prose .ql-indent-5 { padding-left: 15em; }
        .prose .ql-indent-6 { padding-left: 18em; }
        .prose .ql-indent-7 { padding-left: 21em; }
        .prose .ql-indent-8 { padding-left: 24em; }
        
        .prose ul, .prose ol {
            padding-left: 1.5em;
            margin-bottom: 1em;
        }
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
                <a href="{{ route('page.blog') }}" class="hover:text-white transition-colors">Blog</a>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <span class="text-white truncate max-w-xs">{{ $post->title }}</span>
            </div>
            <h1 class="text-3xl lg:text-4xl font-bold text-white max-w-4xl leading-tight">
                {{ $post->title }}
            </h1>
            <div class="flex items-center gap-6 mt-6 text-blue-100 text-sm">
                <span class="flex items-center gap-2">
                    <i data-lucide="folder" class="w-4 h-4 text-gold"></i>
                    @if($post->category)
                        <a href="{{ route('blog.category', $post->category->slug) }}" class="hover:text-white transition-colors">
                            {{ $post->category->name }}
                        </a>
                    @else
                        Uncategorized
                    @endif
                </span>
                <span class="flex items-center gap-2">
                    <i data-lucide="calendar" class="w-4 h-4 text-gold"></i>
                    {{ $post->created_at->format('M d, Y') }}
                </span>
                <span class="flex items-center gap-2">
                    <i data-lucide="eye" class="w-4 h-4 text-gold"></i>
                    {{ $post->view_count }} views
                </span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-grow py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <!-- Article Content (Left Column) -->
                <article class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    @if($post->banner_image)
                        <div class="w-full h-80 lg:h-96 relative">
                            <img src="{{ str_starts_with($post->banner_image, 'http') ? $post->banner_image : asset('storage/' . $post->banner_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                        </div>
                    @endif
                    
                    <div class="p-8 lg:p-10">
                        <!-- Short Desc / Lead -->
                        @if($post->short_desc)
                            <p class="text-xl text-gray-600 font-medium mb-8 leading-relaxed">
                                {{ $post->short_desc }}
                            </p>
                        @endif

                        <!-- Main Body -->
                        <div class="prose max-w-none text-gray-700">
                            {!! \App\Support\HtmlSanitizer::clean($post->content) !!}
                        </div>

                        <!-- Share / Tags (Bottom) -->
                        <div class="mt-12 pt-8 border-t border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-gray-900">Share this article:</span>
                                <div class="flex gap-2">
                                    <button class="p-2 rounded-full bg-gray-100 hover:bg-blue-100 hover:text-royal-blue transition-colors">
                                        <i data-lucide="facebook" class="w-4 h-4"></i>
                                    </button>
                                    <button class="p-2 rounded-full bg-gray-100 hover:bg-blue-100 hover:text-royal-blue transition-colors">
                                        <i data-lucide="twitter" class="w-4 h-4"></i>
                                    </button>
                                    <button class="p-2 rounded-full bg-gray-100 hover:bg-blue-100 hover:text-royal-blue transition-colors">
                                        <i data-lucide="linkedin" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                            <a href="{{ route('page.blog') }}" class="text-royal-blue font-medium hover:underline flex items-center gap-1">
                                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Blog
                            </a>
                        </div>
                    </div>
                </article>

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

                    <!-- Related Posts (Similar to Recent/Trending but filtered) -->
                    @if($relatedPosts->count() > 0)
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <i data-lucide="layers" class="w-5 h-5 text-gold"></i> Related Posts
                        </h3>
                        <div class="space-y-4">
                            @foreach($relatedPosts as $related)
                                <a href="{{ route('blog.show', $related->slug) }}" class="group flex gap-3 items-start">
                                    <div class="w-16 h-16 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100">
                                        @if($related->banner_image)
                                            <img src="{{ str_starts_with($related->banner_image, 'http') ? $related->banner_image : asset('storage/' . $related->banner_image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                <i data-lucide="image" class="w-6 h-6"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900 group-hover:text-royal-blue line-clamp-2 transition-colors">
                                            {{ $related->title }}
                                        </h4>
                                        <span class="text-xs text-gray-500 mt-1 block">{{ $related->created_at->format('M d, Y') }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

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
