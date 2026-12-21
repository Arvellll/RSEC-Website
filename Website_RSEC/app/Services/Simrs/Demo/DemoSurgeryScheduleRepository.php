<?php

namespace App\Services\Simrs\Demo;

use App\Contracts\Simrs\DoctorScheduleRepository;
use App\Contracts\Simrs\SurgeryScheduleRepository;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * DEMO: jadwal operasi contoh. Dibuat dari nama dokter bedah di jadwal
 * dokter dan selalu sama untuk tanggal yang sama, supaya tampilan stabil.
 */
class DemoSurgeryScheduleRepository implements SurgeryScheduleRepository
{
    /** [slug klinik => [spesialisasi, daftar tindakan umum]] */
    private const PROCEDURES = [
        'obgyn' => ['Obstetri & Ginekologi', ['Sectio caesarea', 'Kuretase', 'Histerektomi', 'Laparoskopi ginekologi']],
        'bedah-umum' => ['Bedah Umum', ['Apendektomi', 'Herniorafi', 'Eksisi tumor jinak', 'Kolesistektomi laparoskopi']],
        'orthopedi' => ['Orthopedi', ['Pemasangan pen (ORIF)', 'Pelepasan implan', 'Artroskopi lutut']],
        'bedah-urologi' => ['Urologi', ['URS litotripsi', 'TURP', 'Sirkumsisi']],
        'mata' => ['Mata', ['Operasi katarak (fakoemulsifikasi)', 'Eksisi pterigium']],
        'tht' => ['THT', ['Tonsilektomi', 'Septoplasti']],
        'bedah-anak' => ['Bedah Anak', ['Herniotomi anak', 'Orkidopeksi']],
        'bedah-plastik' => ['Bedah Plastik', ['Debridemen & skin graft', 'Rekonstruksi bibir sumbing']],
    ];

    private const ROOMS = ['Kamar Operasi 1', 'Kamar Operasi 2', 'Kamar Operasi 3'];

    public function __construct(private DoctorScheduleRepository $doctors) {}

    public function forDate(CarbonInterface $date): array
    {
        // Tidak ada operasi elektif di hari Minggu.
        if ($date->isSunday()) {
            return [];
        }

        $surgeons = collect($this->doctors->clinics())
            ->filter(fn ($c) => isset(self::PROCEDURES[$c['slug']]) && $c['doctors'])
            ->mapWithKeys(fn ($c) => [$c['slug'] => $c['doctors']]);

        $seed = crc32($date->format('Y-m-d'));
        $pick = function (array $list, int $n) use ($seed) {
            return $list[($seed >> ($n % 24)) % count($list)];
        };

        $items = [];
        $perRoom = $date->isSaturday() ? 2 : 4;

        foreach (self::ROOMS as $r => $room) {
            $time = Carbon::parse($date->format('Y-m-d').' 07:30', 'Asia/Jakarta');

            for ($i = 0; $i < $perRoom; $i++) {
                $n = $r * 7 + $i * 3;
                $slug = $pick(array_keys($surgeons->all()), $n);
                [$specialty, $procedures] = self::PROCEDURES[$slug];
                $minutes = [60, 90, 120][($seed >> ($n % 20)) % 3];
                $end = $time->copy()->addMinutes($minutes);

                $items[] = [
                    'id' => sprintf('OK-%s-%d%02d', $date->format('Ymd'), $r + 1, $i + 1),
                    'start' => $time->format('H:i'),
                    'end' => $end->format('H:i'),
                    'room' => $room,
                    'specialty' => $specialty,
                    'procedure' => $pick($procedures, $n + 1),
                    'surgeon' => $pick($surgeons[$slug], $n + 2),
                    'status' => ($seed >> $n) % 13 === 0 ? 'ditunda' : 'terjadwal',
                ];

                $time = $end->addMinutes(30); // jeda persiapan ruang
            }
        }

        return $items;
    }

    public function updatedAt(): CarbonInterface
    {
        return Carbon::now('Asia/Jakarta')->startOfHour();
    }
}
