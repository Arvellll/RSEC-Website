<?php

namespace App\Contracts\Simrs;

use Carbon\CarbonInterface;

/**
 * Data untuk formulir janji temu dokter: siapa yang bisa dipilih dan
 * slot jam mana yang masih kosong.
 *
 * Bentuk satu dokter (doctors()):
 *
 *   [
 *     'id'          => 'D0123',            // ID dokter di SIMRS, string
 *     'name'        => 'dr. A, Sp.A',
 *     'clinic_slug' => 'klinik-anak',      // sama dengan slug di jadwal dokter
 *     'clinic_name' => 'Klinik Anak',
 *     'days'        => [1, 3],             // hari praktik (ISO-8601)
 *   ]
 *
 * Bentuk satu slot (slots()):
 *
 *   ['time' => '07:30', 'remaining' => 3]  // remaining 0 = penuh
 */
interface AppointmentRepository
{
    /** @return list<array<string, mixed>> */
    public function doctors(): array;

    /** @return list<array{time: string, remaining: int}> */
    public function slots(string $doctorId, CarbonInterface $date): array;
}
