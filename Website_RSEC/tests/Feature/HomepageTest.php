<?php

namespace Tests\Feature;

use App\Support\Navigation;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    public function test_homepage_renders_all_sections(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('<html lang="id">', false)
            ->assertSee('id="hero-title"', false)
            ->assertSee('id="quick-access-title"', false)
            ->assertSee('id="overview-title"', false)
            ->assertSee('id="services-title"', false)
            ->assertSee('id="doctors-title"', false)
            ->assertSee('id="news-title"', false)
            ->assertSee('id="contact-title"', false)
            ->assertSee('class="site-footer"', false)
            ->assertSee('"@type":"Hospital"', false);
    }

    public function test_homepage_shows_official_contact_from_config(): void
    {
        $this->get(route('home'))
            ->assertSee(config('hospital.contact.phone'))
            ->assertSee(config('hospital.contact.email'))
            ->assertSee(config('hospital.contact.phone_href'), false);
    }

    public function test_demo_content_is_clearly_labelled(): void
    {
        $this->get(route('home'))
            ->assertSee('DEMO')
            ->assertSee('contoh tata letak (DEMO)', false);
    }

    public function test_every_navigation_link_resolves(): void
    {
        $urls = collect(Navigation::main())
            ->flatMap(fn ($item) => [$item['url'], ...array_column($item['children'], 'url')])
            ->filter()
            ->unique();

        $this->assertGreaterThan(20, $urls->count());

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_placeholder_page_uses_navigation_label_and_is_not_indexed(): void
    {
        $this->get(route('fasilitas.index'))
            ->assertOk()
            ->assertSee('<title>Fasilitas Rumah Sakit | RSUD Eka Candrarini</title>', false)
            ->assertSee('noindex, follow', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_unknown_service_slug_returns_404(): void
    {
        $this->get('/pelayanan/tidak-ada')->assertNotFound();
    }
}
