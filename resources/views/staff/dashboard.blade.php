@extends('layouts.staff')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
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
                        <span>Manajemen katalog produk</span>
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
                        <span>Lowongan pekerjaan aktif</span>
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
                        <span>Postingan blog & berita</span>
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
                        <span>Portfolio proyek selesai</span>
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
                        Statistik Analytics 
                        @php
                            $range_labels = ['today' => 'Hari Ini', '7d' => '7 Hari Terakhir', '30d' => '30 Hari Terakhir', '12m' => '12 Bulan Terakhir'];
                        @endphp
                        <span class="text-indigo-500 lowercase bg-indigo-50 px-2 py-0.5 rounded-full font-medium ml-1">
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

            <!-- Main Section: Chart & Recent Sales -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
                
                <!-- Simple CSS Bar Chart Section -->
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2">
                            <i data-lucide="trending-up" class="w-5 h-5 text-indigo-500"></i>
                            Artikel Terpopuler
                        </h3>
                        <a href="{{ route('staff.blog.article.index') }}" class="text-sm text-royal-blue hover:underline">Lihat Semua</a>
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
                            <i data-lucide="bar-chart-3" class="w-5 h-5 text-indigo-500"></i>
                            Page Views 
                        </h3>
                        <div class="flex items-center gap-2">
                             <select id="rangeFilter" class="text-xs bg-gray-50 border border-gray-100 text-gray-500 rounded-lg px-2 py-1 outline-none focus:ring-1 focus:ring-royal-blue/30 cursor-pointer">
                                <option value="today" {{ $active_range == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="7d" {{ $active_range == '7d' ? 'selected' : '' }}>7 Days</option>
                                <option value="30d" {{ $active_range == '30d' ? 'selected' : '' }}>30 Days</option>
                                <option value="12m" {{ $active_range == '12m' ? 'selected' : '' }}>12 Months</option>
                             </select>
                            <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                            
                        </div>
                    </div>
                    
                    <div class="h-[250px] relative">
                        <canvas id="pageViewsChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Breakdown Analytics Sections -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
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
                        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/30">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i data-lucide="{{ $section['icon'] }}" class="w-5 h-5 text-indigo-500"></i>
                                {{ $section['title'] }}
                            </h3>
                            
                        </div>
                        
                        <div class="flex-1 overflow-x-auto">
                            <table class="min-w-full text-left border-collapse" id="table-{{ $section['id'] }}">
                                <thead>
                                    <tr class="bg-gray-50/50 border-b border-gray-50">
                                        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">{{ $section['label_col'] }}</th>
                                        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase text-center">Visitor</th>
                                        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase text-right">View</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($section['data'] as $index => $row)
                                        <tr class="hover:bg-gray-50 transition-colors border-b border-gray-50 last:border-0 {{ $index >= 5 ? 'hidden' : '' }}" 
                                            data-page="{{ floor($index / 5) + 1 }}" data-table="{{ $section['id'] }}">
                                            <td class="px-6 py-4">
                                                <span class="text-sm font-semibold text-gray-900 truncate max-w-[150px] block" title="{{ $row['label'] }}">{{ $row['label'] }}</span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="text-sm font-medium text-gray-600">{{ number_format($row['visitors']) }}</span>
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <span class="text-sm font-bold text-royal-blue">{{ number_format($row['views']) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Footer -->
                        @if(count($section['data']) > 5)
                            <div class="p-4 border-t border-gray-50 flex justify-center items-center gap-4 bg-gray-50/20">
                                <button onclick="changeTablePage('{{ $section['id'] }}', -1)" class="p-1.5 rounded-lg hover:bg-gray-200 text-gray-400 disabled:opacity-30 disabled:cursor-not-allowed transition-all" id="prev-{{ $section['id'] }}" disabled>
                                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                </button>
                                <span class="text-xs font-bold text-gray-500" id="indicator-{{ $section['id'] }}">
                                    Page 1 of {{ ceil(count($section['data']) / 5) }}
                                </span>
                                <button onclick="changeTablePage('{{ $section['id'] }}', 1)" class="p-1.5 rounded-lg hover:bg-gray-200 text-gray-400 disabled:opacity-30 disabled:cursor-not-allowed transition-all" id="next-{{ $section['id'] }}">
                                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
@push('scripts')
<script>
    const tablePages = {
        reff: 1,
        browser: 1,
        country: 1,
        city: 1
    };

    function changeTablePage(tableId, direction) {
        const rows = document.querySelectorAll(`[data-table="${tableId}"]`);
        const totalItems = rows.length;
        const totalPages = Math.ceil(totalItems / 5);
        
        // Update page
        tablePages[tableId] += direction;
        if (tablePages[tableId] < 1) tablePages[tableId] = 1;
        if (tablePages[tableId] > totalPages) tablePages[tableId] = totalPages;

        const currentPage = tablePages[tableId];

        // Toggle rows
        rows.forEach(row => {
            if (row.dataset.page == currentPage) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });

        // Update UI
        document.getElementById(`indicator-${tableId}`).innerText = `Page ${currentPage} of ${totalPages}`;
        document.getElementById(`prev-${tableId}`).disabled = (currentPage === 1);
        document.getElementById(`next-${tableId}`).disabled = (currentPage === totalPages);
    }

    document.getElementById('rangeFilter').addEventListener('change', function() {
        window.location.href = "{{ route('staff.dashboard') }}?range=" + this.value;
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('pageViewsChart').getContext('2d');
        
        // Gradient fill
        const gradient = ctx.createLinearGradient(0, 0, 0, 250);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.2)');
        gradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chart_labels) !!},
                datasets: [{
                    label: 'Page Views',
                    data: {!! json_encode($chart_values) !!},
                    borderColor: '#4f46e5',
                    borderWidth: 3,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#4f46e5',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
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
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { size: 11 },
                            color: '#9ca3af'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            borderDash: [5, 5],
                            color: '#f3f4f6'
                        },
                        ticks: {
                            font: { size: 11 },
                            color: '#9ca3af',
                            stepSize: 50
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
            </div>

            
@endsection
