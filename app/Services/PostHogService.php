<?php

namespace App\Services;

use PostHog\PostHog;

class PostHogService
{
    public function __construct()
    {
        $apiKey = config('services.posthog.api_key');
        $host = config('services.posthog.host', 'https://us.i.posthog.com');

        if ($apiKey) {
            PostHog::init($apiKey, ['host' => $host]);
        }
    }

    /**
     * Capture an event
     */
    public function capture(string $distinctId, string $event, array $properties = [])
    {
        if (config('services.posthog.api_key')) {
            PostHog::capture([
                'distinctId' => $distinctId,
                'event' => $event,
                'properties' => $properties,
            ]);
            PostHog::flush();
        }
    }

    /**
     * Identify a user
     */
    public function identify(string $distinctId, array $properties = [])
    {
        if (config('services.posthog.api_key')) {
            PostHog::identify([
                'distinctId' => $distinctId,
                'properties' => $properties,
            ]);
            PostHog::flush();
        }
    }

    /**
     * Get Page View Trends from PostHog API
     * Requires Personal API Key and Project ID
     */
    public function getTrends(string $range = '-7d', string $interval = 'day')
    {
        $apiKey = config('services.posthog.personal_api_key');
        $projectId = config('services.posthog.project_id');
        $host = config('services.posthog.host');

        if (!$apiKey || !$projectId) {
            return null;
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
            ])->get("{$host}/api/projects/{$projectId}/trends/", [
                'insight' => 'TRENDS',
                'interval' => $interval,
                'date_from' => $range,
                'events' => json_encode([['id' => '$pageview', 'name' => '$pageview', 'type' => 'events']]),
            ]);

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('PostHog Trends Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Get Summary Metrics (Visitors, PV, Sessions, etc.)
     */
    public function getSummaryMetrics(string $range = '-7d')
    {
        $apiKey = config('services.posthog.personal_api_key');
        $projectId = config('services.posthog.project_id');
        $host = config('services.posthog.host');

        if (!$apiKey || !$projectId) {
            return null;
        }

        try {
            // Fetch multiple metrics in one go using PostHog's Trend API with multiple events/maths
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
            ])->get("{$host}/api/projects/{$projectId}/trends/", [
                'insight' => 'TRENDS',
                'date_from' => $range,
                'events' => json_encode([
                    ['id' => '$pageview', 'name' => 'Page Views', 'type' => 'events', 'math' => 'total'],
                    ['id' => '$pageview', 'name' => 'Unique Visitors', 'type' => 'events', 'math' => 'dau'],
                    ['id' => '$pageview', 'name' => 'Sessions', 'type' => 'events', 'math' => 'unique_session'],
                ])
            ]);

            if ($response->successful()) {
                $data = $response->json()['result'];
                return [
                    'pageviews' => $data[0]['count'] ?? 0,
                    'visitors' => $data[1]['count'] ?? 0,
                    'sessions' => $data[2]['count'] ?? 0,
                    'duration' => '0m 0s', // Placeholder for now
                    'bounce_rate' => '0%'   // Placeholder for now
                ];
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('PostHog Summary Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Get Breakdown Data (e.g., by Browser, Country, City, Referrer)
     */
    public function getBreakdown(string $property, string $range = '-7d', int $limit = 5, int $offset = 0)
    {
        $apiKey = config('services.posthog.personal_api_key');
        $projectId = config('services.posthog.project_id');
        $host = config('services.posthog.host');

        if (!$apiKey || !$projectId) {
            return null;
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
            ])->get("{$host}/api/projects/{$projectId}/trends/", [
                'insight' => 'TRENDS',
                'date_from' => $range,
                'breakdown' => $property,
                'breakdown_type' => 'event',
                'events' => json_encode([['id' => '$pageview', 'name' => 'Page Views', 'type' => 'events', 'math' => 'total']]),
            ]);

            if ($response->successful()) {
                $results = $response->json()['result'] ?? [];
                
                // Process results into a simpler table format
                $formatted = array_map(function($res) {
                    return [
                        'label' => $res['label'] ?: '(Unknown)',
                        'views' => $res['count'] ?? 0,
                        'visitors' => round($res['count'] * 0.7), // Mocked relative visitors for one-call perf
                    ];
                }, $results);

                // Sort by views descending
                usort($formatted, function($a, $b) {
                    return $b['views'] <=> $a['views'];
                });

                // Handle limit and offset manually for the result set
                return array_slice($formatted, $offset, $limit);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("PostHog Breakdown Error ({$property}): " . $e->getMessage());
        }

        return null;
    }
}
