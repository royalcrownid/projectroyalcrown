@php
    $setting = \App\Models\SettingWebsite::first();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - {{ $setting->site_name ?? 'Royal Crown' }}</title>
    
    @if($setting && $setting->code)
        {!! $setting->code !!}
    @endif
    
    @include('layouts.posthog')

    @if($setting && $setting->favicon)
    <link rel="icon" href="{{ asset($setting->favicon) }}">
    @endif
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <!-- Custom Font (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4f46e5', // Indigo 600
                        secondary: '#64748b', // Slate 500
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    <!-- Mobile Overlay -->
    <div id="mobile-overlay" onclick="toggleSidebar()" class="fixed inset-0 z-20 bg-black/50 hidden lg:hidden transition-opacity opacity-0"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed top-0 left-0 z-30 w-64 h-screen transition-transform -translate-x-full lg:translate-x-0 bg-[#004386] border-r border-[#003366]">
        <div class="flex items-center justify-between h-16 px-6 border-b border-white/10">
            <div class="flex items-center gap-2 font-bold text-xl text-white">
                @if($setting && $setting->logo)
                    <img src="{{ asset($setting->logo) }}" alt="Logo" class="h-10 w-auto object-contain">
                @else
                    <i data-lucide="layout-dashboard" class="w-6 h-6"></i>
                    <span>{{ $setting->site_name ?? 'NexusDash' }}</span>
                @endif
            </div>
            <button onclick="toggleSidebar()" class="lg:hidden text-white hover:text-gray-200">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="px-4 py-6 overflow-y-auto h-[calc(100vh-4rem)] no-scrollbar">
            <nav class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-white' : 'text-gray-300 hover:bg-white/10 hover:text-white' }} rounded-lg transition-colors">
                    <i data-lucide="home" class="w-5 h-5"></i>
                    Dashboard
                </a>
                
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium {{ request()->routeIs('users.*') ? 'bg-white/10 text-white' : 'text-gray-300 hover:bg-white/10 hover:text-white' }} rounded-lg transition-colors">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    User
                </a>
                <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium {{ request()->routeIs('settings.*') ? 'bg-white/10 text-white' : 'text-gray-300 hover:bg-white/10 hover:text-white' }} rounded-lg transition-colors">
                        <i data-lucide="settings" class="w-5 h-5"></i>
                        Website
                    </a>
            </nav>

            
            
            <!-- User Profile Snippet Bottom -->
            <div class="absolute bottom-0 left-0 w-full p-4 border-t border-white/10 bg-[#004386]">
                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=c7d2fe&color=3730a3" alt="Admin" class="w-9 h-9 rounded-full">
                    <div class="flex-1 min-w-0" x-data="{ open: false }">
                        <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name ?? 'Admin User' }}</p>
                        <p class="text-xs text-gray-300 truncate">{{ auth()->user()->email ?? 'admin@royalcrown.id' }}</p>
                    </div>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                    <button onclick="document.getElementById('logout-form').submit();" class="text-gray-400 hover:text-white transition-colors" title="Keluar">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="lg:ml-64 min-h-screen flex flex-col">
        
        <!-- Header -->
        <header class="sticky top-0 z-20 bg-white/80 backdrop-blur-md border-b border-gray-200">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="lg:hidden text-gray-500 hover:text-gray-700">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                    
                    <!-- Breadcrumb / Title -->
                    <div>
                        <h1 class="text-xl font-semibold text-gray-800">Ringkasan</h1>
                        <p class="text-sm text-gray-500 hidden sm:block">Selamat datang kembali, lihat perkembangan bisnis Anda hari ini.</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Search Bar (Hidden on small mobile) -->
                    <div class="relative hidden sm:block">
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                        <input type="text" placeholder="Cari data..." class="pl-10 pr-4 py-2 w-64 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    </div>

                    <!-- Notifications -->
                    <button class="relative p-2 text-gray-500 hover:bg-gray-100 rounded-full transition-colors">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="flex-1 p-6 space-y-6">
            
            @yield('content')

        </main>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Toggle Sidebar Mobile
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-overlay');

        function toggleSidebar() {
            // Toggle translate
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                
                // Show overlay
                overlay.classList.remove('hidden');
                setTimeout(() => {
                    overlay.classList.remove('opacity-0');
                }, 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                
                // Hide overlay
                overlay.classList.add('opacity-0');
                setTimeout(() => {
                    overlay.classList.add('hidden');
                }, 300);
            }
        }
    </script>
    
    @stack('scripts')
</body>
</html>