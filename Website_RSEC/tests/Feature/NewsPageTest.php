<?php

namespace Tests\Feature;

use Tests\TestCase;

class NewsPageTest extends TestCase
{
    public function test_index_lists_featured_and_other_posts_with_demo_notice(): void
    {
        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('Kabar terbaru dari rumah sakit')
            ->assertSee('news-featured', false)
            ->assertSee('Contoh berita utama: kegiatan rumah sakit akan tampil di sini')
            ->assertSee('Contoh berita kegiatan penyuluhan kesehatan masyarakat')
            ->assertSee('contoh tata letak (DEMO)', false);
    }

    public function test_index_filters_by_category(): void
    {
        $this->get(route('berita.index', ['kategori' => 'pengumuman']))
            ->assertOk()
            ->assertSee('Contoh pengumuman perubahan jadwal layanan')
            ->assertDontSee('Contoh artikel kesehatan untuk ibu dan anak')
            ->assertDontSee('news-featured', false);
    }

    public function test_index_search_without_results_shows_empty_state(): void
    {
        $this->get(route('berita.index', ['q' => 'tidakadayangcocok']))
            ->assertOk()
            ->assertSee('Belum ada berita yang cocok');
    }

    public function test_unknown_category_is_ignored(): void
    {
        $this->get(route('berita.index', ['kategori' => 'bukan-kategori']))
            ->assertOk()
            ->assertSee('news-featured', false);
    }

    public function test_show_renders_article_and_related_posts(): void
    {
        $this->get(route('berita.show', 'contoh-kegiatan-pelayanan-pasien'))
            ->assertOk()
            ->assertSee('Contoh subjudul dalam berita')
            ->assertSee('<blockquote>', false)
            ->assertSee('Berita lainnya')
            ->assertSee(route('berita.show', 'contoh-kegiatan-ruang-perawatan'));
    }

    public function test_unknown_post_returns_404(): void
    {
        $this->get('/berita/tidak-ada')->assertNotFound();
    }

    public function test_homepage_news_cards_link_to_articles(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('berita.show', 'contoh-kegiatan-pelayanan-pasien'));
    }
}
