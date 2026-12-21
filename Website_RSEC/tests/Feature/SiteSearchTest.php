<?php

namespace Tests\Feature;

use Tests\TestCase;

class SiteSearchTest extends TestCase
{
    public function test_search_index_contains_every_type(): void
    {
        $response = $this->getJson(route('search.index'))->assertOk();

        $types = collect($response->json('items'))->pluck('type')->unique()->sort()->values()->all();
        $this->assertSame(['berita', 'dokter', 'klinik', 'layanan'], $types);

        $response->assertJsonFragment(['title' => 'Klinik Anak', 'type' => 'klinik']);
        $response->assertJsonFragment(['title' => 'IGD 24 Jam', 'type' => 'layanan']);
    }

    public function test_search_keywords_are_lowercase_ascii(): void
    {
        $items = $this->getJson(route('search.index'))->json('items');

        foreach ($items as $item) {
            $this->assertSame(strtolower($item['keywords']), $item['keywords']);
        }
    }

    public function test_every_page_includes_search_dialog_and_hero_trigger(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Anda cari apa?')
            ->assertSee('$store.search.show($el)', false)
            ->assertDontSee('<form class="hero__search"', false);

        $this->get(route('berita.index'))->assertOk()->assertSee('Anda cari apa?');
    }
}
