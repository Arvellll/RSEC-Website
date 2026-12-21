<?php

namespace App\Contracts\Simrs;

use Carbon\CarbonInterface;

/**
 * Jadwal praktik dokter rawat jalan.
 *
 * Bentuk satu klinik (sama dengan config/doctor_schedule.php):
 *
 *   [
 *     'slug'      => 'klinik-anak',            // unik, huruf kecil + strip
 *     'name'      => 'Klinik Anak',
 *     'specialty' => 'Spesialis Anak',
 *     'icon'      => 'balloon-heart',          // nama ikon Bootstrap Icons
 *     'floor'     => 'lantai-4a',              // kunci di doctor_schedule.floors
 *     'doctors'   => ['dr. A, Sp.A', ...],     // nama lengkap dengan gelar
 *     'sessions'  => [                         // opsional; tanpa ini memakai default_sessions
 *       ['days' => [1, 2, 3, 4], 'start' => '07:00', 'end' => '13:00', 'type' => 'pagi'],
 *     ],
 *     'extra_sessions' => [...],               // opsional, mis. sesi sore
 *   ]
 *
 * Hari memakai ISO-8601: 1 = Senin ... 7 = Minggu. Jam "HH:MM" 24 jam.
 */
interface DoctorScheduleRepository
{
    /** @return list<array<string, mixed>> */
    public function clinics(): array;

    /** Kapan jadwal terakhir diperbarui di sumbernya. */
    public function updatedAt(): CarbonInterface;
}
