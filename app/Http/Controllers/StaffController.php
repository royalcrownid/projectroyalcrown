<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataProduct;
use App\Models\CareerPost;
use App\Models\ArticlePost;
use App\Models\Project;
use App\Services\PostHogService;

class StaffController extends Controller
{
    public function dashboard(Request $request, PostHogService $postHog)
    {
        $product_count = DataProduct::count();
        $career_count = CareerPost::count();
        $article_count = ArticlePost::count();
        $project_count = Project::count();

        $top_articles = ArticlePost::where('status', 'Active')
            ->orderByDesc('view_count')
            ->limit(5)
            ->get();

        // Range filtering logic
        $active_range = $request->get('range', '7d');
        $ph_range = '-7d';
        $ph_interval = 'day';
        $date_format = 'D, d M';

        switch ($active_range) {
            case 'today':
                $ph_range = '-1d';
                $ph_interval = 'hour';
                $date_format = 'H:00';
                break;
            case '30d':
                $ph_range = '-30d';
                $ph_interval = 'day';
                $date_format = 'd M';
                break;
            case '12m':
                $ph_range = '-12m';
                $ph_interval = 'month';
                $date_format = 'M Y';
                break;
            default:
                $ph_range = '-7d';
                $ph_interval = 'day';
                $date_format = 'D, d M';
                break;
        }

        // Fetch Real Page Views from PostHog
        $chart_labels = [];
        $chart_values = [];
        
        $trends = $postHog->getTrends($ph_range, $ph_interval);
        
        if ($trends && isset($trends['result'][0]['data'])) {
            $data = $trends['result'][0];
            $chart_values = $data['data'];
            $chart_labels = array_map(function($label) use ($date_format) {
                return \Carbon\Carbon::parse($label)->format($date_format);
            }, $data['labels']);
        } else {
            // Updated mock data fallback to match range
            $count = ($active_range == 'today') ? 24 : (($active_range == '12m') ? 12 : (($active_range == '30d') ? 30 : 7));
            for ($i = $count - 1; $i >= 0; $i--) {
                if ($active_range == 'today') {
                    $chart_labels[] = now()->subHours($i)->format($date_format);
                } elseif ($active_range == '12m') {
                    $chart_labels[] = now()->subMonths($i)->format($date_format);
                } else {
                    $chart_labels[] = now()->subDays($i)->format($date_format);
                }
                $chart_values[] = rand(50, 200);
            }
        }

        // Fetch Summary Metrics
        $summary = $postHog->getSummaryMetrics($ph_range);
        if (!$summary) {
            $summary = [
                'visitors' => rand(100, 500),
                'pageviews' => rand(1000, 5000),
                'sessions' => rand(50, 200),
                'duration' => '2m 15s',
                'bounce_rate' => '42.5%'
            ];
        }

        // Fetch Breakdowns
        $breakdown_reff = $postHog->getBreakdown('$referrer', $ph_range, 10);
        $breakdown_browser = $postHog->getBreakdown('$browser', $ph_range, 10);
        $breakdown_country = $postHog->getBreakdown('$geoip_country_name', $ph_range, 10);
        $breakdown_city = $postHog->getBreakdown('$geoip_city_name', $ph_range, 10);

        // Fallbacks for Breakdowns
        if (!$breakdown_reff) {
            $breakdown_reff = [
                ['label' => 'google.com', 'visitors' => 120, 'views' => 450],
                ['label' => 'facebook.com', 'visitors' => 85, 'views' => 310],
                ['label' => 'direct', 'visitors' => 200, 'views' => 250],
                ['label' => 'instagram.com', 'visitors' => 45, 'views' => 180],
                ['label' => 'twitter.com', 'visitors' => 32, 'views' => 90],
            ];
        }
        if (!$breakdown_browser) {
            $breakdown_browser = [
                ['label' => 'Chrome', 'visitors' => 300, 'views' => 1200],
                ['label' => 'Firefox', 'visitors' => 120, 'views' => 450],
                ['label' => 'Safari', 'visitors' => 85, 'views' => 310],
                ['label' => 'Edge', 'visitors' => 45, 'views' => 180],
                ['label' => 'Others', 'visitors' => 32, 'views' => 90],
            ];
        }
        if (!$breakdown_country) {
            $breakdown_country = [
                ['label' => 'Indonesia', 'visitors' => 450, 'views' => 1800],
                ['label' => 'USA', 'visitors' => 120, 'views' => 450],
                ['label' => 'Malaysia', 'visitors' => 85, 'views' => 310],
                ['label' => 'Singapore', 'visitors' => 45, 'views' => 180],
                ['label' => 'Others', 'visitors' => 32, 'views' => 90],
            ];
        }
        if (!$breakdown_city) {
            $breakdown_city = [
                ['label' => 'Jakarta', 'visitors' => 250, 'views' => 900],
                ['label' => 'Surabaya', 'visitors' => 120, 'views' => 450],
                ['label' => 'Bandung', 'visitors' => 85, 'views' => 310],
                ['label' => 'Medan', 'visitors' => 45, 'views' => 180],
                ['label' => 'Others', 'visitors' => 32, 'views' => 90],
            ];
        }

        return view('staff.dashboard', compact(
            'product_count', 
            'career_count', 
            'article_count', 
            'project_count',
            'top_articles',
            'chart_labels',
            'chart_values',
            'active_range',
            'summary',
            'breakdown_reff',
            'breakdown_browser',
            'breakdown_country',
            'breakdown_city'
        ));
    }
}
