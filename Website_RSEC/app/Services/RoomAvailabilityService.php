<?php

namespace App\Services;

use App\Contracts\Simrs\RoomAvailabilityRepository;
use App\Services\Simrs\RemembersSimrsData;
use Illuminate\Support\Carbon;

class RoomAvailabilityService
{
    use RemembersSimrsData;

    public const CLASSES = [
        'vip' => 'VIP',
        'kelas-1' => 'Kelas 1',
        'kelas-2' => 'Kelas 2',
        'kelas-3' => 'Kelas 3',
        'intensif' => 'Perawatan Intensif',
        'isolasi' => 'Isolasi',
    ];

    public function __construct(private RoomAvailabilityRepository $source) {}

    /** Ruangan dengan jumlah tersedia dan tingkat keterisian. */
    public function rooms(): array
    {
        return collect($this->remember('rooms', 'rooms', fn () => $this->source->rooms()))
            ->map(function (array $room) {
                $total = max(0, (int) $room['total']);
                $occupied = min($total, max(0, (int) $room['occupied']));
                $available = $total - $occupied;

                return $room + [
                    'available' => $available,
                    'occupancy' => $total ? (int) round($occupied / $total * 100) : 0,
                    'level' => match (true) {
                        $available === 0 => 'full',
                        $available <= max(1, (int) floor($total * 0.2)) => 'low',
                        default => 'ok',
                    },
                    'gender_label' => ['L' => 'Laki-laki', 'P' => 'Perempuan'][$room['gender'] ?? ''] ?? 'Laki-laki & perempuan',
                ];
            })
            ->all();
    }

    /** Ruangan dikelompokkan per kelas, mengikuti urutan CLASSES. */
    public function grouped(array $rooms): array
    {
        return collect(self::CLASSES)
            ->map(function (string $label, string $key) use ($rooms) {
                $items = array_values(array_filter($rooms, fn ($r) => $r['class'] === $key));

                return [
                    'key' => $key,
                    'label' => $label,
                    'rooms' => $items,
                    'total' => array_sum(array_column($items, 'total')),
                    'available' => array_sum(array_column($items, 'available')),
                ];
            })
            ->filter(fn ($g) => $g['rooms'])
            ->values()
            ->all();
    }

    public function totals(array $rooms): array
    {
        $total = array_sum(array_column($rooms, 'total'));
        $available = array_sum(array_column($rooms, 'available'));

        return [
            'total' => $total,
            'available' => $available,
            'occupied' => $total - $available,
            'occupancy' => $total ? (int) round(($total - $available) / $total * 100) : 0,
        ];
    }

    public function updatedAt(): Carbon
    {
        return Carbon::instance($this->source->updatedAt())->setTimezone('Asia/Jakarta')->locale('id');
    }
}
