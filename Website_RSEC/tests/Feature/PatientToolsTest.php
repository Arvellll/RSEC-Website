<?php

namespace Tests\Feature;

use App\Contracts\Simrs\RoomAvailabilityRepository;
use App\Services\Simrs\Database\DatabaseRoomAvailabilityRepository;
use App\Services\Simrs\Demo\DemoRoomAvailabilityRepository;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Halaman informasi pasien: jadwal operasi, kamar, tarif, kalkulator. */
class PatientToolsTest extends TestCase
{
    public static function pages(): array
    {
        return [
            'jadwal operasi' => ['informasi.jadwal-operasi', 'Jadwal Operasi', true],
            'ketersediaan kamar' => ['informasi.ketersediaan-kamar', 'Ketersediaan Kamar', true],
            'tarif' => ['informasi.tarif', 'Tarif Layanan', true],
            'kalkulator' => ['informasi.kalkulator', 'Kalkulator Kesehatan', false],
            'janji temu' => ['pendaftaran.janji-temu', 'Janji Temu Dokter', true],
            'mcu' => ['pendaftaran.mcu', 'Medical Check Up', true],
            'hemodialisa' => ['pendaftaran.hemodialisa', 'Hemodialisa', true],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_renders(string $route, string $heading, bool $usesDemoData): void
    {
        $response = $this->get(route($route))->assertOk()->assertSee($heading);

        // Halaman yang datanya masih contoh wajib memberi label DEMO.
        $usesDemoData ? $response->assertSee('DEMO') : $response->assertDontSee('DEMO');
    }

    public function test_registration_flow_page_lists_every_patient_type(): void
    {
        $this->get(route('pendaftaran.alur'))
            ->assertOk()
            ->assertSee('Alur Pendaftaran')
            ->assertSeeInOrder(['Pasien Umum', 'Pasien BPJS', 'Gawat Darurat', 'Rawat Inap'])
            ->assertSee('Surat Eligibilitas Peserta (SEP)', false)
            ->assertSee('https://ehealth.surabaya.go.id/pendaftaranv2/', false);
    }

    public function test_old_registration_flow_url_redirects(): void
    {
        $this->get('/informasi/alur-pendaftaran')->assertRedirect('/pendaftaran/alur')->assertStatus(301);
    }

    public function test_tariff_search_terms_are_rendered(): void
    {
        $this->get(route('informasi.tarif'))->assertOk()->assertSee('persalinan normal', false);
    }

    public function test_surgery_schedule_never_shows_patient_fields_and_ignores_bad_dates(): void
    {
        $this->get(route('informasi.jadwal-operasi', ['tanggal' => '1999-01-01']))
            ->assertOk()
            ->assertSee('Nama dan data pasien tidak ditampilkan')
            ->assertDontSee('No. RM');
    }

    public function test_room_json_has_totals(): void
    {
        $this->getJson(route('informasi.ketersediaan-kamar.json'))
            ->assertOk()
            ->assertJsonStructure(['updated_at', 'totals' => ['total', 'available', 'occupied', 'occupancy'], 'rooms' => [['code', 'available', 'total', 'level']]]);
    }

    public function test_driver_switch_binds_database_implementation(): void
    {
        $this->assertInstanceOf(DemoRoomAvailabilityRepository::class, app(RoomAvailabilityRepository::class));

        config(['simrs.drivers.rooms' => 'database']);
        $this->app->forgetInstance(RoomAvailabilityRepository::class);

        $this->assertInstanceOf(DatabaseRoomAvailabilityRepository::class, app(RoomAvailabilityRepository::class));
    }
}
