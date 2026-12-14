@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                <!-- Total User -->
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total User</p>
                            <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($user_count) }}</h3>
                        </div>
                        <div class="p-3 bg-purple-50 text-purple-600 rounded-lg shadow-sm">
                            <i data-lucide="users" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-xs text-gray-400">
                        <span>Manajemen akses pengguna</span>
                    </div>
                </div>

                <!-- Total Produk -->
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Produk</p>
                            <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($product_count) }}</h3>
                        </div>
                        <div class="p-3 bg-blue-50 text-blue-600 rounded-lg shadow-sm">
                            <i data-lucide="package" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-xs text-gray-400">
                        <span>Katalog produk aktif</span>
                    </div>
                </div>

                <!-- Total Karir -->
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Karir</p>
                            <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($career_count) }}</h3>
                        </div>
                        <div class="p-3 bg-orange-50 text-orange-600 rounded-lg shadow-sm">
                            <i data-lucide="briefcase" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-xs text-gray-400">
                        <span>Lowongan pekerjaan</span>
                    </div>
                </div>

                <!-- Total Artikel -->
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Artikel</p>
                            <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($article_count) }}</h3>
                        </div>
                        <div class="p-3 bg-indigo-50 text-indigo-600 rounded-lg shadow-sm">
                            <i data-lucide="file-text" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-xs text-gray-400">
                        <span>Konten blog & berita</span>
                    </div>
                </div>

                <!-- Total Project -->
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Project</p>
                            <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($project_count) }}</h3>
                        </div>
                        <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg shadow-sm">
                            <i data-lucide="layers" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-xs text-gray-400">
                        <span>Portfolio proyek</span>
                    </div>
                </div>
            </div>
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center gap-3 animate-fade-in text-emerald-700">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Site Maintenance Section -->
            <div class="mb-8 bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i data-lucide="refresh-cw" class="w-5 h-5 text-purple-600"></i>
                        Optimasi & Pemeliharaan Situs
                    </h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500 leading-relaxed">
                            Fitur ini akan melakukan <span class="font-bold text-gray-700">Auto-Generate</span> index seluruh halaman (Produk, Karir, Blog, dan Halaman Statis) serta memperbarui <span class="font-bold text-gray-700">sitemap.xml</span> secara otomatis untuk meningkatkan visibilitas di Google & mesin pencari lainnya.
                        </p>
                    </div>
                    <div class="flex justify-end">
                        <form action="{{ route('admin.generate_sitemap') }}" method="POST" class="w-full md:w-auto">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all font-bold shadow-sm hover:shadow-lg active:scale-95 group">
                                <i data-lucide="zap" class="w-5 h-5 fill-white/20 group-hover:animate-pulse"></i>
                                Generate & Sinkronkan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Statistik Analytics (PostHog) -->
            <div class="mt-8 space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs uppercase tracking-wider text-gray-400 font-bold flex items-center gap-2">
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                        </span>
                        Traffic Website 
                        @php
                            $range_labels = ['today' => 'Hari Ini', '7d' => '7 Hari Terakhir', '30d' => '30 Hari Terakhir', '12m' => '12 Bulan Terakhir'];
                        @endphp
                        <span class="text-royal-blue lowercase bg-blue-50 px-2 py-0.5 rounded-full font-medium ml-1">
                            {{ $range_labels[$active_range] ?? $active_range }}
                        </span>
                    </h4>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    <!-- Visitors -->
                    <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                                <i data-lucide="users" class="w-4 h-4"></i>
                            </div>
                            <p class="text-xs font-semibold text-gray-500 uppercase">Visitors</p>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ number_format($summary['visitors'] ?? 0) }}</h3>
                    </div>

                    <!-- Page Views -->
                    <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </div>
                            <p class="text-xs font-semibold text-gray-500 uppercase">Page Views</p>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ number_format($summary['pageviews'] ?? 0) }}</h3>
                    </div>

                    <!-- Sessions -->
                    <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="p-2 bg-orange-50 text-orange-600 rounded-lg">
                                <i data-lucide="mouse-pointer-2" class="w-4 h-4"></i>
                            </div>
                            <p class="text-xs font-semibold text-gray-500 uppercase">Sessions</p>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ number_format($summary['sessions'] ?? 0) }}</h3>
                    </div>

                    <!-- Session Duration -->
                    <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="p-2 bg-emerald-50 text-emerald-600 rounded-lg">
                                <i data-lucide="clock-3" class="w-4 h-4"></i>
                            </div>
                            <p class="text-xs font-semibold text-gray-500 uppercase">Avg. Duration</p>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $summary['duration'] ?? '0m 0s' }}</h3>
                    </div>

                    <!-- Bounce Rate -->
                    <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="p-2 bg-purple-50 text-purple-600 rounded-lg">
                                <i data-lucide="target" class="w-4 h-4"></i>
                            </div>
                            <p class="text-xs font-semibold text-gray-500 uppercase">Bounce Rate</p>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $summary['bounce_rate'] ?? '0%' }}</h3>
                    </div>
                </div>
            </div>

            <!-- Main Section: Chart & Articles -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
                
                <!-- Articles popularity -->
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2">
                            <i data-lucide="trending-up" class="w-5 h-5 text-indigo-500"></i>
                            Artikel Terpopuler
                        </h3>
                    </div>
                    
                    <div class="space-y-6">
                        @forelse($top_articles as $top)
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gray-50 rounded-lg overflow-hidden flex-shrink-0 border border-gray-100">
                                    @if($top->banner_image)
                                        <img src="{{ asset('storage/' . $top->banner_image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-300">
                                            <i data-lucide="file-text" class="w-5 h-5"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-center mb-1">
                                        <h4 class="text-sm font-semibold text-gray-900 truncate pr-4">{{ $top->title }}</h4>
                                        <span class="text-xs font-bold text-royal-blue whitespace-nowrap">{{ number_format($top->view_count) }} Views</span>
                                    </div>
                                    <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden">
                                        @php
                                            $max_views = $top_articles->first()->view_count ?? 1;
                                            $percentage = ($top->view_count / $max_views) * 100;
                                        @endphp
                                        <div class="bg-indigo-500 h-full rounded-full transition-all duration-1000" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center text-gray-400 italic font-light">
                                Belum ada data artikel populer.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Page Views Chart (PostHog) -->
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2">
                            <i data-lucide="bar-chart-3" class="w-5 h-5 text-royal-blue"></i>
                            Visualisasi View
                        </h3>
                        <div class="flex items-center gap-2">
                             <select id="rangeFilter" class="text-xs bg-gray-50 border border-gray-100 text-gray-500 rounded-lg px-2 py-1 outline-none focus:ring-1 focus:ring-royal-blue/30 cursor-pointer">
                                <option value="today" {{ $active_range == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="7d" {{ $active_range == '7d' ? 'selected' : '' }}>7 Days</option>
                                <option value="30d" {{ $active_range == '30d' ? 'selected' : '' }}>30 Days</option>
                                <option value="12m" {{ $active_range == '12m' ? 'selected' : '' }}>12 Months</option>
                             </select>
                            <span class="w-2 h-2 rounded-full bg-royal-blue"></span>
                        </div>
                    </div>
                    
                    <div class="h-[250px] relative">
                        <canvas id="pageViewsChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Page Sections: Breakdown & User List -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
                <!-- Breakdown Stats -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @php
                            $breakdowns = [
                                ['id' => 'reff', 'title' => 'Top Referrers', 'icon' => 'link-2', 'data' => $breakdown_reff, 'label_col' => 'Domain'],
                                ['id' => 'browser', 'title' => 'Top Browsers', 'icon' => 'monitor', 'data' => $breakdown_browser, 'label_col' => 'Browser'],
                                ['id' => 'country', 'title' => 'Top Countries', 'icon' => 'globe', 'data' => $breakdown_country, 'label_col' => 'Country'],
                                ['id' => 'city', 'title' => 'Top Cities', 'icon' => 'map-pin', 'data' => $breakdown_city, 'label_col' => 'City'],
                            ];
                        @endphp

                        @foreach($breakdowns as $section)
                            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden flex flex-col h-full">
                                <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/30">
                                    <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                                        <i data-lucide="{{ $section['icon'] }}" class="w-4 h-4 text-royal-blue"></i>
                                        {{ $section['title'] }}
                                    </h3>
                                </div>
                                <div class="flex-1 overflow-x-auto">
                                    <table class="min-w-full text-left border-collapse" id="table-{{ $section['id'] }}">
                                        <thead>
                                            <tr class="bg-gray-50/50 border-b border-gray-50">
                                                <th class="px-5 py-2 text-[10px] font-bold text-gray-500 uppercase">{{ $section['label_col'] }}</th>
                                                <th class="px-5 py-2 text-[10px] font-bold text-gray-500 uppercase text-right">View</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach(collect($section['data'])->take(5) as $row)
                                                <tr class="hover:bg-gray-50 transition-colors border-b border-gray-50 last:border-0">
                                                    <td class="px-5 py-3">
                                                        <span class="text-xs font-semibold text-gray-900 truncate max-w-[120px] block">{{ $row['label'] }}</span>
                                                    </td>
                                                    <td class="px-5 py-3 text-right">
                                                        <span class="text-xs font-bold text-royal-blue">{{ number_format($row['views']) }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Recent User List -->
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2">
                            <i data-lucide="user-plus" class="w-5 h-5 text-emerald-500"></i>
                            User Terbaru
                        </h3>
                        <a href="{{ route('users.index') }}" class="text-sm text-royal-blue hover:underline">Kelola</a>
                    </div>
                    <div class="flex-1">
                        <div class="divide-y divide-gray-50">
                            @forelse($recent_users as $user)
                                <div class="p-4 flex items-center gap-4 hover:bg-gray-50 transition-colors">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" class="w-10 h-10 rounded-full border-2 border-white shadow-sm" alt="{{ $user->name }}">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-gray-900 truncate">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-400 capitalize">{{ $user->role ?? 'User' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[10px] font-medium text-gray-400 uppercase">{{ $user->created_at->diffForHumans(null, true) }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="py-10 text-center text-gray-400 italic">Belum ada user terdaftar.</div>
                            @endforelse
                        </div>
                    </div>
                    <div class="p-4 bg-gray-50 border-t border-gray-50 text-center">
                        <a href="{{ route('users.index') }}" class="text-xs font-bold text-gray-500 hover:text-royal-blue uppercase tracking-widest">Lihat Semua Pengguna</a>
                    </div>
                </div>
            </div>

@push('scripts')
<script>
    document.getElementById('rangeFilter').addEventListener('change', function() {
        window.location.href = "{{ route('admin.dashboard') }}?range=" + this.value;
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('pageViewsChart').getContext('2d');
        
        const gradient = ctx.createLinearGradient(0, 0, 0, 250);
        gradient.addColorStop(0, 'rgba(0, 67, 134, 0.15)');
        gradient.addColorStop(1, 'rgba(0, 67, 134, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chart_labels) !!},
                datasets: [{
                    label: 'Page Views',
                    data: {!! json_encode($chart_values) !!},
                    borderColor: '#004386',
                    borderWidth: 3,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#004386',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#1f2937',
                        padding: 10,
                        titleFont: { size: 12 },
                        bodyFont: { size: 14, weight: 'bold' }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 }, color: '#9ca3af' }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: '#f3f4f6' },
                        ticks: { font: { size: 11 }, color: '#9ca3af' }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection

