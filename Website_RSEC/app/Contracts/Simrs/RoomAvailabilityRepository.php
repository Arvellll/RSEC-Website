<?php

namespace App\Contracts\Simrs;

use Carbon\CarbonInterface;

/**
 * Ketersediaan tempat tidur rawat inap (mirip data SIRANAP Kemenkes).
 *
 * Bentuk satu ruangan:
 *
 *   [
 *     'code'     => 'RI-K1-A',
 *     'name'     => 'Rawat Inap Kelas 1 A',
 *     'class'    => 'kelas-1',     // vip | kelas-1 | kelas-2 | kelas-3 | intensif | isolasi
 *     'unit'     => 'Dewasa',      // Dewasa | Anak | Kebidanan | Bayi | ...
 *     'total'    => 12,            // jumlah tempat tidur yang beroperasi
 *     'occupied' => 9,             // terisi
 *     'gender'   => 'campur',      // L | P | campur
 *   ]
 *
 * Jumlah tersedia dihitung di RoomAvailabilityService (total - occupied).
 */
interface RoomAvailabilityRepository
{
    /** @return list<array<string, mixed>> */
    public function rooms(): array;

    public function updatedAt(): CarbonInterface;
}
