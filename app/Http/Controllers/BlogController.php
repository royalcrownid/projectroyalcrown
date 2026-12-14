<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArticlePost;
use App\Models\Category;
use App\Models\SettingWebsite;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $setting = SettingWebsite::first();
        
        $query = ArticlePost::with('category')
            ->where('status', 'Active');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Main posts list (paginated)
        $posts = $query->latest()
            ->paginate(10);

        // Sidebar data
        $categories = Category::where('status', 'Active')
            ->withCount(['posts' => function($query) {
                $query->where('status', 'Active');
            }])
            ->get();

        $trendingPosts = ArticlePost::where('status', 'Active')
            ->orderBy('view_count', 'desc')
            ->take(5)
            ->get();

        $recentPosts = ArticlePost::where('status', 'Active')
            ->latest()
            ->take(5)
            ->get();

        return view('blog.index', compact('setting', 'posts', 'categories', 'trendingPosts', 'recentPosts'));
    }

    public function category($slug)
    {
        $setting = SettingWebsite::first();
        
        $category = Category::where('slug', $slug)
            ->where('status', 'Active')
            ->firstOrFail();

        $posts = ArticlePost::with('category')
            ->where('id_category', $category->id)
            ->where('status', 'Active')
            ->latest()
            ->paginate(10);

        // Sidebar data
        $categories = Category::where('status', 'Active')
            ->withCount(['posts' => function($query) {
                $query->where('status', 'Active');
            }])
            ->get();

        $trendingPosts = ArticlePost::where('status', 'Active')
            ->orderBy('view_count', 'desc')
            ->take(5)
            ->get();

        $recentPosts = ArticlePost::where('status', 'Active')
            ->latest()
            ->take(5)
            ->get();

        return view('blog.index', compact('setting', 'posts', 'categories', 'trendingPosts', 'recentPosts', 'category'));
    }

    public function show($slug)
    {
        $setting = SettingWebsite::first();
        
        $post = ArticlePost::where('slug', $slug)
            ->where('status', 'Active')
            ->firstOrFail();

        // Increment view count
        $post->increment('view_count');

        // Related posts (same category, excluding current)
        $relatedPosts = ArticlePost::where('id_category', $post->id_category)
            ->where('id', '!=', $post->id)
            ->where('status', 'Active')
            ->take(3)
            ->get();

        $categories = Category::where('status', 'Active')
            ->withCount(['posts' => function($query) {
                $query->where('status', 'Active');
            }])
            ->get();

        $trendingPosts = ArticlePost::where('status', 'Active')
            ->orderBy('view_count', 'desc')
            ->take(5)
            ->get();
            
        $recentPosts = ArticlePost::where('status', 'Active')
            ->latest()
            ->take(5)
            ->get();

        return view('blog.show', compact('setting', 'post', 'relatedPosts', 'categories', 'trendingPosts', 'recentPosts'));
    }
}
