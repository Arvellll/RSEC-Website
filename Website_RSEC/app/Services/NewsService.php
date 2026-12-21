<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Sumber data berita. Saat ini membaca data contoh (DEMO) dari
 * config/berita.php; nanti cukup ganti isi kelas ini ke CMS/database.
 */
class NewsService
{
    /** @return array<string, string> slug kategori => label */
    public function categories(): array
    {
        return config('berita.categories', []);
    }

    /**
     * Semua berita, terbaru lebih dulu.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function all(): Collection
    {
        $categories = $this->categories();

        return collect(config('berita.posts', []))
            ->map(fn (array $post, string $slug) => [
                ...$post,
                'slug' => $slug,
                'category_slug' => $post['category'],
                'category' => $categories[$post['category']] ?? $post['category'],
                'date' => Carbon::parse($post['date']),
                'url' => route('berita.show', $slug),
                'is_demo' => true,
            ])
            ->sortByDesc('date')
            ->values();
    }

    /** @return Collection<int, array<string, mixed>> */
    public function latest(int $limit = 3): Collection
    {
        return $this->all()->take($limit);
    }

    /** @return array<string, mixed>|null */
    public function find(string $slug): ?array
    {
        return $this->all()->firstWhere('slug', $slug);
    }

    /**
     * Berita lain, utamakan kategori yang sama.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function related(array $post, int $limit = 3): Collection
    {
        return $this->all()
            ->reject(fn ($p) => $p['slug'] === $post['slug'])
            ->sortBy(fn ($p) => $p['category_slug'] === $post['category_slug'] ? 0 : 1)
            ->take($limit)
            ->values();
    }
}
