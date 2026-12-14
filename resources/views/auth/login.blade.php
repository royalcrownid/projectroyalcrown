<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ $setting->site_name ?? 'Royal Crown' }}</title>
    
    @if(isset($setting) && $setting->favicon)
        <link rel="icon" href="{{ asset($setting->favicon) }}">
    @endif

    <!-- Google Fonts: Plus Jakarta Sans -->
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
                            DEFAULT: '#C5A059',
                            light: '#DBC18B',
                        },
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
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .input-glass {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }
        .input-glass:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #C5A059;
            box-shadow: 0 0 15px rgba(197, 160, 89, 0.1);
        }
        .animate-subtle-zoom {
            animation: subtle-zoom 20s infinite alternate linear;
        }
        @keyframes subtle-zoom {
            0% { transform: scale(1); }
            100% { transform: scale(1.1); }
        }
    </style>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-6 overflow-hidden">
    <!-- Background Image with Overlay -->
    <div class="fixed inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1581091226825-a6a2a530bba3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" 
             alt="Industrial Background" 
             class="w-full h-full object-cover opacity-20 animate-subtle-zoom">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-950/80 to-royal-blue/30"></div>
    </div>

    <div class="relative z-10 w-full max-w-md">
        <!-- Login Card -->
        <div class="glass-panel p-8 md:p-10 rounded-3xl shadow-2xl">
            <div class="text-center mb-10">
                @if(isset($setting) && $setting->logo)
                    <img src="{{ asset($setting->logo) }}" alt="Logo" class="h-16 mx-auto mb-2 drop-shadow-2xl">
                @else
                    <h1 class="text-3xl font-extrabold text-white tracking-tightest mb-2 uppercase">
                        Royal <span class="text-gold">Crown</span>
                    </h1>
                @endif
            </div>

            <form method="POST" action="{{ url('/login') }}" class="space-y-6">
                @csrf

                <!-- Email field -->
                <div class="space-y-2">
                    <label for="email" class="block text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="mail" class="w-4 h-4 text-slate-500"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                            class="input-glass w-full pl-11 pr-4 py-3.5 rounded-xl text-sm outline-none focus:ring-0 placeholder-slate-600 @error('email') border-red-500/50 @enderror"
                            placeholder="nama@perusahaan.com">
                    </div>
                    @error('email')
                        <p class="text-red-400 text-[10px] font-medium mt-1 ml-1 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password field -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center px-1">
                        <label for="password" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[10px] font-bold text-gold hover:text-white transition-colors">Lupa sandi?</a>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-500"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="input-glass w-full pl-11 pr-4 py-3.5 rounded-xl text-sm outline-none focus:ring-0 placeholder-slate-600 @error('password') border-red-500/50 @enderror"
                            placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="text-red-400 text-[10px] font-medium mt-1 ml-1 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Remember me -->
                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" 
                           class="h-4 w-4 bg-slate-800 border-slate-700 rounded text-royal-blue focus:ring-royal-blue focus:ring-offset-slate-900">
                    <label for="remember" class="ml-2 block text-xs text-slate-400">Ingat saya</label>
                </div>

                <!-- Submit button -->
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-royal-blue to-royal-dark text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-royal-blue/20 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300">
                    Masuk Sekarang
                </button>
            </form>
        </div>

        <!-- Footer -->
        <p class="text-center text-slate-500 text-[10px] mt-8 uppercase tracking-[0.2em] font-medium">
            &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Royal Crown Industries' }}. All Rights Reserved.
        </p>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
