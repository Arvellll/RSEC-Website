<?php

namespace App\Contracts\Simrs;

use Carbon\CarbonInterface;

/**
 * Jadwal operasi terencana (elektif) di instalasi bedah sentral.
 *
 * PRIVASI: halaman ini publik. Jangan kembalikan nama pasien, No. RM,
 * NIK, diagnosis, atau data lain yang bisa mengenali pasien (UU 27/2022
 * tentang Pelindungan Data Pribadi; data kesehatan termasuk data spesifik).
 *
 * Bentuk satu operasi:
 *
 *   [
 *     'id'        => 'OK-20261221-001',        // unik di hari itu
 *     'start'     => '08:00',                  // "HH:MM"
 *     'end'       => '09:30',                  // perkiraan selesai, boleh null
 *     'room'      => 'Kamar Operasi 1',
 *     'specialty' => 'Obstetri & Ginekologi',
 *     'procedure' => 'Sectio caesarea',        // nama tindakan umum, tanpa diagnosis
 *     'surgeon'   => 'dr. A, Sp.OG',
 *     'status'    => 'terjadwal',              // terjadwal|persiapan|berlangsung|selesai|ditunda
 *   ]
 */
interface SurgeryScheduleRepository
{
    /** @return list<array<string, mixed>> */
    public function forDate(CarbonInterface $date): array;

    public function updatedAt(): CarbonInterface;
}
