<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ArticlePost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ArticlePostController extends Controller
{
    public function index()
    {
        $posts = ArticlePost::with('category')->latest()->paginate(10);
        return view('staff.blog.article.index', compact('posts'));
    }

    public function create()
    {
        $categories = \App\Models\Category::where('status', 'Active')->get();
        return view('staff.blog.article.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'id_category' => 'required|exists:categories,id',
            'content' => 'required',
            'status' => 'required|in:Active,Not-Active',
            'banner_image' => 'nullable|string',
        ]);

        $data = [
            'title' => $request->title,
            'slug' => \Illuminate\Support\Str::slug($request->title),
            'id_category' => $request->id_category,
            'content' => $request->content,
            'short_desc' => $request->short_desc,
            'seo_title' => $request->seo_title,
            'status' => $request->status,
            'banner_image' => $request->banner_image,
        ];

        ArticlePost::create($data);

        return redirect()->route('staff.blog.article.index')->with('success', 'Article created successfully.');
    }

    public function edit(ArticlePost $article)
    {
        $categories = \App\Models\Category::where('status', 'Active')->get();
        return view('staff.blog.article.edit', ['articlePost' => $article, 'categories' => $categories]);
    }

    public function update(Request $request, ArticlePost $article)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'id_category' => 'required|exists:categories,id',
            'content' => 'required',
            'status' => 'required|in:Active,Not-Active',
            'banner_image' => 'nullable|string',
        ]);

        $data = [
            'title' => $request->title,
            'slug' => \Illuminate\Support\Str::slug($request->title),
            'id_category' => $request->id_category,
            'content' => $request->content,
            'short_desc' => $request->short_desc,
            'seo_title' => $request->seo_title,
            'status' => $request->status,
            'banner_image' => $request->banner_image,
        ];

        // Delete old local image if it was replaced and was local
        if ($request->banner_image != $article->banner_image) {
            if ($article->banner_image && !str_starts_with($article->banner_image, 'http') && File::exists(public_path($article->banner_image))) {
                File::delete(public_path($article->banner_image));
            }
        }

        $article->update($data);

        return redirect()->route('staff.blog.article.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(ArticlePost $article)
    {
        if ($article->banner_image && !str_starts_with($article->banner_image, 'http') && File::exists(public_path($article->banner_image))) {
            File::delete(public_path($article->banner_image));
        }
        $article->delete();
        return redirect()->route('staff.blog.article.index')->with('success', 'Article deleted successfully.');
    }
}
