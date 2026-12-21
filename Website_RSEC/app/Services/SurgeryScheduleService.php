<?php

namespace App\Services;

use App\Contracts\Simrs\SurgeryScheduleRepository;
use App\Services\Simrs\RemembersSimrsData;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class SurgeryScheduleService
{
    use RemembersSimrsData;

    public const STATUSES = [
        'terjadwal' => ['label' => 'Terjadwal', 'tone' => 'neutral'],
        'persiapan' => ['label' => 'Persiapan', 'tone' => 'info'],
        'berlangsung' => ['label' => 'Berlangsung', 'tone' => 'warning'],
        'selesai' => ['label' => 'Selesai', 'tone' => 'success'],
        'ditunda' => ['label' => 'Ditunda', 'tone' => 'danger'],
    ];

    public function __construct(private SurgeryScheduleRepository $source) {}

    /** Hari yang bisa dipilih: hari ini sampai 6 hari ke depan. */
    public function days(): array
    {
        $today = $this->now()->startOfDay();

        return collect(range(0, 6))
            ->map(fn (int $i) => $today->copy()->addDays($i))
            ->all();
    }

    /** Operasi pada tanggal itu, diurutkan per jam, status hari ini disesuaikan jam sekarang. */
    public function forDate(CarbonInterface $date): array
    {
        $items = $this->remember('surgery.'.$date->format('Y-m-d'), 'surgery_schedule', fn () => $this->source->forDate($date));
        $now = $this->now();
        $isToday = $date->isSameDay($now);

        return collect($items)
            ->map(function (array $item) use ($date, $now, $isToday) {
                $status = $item['status'] ?? 'terjadwal';

                // Data demo tidak tahu jam sekarang; hitung status dari jam bila masih "terjadwal".
                if ($isToday && $status === 'terjadwal' && ! empty($item['end'])) {
                    $start = Carbon::parse($date->format('Y-m-d').' '.$item['start'], 'Asia/Jakarta');
                    $end = Carbon::parse($date->format('Y-m-d').' '.$item['end'], 'Asia/Jakarta');
                    $status = match (true) {
                        $now->gte($end) => 'selesai',
                        $now->gte($start) => 'berlangsung',
                        $now->gte($start->copy()->subMinutes(30)) => 'persiapan',
                        default => 'terjadwal',
                    };
                }

                return $item + [
                    'status_key' => $status,
                    'status_label' => self::STATUSES[$status]['label'] ?? ucfirst($status),
                    'status_tone' => self::STATUSES[$status]['tone'] ?? 'neutral',
                    'time_label' => str_replace(':', '.', $item['start']).(! empty($item['end']) ? ' – '.str_replace(':', '.', $item['end']) : ''),
                ];
            })
            ->sortBy('start')
            ->values()
            ->all();
    }

    public function summary(array $items): array
    {
        $statuses = collect($items)->countBy('status_key');

        return [
            'total' => count($items),
            'rooms' => collect($items)->pluck('room')->unique()->count(),
            'done' => $statuses['selesai'] ?? 0,
            'ongoing' => ($statuses['berlangsung'] ?? 0) + ($statuses['persiapan'] ?? 0),
        ];
    }

    public function updatedAt(): Carbon
    {
        return Carbon::instance($this->source->updatedAt())->setTimezone('Asia/Jakarta')->locale('id');
    }

    public function now(): Carbon
    {
        return Carbon::now('Asia/Jakarta')->locale('id');
    }
}
