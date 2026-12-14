<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticlePostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newsId = \App\Models\Category::where('slug', 'company-news')->first()->id;
        $eventsId = \App\Models\Category::where('slug', 'events')->first()->id;
        $insightsId = \App\Models\Category::where('slug', 'industry-insights')->first()->id;

        $posts = [
            [
                'id_category' => $newsId,
                'title' => 'Royal Crown Expands to New Markets',
                'seo_title' => 'Royal Crown Expands to New Markets - Global Growth',
                'short_desc' => 'Royal Crown announces its strategic expansion into Southeast Asian markets, bringing luxury living to new heights.',
                'slug' => 'royal-crown-expands-to-new-markets',
                'content' => '<p>Royal Crown is proud to announce its latest strategic expansion...</p><p>This move marks a significant milestone in our global growth strategy.</p>',
                'view_count' => 150,
                'banner_image' => 'https://placehold.co/800x400?text=Expansion',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_category' => $newsId,
                'title' => 'Annual Financial Report 2025',
                'seo_title' => 'Royal Crown Annual Financial Report 2025',
                'short_desc' => 'A look back at a year of record-breaking performance and sustainable growth for Royal Crown.',
                'slug' => 'annual-financial-report-2025',
                'content' => '<p>The fiscal year 2025 has been a year of unprecedented success...</p>',
                'view_count' => 320,
                'banner_image' => 'https://placehold.co/800x400?text=Report+2025',
                'status' => 'Active',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'id_category' => $eventsId,
                'title' => 'Grand Opening of Royal Crown Plaza',
                'seo_title' => 'Grand Opening of Royal Crown Plaza - Luxury Shopping',
                'short_desc' => 'Join us for the grand opening of our newest flagship property, Royal Crown Plaza.',
                'slug' => 'grand-opening-royal-crown-plaza',
                'content' => '<p>We invite you to experience the pinnacle of luxury at the Grand Opening...</p>',
                'view_count' => 500,
                'banner_image' => 'https://placehold.co/800x400?text=Grand+Opening',
                'status' => 'Active',
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(10),
            ],
            [
                'id_category' => $eventsId,
                'title' => 'Royal Crown Charity Gala',
                'seo_title' => 'Royal Crown Charity Gala - Giving Back',
                'short_desc' => 'An evening of elegance and philanthropy as we raise funds for local community development.',
                'slug' => 'royal-crown-charity-gala',
                'content' => '<p>The Royal Crown Charity Gala brought together industry leaders...</p>',
                'view_count' => 210,
                'banner_image' => 'https://placehold.co/800x400?text=Charity+Gala',
                'status' => 'Active',
                'created_at' => now()->subWeeks(2),
                'updated_at' => now()->subWeeks(2),
            ],
            [
                'id_category' => $insightsId,
                'title' => 'Trends in Luxury Real Estate 2026',
                'seo_title' => 'Trends in Luxury Real Estate 2026 - Market Analysis',
                'short_desc' => 'Expert analysis on the emerging trends shaping the future of the luxury real estate market.',
                'slug' => 'trends-in-luxury-real-estate-2026',
                'content' => '<p>As we move into 2026, the luxury real estate market is evolving...</p>',
                'view_count' => 450,
                'banner_image' => 'https://placehold.co/800x400?text=Trends+2026',
                'status' => 'Active',
                'created_at' => now()->subWeeks(3),
                'updated_at' => now()->subWeeks(3),
            ],
            [
                'id_category' => $insightsId,
                'title' => 'Sustainable Building Practices',
                'seo_title' => 'Sustainable Building Practices in Modern Architecture',
                'short_desc' => 'How Royal Crown is leading the way in eco-friendly construction and sustainable living.',
                'slug' => 'sustainable-building-practices',
                'content' => '<p>Sustainability is no longer just a buzzword; it is a core value...</p>',
                'view_count' => 180,
                'banner_image' => 'https://placehold.co/800x400?text=Sustainability',
                'status' => 'Active',
                'created_at' => now()->subMonth(),
                'updated_at' => now()->subMonth(),
            ],
        ];

        \Illuminate\Support\Facades\DB::table('article_posts')->insert($posts);
    }
}
