<?php

namespace Tests\Feature;

use Tests\TestCase;

class ServicePageTest extends TestCase
{
    public function test_service_index_lists_every_service(): void
    {
        $response = $this->get(route('pelayanan.index'))->assertOk();

        foreach (config('pelayanan') as $slug => $service) {
            $response->assertSee($service['title'])
                ->assertSee(route('pelayanan.show', $slug), false);
        }
    }

    public function test_every_service_page_renders_its_sections(): void
    {
        foreach (config('pelayanan') as $slug => $service) {
            $this->get(route('pelayanan.show', $slug))
                ->assertOk()
                ->assertSee("<title>{$service['title']} | RSUD Eka Candrarini</title>", false)
                ->assertDontSee('noindex, follow', false)
                ->assertSee('id="svc-highlights-title"', false)
                ->assertSee('id="svc-steps-title"', false)
                ->assertSee($service['steps'][0]['title']);
        }
    }

    public function test_outpatient_page_lists_clinics_from_doctor_schedule(): void
    {
        $this->get(route('pelayanan.show', 'rawat-jalan'))
            ->assertSee('id="svc-clinics-title"', false)
            ->assertSee('Klinik Paru')
            ->assertSee('Klinik Gigi Orthodonti');
    }

    public function test_specialist_page_excludes_non_specialist_clinics(): void
    {
        $this->get(route('pelayanan.show', 'spesialis'))
            ->assertSee('Klinik Jantung')
            ->assertDontSee('Klinik Pijat Bayi');
    }

    public function test_emergency_page_shows_warning_signs_and_phone(): void
    {
        $this->get(route('pelayanan.show', 'igd'))
            ->assertSee('id="svc-when-title"', false)
            ->assertSee(config('hospital.contact.phone_href'), false);
    }
}
