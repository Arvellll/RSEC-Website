<?php

namespace Tests\Feature;

use App\Contracts\Simrs\RegistrationGateway;
use App\Models\OnlineRegistration;
use App\Services\AppointmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class OnlineRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function patient(array $overrides = []): array
    {
        return [
            'patient_name' => 'Siti Aminah',
            'nik' => '3578 0123 4567 8901',
            'birth_date' => '1990-05-12',
            'gender' => 'P',
            'phone' => '0812-3456-7890',
            'guarantor' => 'umum',
            'consent' => '1',
            ...$overrides,
        ];
    }

    private function nextWeekday(): string
    {
        $date = Carbon::now('Asia/Jakarta')->addDay();
        while ($date->isWeekend() || in_array($date->toDateString(), config('simrs.appointments.holidays'), true)) {
            $date->addDay();
        }

        return $date->toDateString();
    }

    public function test_mcu_registration_is_stored_with_encrypted_nik(): void
    {
        $this->post(route('pendaftaran.mcu.store'), $this->patient([
            'package' => 'kerja',
            'visit_date' => $this->nextWeekday(),
        ]))->assertRedirect(route('pendaftaran.terkirim'));

        $registration = OnlineRegistration::sole();
        $this->assertSame('mcu', $registration->type);
        $this->assertSame('3578012345678901', $registration->nik);
        $this->assertSame('081234567890', $registration->phone);
        $this->assertSame('kerja', $registration->details['package']);
        $this->assertMatchesRegularExpression('/^MCU-\d{6}-[A-Z2-9]{4}$/', $registration->code);

        $raw = DB::table('online_registrations')->value('nik');
        $this->assertStringNotContainsString('3578012345678901', $raw);

        $this->followingRedirects()
            ->post(route('pendaftaran.mcu.store'), $this->patient(['package' => 'dasar', 'visit_date' => $this->nextWeekday()]))
            ->assertOk()
            ->assertSee('Kode pendaftaran')
            ->assertDontSee('3578012345678901');
    }

    public function test_invalid_input_returns_indonesian_errors(): void
    {
        $sunday = Carbon::now('Asia/Jakarta')->next(Carbon::SUNDAY)->toDateString();

        $this->from(route('pendaftaran.mcu'))
            ->post(route('pendaftaran.mcu.store'), $this->patient([
                'nik' => '123',
                'phone' => '12345',
                'package' => 'tidak-ada',
                'visit_date' => $sunday,
                'consent' => null,
            ]))
            ->assertRedirect(route('pendaftaran.mcu'))
            ->assertSessionHasErrors(['nik', 'phone', 'package', 'visit_date', 'consent']);

        $this->assertSame('NIK harus 16 angka.', session('errors')->first('nik'));
        $this->assertDatabaseCount('online_registrations', 0);
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->post(route('pendaftaran.hemodialisa.store'), $this->patient([
            'patient_type' => 'baru', 'schedule' => 'senin-kamis', 'shift' => 'pagi',
            'visit_date' => $this->nextWeekday(), 'referrer' => 'RS Asal',
            'website' => 'http://spam.example',
        ]))->assertSessionHasErrors('website');

        $this->assertDatabaseCount('online_registrations', 0);
    }

    public function test_hemodialysis_registration(): void
    {
        $this->post(route('pendaftaran.hemodialisa.store'), $this->patient([
            'patient_type' => 'traveling', 'schedule' => 'selasa-jumat', 'shift' => 'siang',
            'visit_date' => $this->nextWeekday(), 'referrer' => 'Unit HD RS Malang',
        ]))->assertRedirect(route('pendaftaran.terkirim'));

        $this->assertSame('selasa-jumat', OnlineRegistration::sole()->details['schedule']);
    }

    public function test_appointment_slots_and_booking(): void
    {
        $service = app(AppointmentService::class);
        [$doctor, $date, $slot, $full] = $this->findSlots($service);

        $this->getJson(route('pendaftaran.janji-temu.slot', ['dokter' => $doctor['id'], 'tanggal' => $date]))
            ->assertOk()
            ->assertJsonFragment(['time' => $slot['time']]);

        $base = $this->patient([
            'doctor_id' => $doctor['id'],
            'visit_date' => $date,
            'patient_status' => 'baru',
        ]);

        if ($full) {
            $this->post(route('pendaftaran.janji-temu.store'), [...$base, 'visit_time' => $full['time']])
                ->assertSessionHasErrors('visit_time');
        }

        $this->post(route('pendaftaran.janji-temu.store'), [...$base, 'visit_time' => $slot['time']])
            ->assertRedirect(route('pendaftaran.terkirim'));

        $registration = OnlineRegistration::sole();
        $this->assertSame($doctor['name'], $registration->doctor_name);
        $this->assertSame($slot['time'], $registration->visit_time);
    }

    public function test_returning_patient_needs_record_number(): void
    {
        $this->post(route('pendaftaran.janji-temu.store'), $this->patient([
            'patient_status' => 'lama', 'doctor_id' => 'x', 'visit_date' => $this->nextWeekday(), 'visit_time' => '08:00',
        ]))->assertSessionHasErrors('medical_record_no');
    }

    public function test_gateway_failure_keeps_registration(): void
    {
        $this->app->instance(RegistrationGateway::class, new class implements RegistrationGateway
        {
            public function submit(OnlineRegistration $registration): ?string
            {
                throw new RuntimeException('SIMRS tidak bisa dihubungi');
            }
        });

        $this->post(route('pendaftaran.mcu.store'), $this->patient([
            'package' => 'dasar', 'visit_date' => $this->nextWeekday(),
        ]))->assertRedirect(route('pendaftaran.terkirim'));

        $this->assertSame('gagal', OnlineRegistration::sole()->status);
    }

    public function test_holidays_are_not_bookable(): void
    {
        config(['simrs.appointments.holidays' => [$this->nextWeekday()]]);
        $holiday = config('simrs.appointments.holidays')[0];

        $dates = collect(app(AppointmentService::class)->bookableDates())->map->toDateString();
        $this->assertNotContains($holiday, $dates);

        $this->post(route('pendaftaran.mcu.store'), $this->patient(['package' => 'dasar', 'visit_date' => $holiday]))
            ->assertSessionHasErrors('visit_date');
    }

    public function test_confirmation_page_requires_fresh_submission(): void
    {
        $this->get(route('pendaftaran.terkirim'))->assertRedirect(route('home'));
    }

    /** Cari dokter + tanggal yang punya slot kosong (dan bila ada, slot penuh). */
    private function findSlots(AppointmentService $service): array
    {
        foreach ($service->doctors() as $doctor) {
            foreach ($service->bookableDates() as $date) {
                $slots = collect($service->slots($doctor['id'], $date));
                $open = $slots->firstWhere(fn ($s) => $s['remaining'] > 0);
                if ($open) {
                    return [$doctor, $date->toDateString(), $open, $slots->firstWhere('remaining', 0)];
                }
            }
        }

        $this->fail('Tidak ada slot demo yang tersedia.');
    }
}
