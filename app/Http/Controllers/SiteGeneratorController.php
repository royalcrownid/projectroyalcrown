<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataProduct;
use App\Models\ArticlePost;
use App\Models\CareerPost;
use App\Models\Project;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class SiteGeneratorController extends Controller
{
    public function generate(Request $request)
    {
        // 1. Definisikan URL Statis
        $urls = [
            ['loc' => URL::to('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => URL::to('/history'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => URL::to('/product'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => URL::to('/catalogue'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => URL::to('/partnership'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => URL::to('/project-consulting'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => URL::to('/contact'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => URL::to('/blog'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => URL::to('/careers'), 'priority' => '0.8', 'changefreq' => 'daily'],
        ];

        // 2. Tambahkan URL Dinamis: Produk
        $products = DataProduct::where('status', 'Active')->get();
        foreach ($products as $product) {
            $urls[] = [
                'loc' => route('product.show', $product->slug),
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => $product->updated_at ?? now()
            ];
        }

        // 3. Tambahkan URL Dinamis: Blog Posts
        $articles = ArticlePost::where('status', 'Active')->get();
        foreach ($articles as $article) {
            $urls[] = [
                'loc' => route('blog.show', $article->slug),
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'lastmod' => $article->updated_at ?? now()
            ];
        }

        // 4. Tambahkan URL Dinamis: Career Posts
        $careers = CareerPost::where('status', 'Active')->get();
        foreach ($careers as $career) {
            $urls[] = [
                'loc' => route('career.show', $career->slug),
                'priority' => '0.6',
                'changefreq' => 'monthly',
                'lastmod' => $career->updated_at ?? now()
            ];
        }

        // 5. Tambahkan URL Dinamis: Blog Categories
        $categories = \App\Models\Category::where('status', 'Active')->get();
        foreach ($categories as $category) {
            $urls[] = [
                'loc' => route('blog.category', $category->slug),
                'priority' => '0.5',
                'changefreq' => 'monthly'
            ];
        }

        // 6. Generate XML Content
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($urls as $u) {
            $lastmod = isset($u['lastmod']) ? Carbon::parse($u['lastmod'])->toAtomString() : now()->toAtomString();
            
            $xml .= '  <url>' . PHP_EOL;
            $xml .= '    <loc>' . htmlspecialchars($u['loc']) . '</loc>' . PHP_EOL;
            $xml .= '    <lastmod>' . $lastmod . '</lastmod>' . PHP_EOL;
            $xml .= '    <changefreq>' . $u['changefreq'] . '</changefreq>' . PHP_EOL;
            $xml .= '    <priority>' . $u['priority'] . '</priority>' . PHP_EOL;
            $xml .= '  </url>' . PHP_EOL;
        }

        $xml .= '</urlset>';

        // 6. Simpan File Sitemap
        File::put(public_path('sitemap.xml'), $xml);

        // 7. Update Robots.txt if needed
        $robotsPath = public_path('robots.txt');
        $sitemapLine = 'Sitemap: ' . URL::to('/sitemap.xml');
        
        if (File::exists($robotsPath)) {
            $content = File::get($robotsPath);
            if (strpos($content, 'Sitemap:') === false) {
                File::append($robotsPath, PHP_EOL . $sitemapLine);
            }
        } else {
            File::put($robotsPath, "User-agent: *" . PHP_EOL . "Allow: /" . PHP_EOL . PHP_EOL . $sitemapLine);
        }

        return back()->with('success', 'Sitemap.xml berhasil diperbarui dan semua index halaman disinkronisasi ke mesin pencari!');
    }
}
