<?php

namespace App\Services\Simrs\Demo;

use App\Contracts\Simrs\RoomAvailabilityRepository;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * DEMO: ketersediaan tempat tidur contoh. Nama ruangan dan jumlah tempat
 * tidur BUKAN data rumah sakit; angka terisi berubah tiap jam.
 */
class DemoRoomAvailabilityRepository implements RoomAvailabilityRepository
{
    private const ROOMS = [
        ['code' => 'VIP-A', 'name' => 'VIP', 'class' => 'vip', 'unit' => 'Dewasa', 'total' => 6, 'gender' => 'campur'],
        ['code' => 'K1-D', 'name' => 'Kelas 1 Dewasa', 'class' => 'kelas-1', 'unit' => 'Dewasa', 'total' => 10, 'gender' => 'campur'],
        ['code' => 'K1-KB', 'name' => 'Kelas 1 Kebidanan', 'class' => 'kelas-1', 'unit' => 'Kebidanan', 'total' => 8, 'gender' => 'P'],
        ['code' => 'K2-L', 'name' => 'Kelas 2 Dewasa Laki-laki', 'class' => 'kelas-2', 'unit' => 'Dewasa', 'total' => 12, 'gender' => 'L'],
        ['code' => 'K2-P', 'name' => 'Kelas 2 Dewasa Perempuan', 'class' => 'kelas-2', 'unit' => 'Dewasa', 'total' => 12, 'gender' => 'P'],
        ['code' => 'K2-A', 'name' => 'Kelas 2 Anak', 'class' => 'kelas-2', 'unit' => 'Anak', 'total' => 10, 'gender' => 'campur'],
        ['code' => 'K3-L', 'name' => 'Kelas 3 Dewasa Laki-laki', 'class' => 'kelas-3', 'unit' => 'Dewasa', 'total' => 16, 'gender' => 'L'],
        ['code' => 'K3-P', 'name' => 'Kelas 3 Dewasa Perempuan', 'class' => 'kelas-3', 'unit' => 'Dewasa', 'total' => 16, 'gender' => 'P'],
        ['code' => 'K3-KB', 'name' => 'Kelas 3 Kebidanan', 'class' => 'kelas-3', 'unit' => 'Kebidanan', 'total' => 12, 'gender' => 'P'],
        ['code' => 'K3-A', 'name' => 'Kelas 3 Anak', 'class' => 'kelas-3', 'unit' => 'Anak', 'total' => 12, 'gender' => 'campur'],
        ['code' => 'ICU', 'name' => 'ICU', 'class' => 'intensif', 'unit' => 'Dewasa', 'total' => 6, 'gender' => 'campur'],
        ['code' => 'NICU', 'name' => 'NICU', 'class' => 'intensif', 'unit' => 'Bayi', 'total' => 8, 'gender' => 'campur'],
        ['code' => 'PICU', 'name' => 'PICU', 'class' => 'intensif', 'unit' => 'Anak', 'total' => 4, 'gender' => 'campur'],
        ['code' => 'ISO', 'name' => 'Isolasi', 'class' => 'isolasi', 'unit' => 'Dewasa', 'total' => 4, 'gender' => 'campur'],
    ];

    public function rooms(): array
    {
        $hour = Carbon::now('Asia/Jakarta')->format('YmdH');

        return array_map(function (array $room) use ($hour) {
            $free = crc32($hour.$room['code']) % (int) ceil($room['total'] * 0.45 + 1);

            return $room + ['occupied' => $room['total'] - $free];
        }, self::ROOMS);
    }

    public function updatedAt(): CarbonInterface
    {
        return Carbon::now('Asia/Jakarta')->startOfHour();
    }
}
