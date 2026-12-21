<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\NewsService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Halaman Berita: daftar (dengan filter kategori & pencarian) dan detail.
 */
class NewsController extends Controller
{
    public function index(Request $request, NewsService $news): View
    {
        $categories = $news->categories();
        $all = $news->all();

        $category = $request->query('kategori');
        $category = is_string($category) && isset($categories[$category]) ? $category : null;

        $query = trim((string) $request->query('q', ''));

        $posts = $all
            ->when($category, fn ($c) => $c->where('category_slug', $category))
            ->when($query !== '', fn ($c) => $c->filter(
                fn ($p) => Str::contains(Str::lower($p['title'].' '.$p['excerpt']), Str::lower($query))
            ))
            ->values();

        // Berita utama hanya di tampilan awal (tanpa filter)
        $filtered = $category || $query !== '';
        $featured = $filtered ? null : $posts->first();

        return view('pages.berita.index', [
            'hospital' => config('hospital'),
            'categories' => $categories,
            'counts' => $all->countBy('category_slug'),
            'total' => $all->count(),
            'category' => $category,
            'query' => $query,
            'featured' => $featured,
            'posts' => $featured ? $posts->slice(1)->values() : $posts,
        ]);
    }

    public function show(string $slug, NewsService $news): View
    {
        $post = $news->find($slug);
        abort_unless($post, 404);

        return view('pages.berita.show', [
            'hospital' => config('hospital'),
            'post' => $post,
            'related' => $news->related($post),
        ]);
    }
}
