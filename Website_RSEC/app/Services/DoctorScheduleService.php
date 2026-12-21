<?php

namespace App\Services;

use App\Contracts\Simrs\DoctorScheduleRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Menyiapkan data halaman Jadwal Dokter.
 *
 * Data mentah berasal dari DoctorScheduleRepository: config (demo) atau
 * database SIMRS, dipilih lewat config/simrs.php. Bentuk keluaran tetap sama.
 */
class DoctorScheduleService
{
    public function __construct(private DoctorScheduleRepository $source) {}

    public const TIMEZONE = 'Asia/Jakarta';

    public const DAY_NAMES = [
        1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
        5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu',
    ];

    public const DAY_SHORT = [
        1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam',
        5 => 'Jum', 6 => 'Sab', 7 => 'Min',
    ];

    /** Semua klinik yang sudah diolah, berurutan sesuai config. */
    public function clinics(): array
    {
        $floors = config('doctor_schedule.floors');
        $defaults = config('doctor_schedule.default_sessions');

        return collect($this->rawClinics())
            ->map(function (array $clinic) use ($floors, $defaults) {
                $sessions = collect([...($clinic['sessions'] ?? $defaults), ...($clinic['extra_sessions'] ?? [])])
                    ->map(fn (array $s) => [
                        'days' => $s['days'],
                        'start' => $s['start'],
                        'end' => $s['end'],
                        'type' => $s['type'] ?? 'pagi',
                        'label' => $this->formatTime($s['start']).' – '.$this->formatTime($s['end']),
                    ])
                    ->sortBy('start')
                    ->values();

                $doctors = collect($clinic['doctors'])
                    ->map(fn (string $name) => ['name' => $name, 'initials' => $this->initials($name)])
                    ->all();

                return [
                    'slug' => $clinic['slug'],
                    'name' => $clinic['name'],
                    'specialty' => $clinic['specialty'],
                    'icon' => $clinic['icon'],
                    'floor' => $clinic['floor'],
                    'floor_label' => $floors[$clinic['floor']] ?? $clinic['floor'],
                    'doctors' => $doctors,
                    'sessions' => $sessions->all(),
                    'summary' => $this->summarize($sessions->all()),
                    'week' => $this->week($sessions->all()),
                    'open_days' => $sessions->pluck('days')->flatten()->unique()->sort()->values()->all(),
                    'has_afternoon' => $sessions->contains('type', 'sore'),
                    'search' => Str::lower(Str::ascii(implode(' ', [
                        $clinic['name'], $clinic['specialty'], ...$clinic['doctors'],
                    ]))),
                ];
            })
            ->all();
    }

    /** Klinik dikelompokkan per lantai: [floorKey => [label, clinics]]. */
    public function groupedByFloor(array $clinics): array
    {
        return collect(config('doctor_schedule.floors'))
            ->map(fn (string $label, string $key) => [
                'key' => $key,
                'label' => $label,
                'clinics' => array_values(array_filter($clinics, fn ($c) => $c['floor'] === $key)),
            ])
            ->filter(fn ($floor) => count($floor['clinics']) > 0)
            ->values()
            ->all();
    }

    public function stats(array $clinics): array
    {
        $doctors = collect($clinics)->pluck('doctors')->flatten(1)->pluck('name')->unique();

        return [
            'clinics' => count($clinics),
            'doctors' => $doctors->count(),
            'afternoon' => collect($clinics)->where('has_afternoon', true)->count(),
        ];
    }

    public function updatedAt(): Carbon
    {
        return Carbon::instance($this->source->updatedAt())->setTimezone(self::TIMEZONE)->locale('id');
    }

    public function now(): Carbon
    {
        return Carbon::now(self::TIMEZONE)->locale('id');
    }

    // -------------------------------------------------------------------------

    protected function rawClinics(): array
    {
        $ttl = (int) config('simrs.cache_ttl.doctor_schedule', 0);

        return $ttl > 0
            ? Cache::store(config('simrs.cache_store'))->remember('simrs.doctor_schedule', $ttl, fn () => $this->source->clinics())
            : $this->source->clinics();
    }

    /** "07:00" → "07.00" (format jam Indonesia). */
    protected function formatTime(string $time): string
    {
        return str_replace(':', '.', $time);
    }

    /** Inisial dua huruf untuk avatar: "dr. Risa Natalia S., Sp.P" → "RN". */
    protected function initials(string $name): string
    {
        $plain = preg_replace('/^(drg?\.)\s*/i', '', Str::before($name, ','));
        $words = preg_split('/\s+/', trim($plain));

        return Str::upper(collect($words)->take(2)->map(fn ($w) => Str::substr($w, 0, 1))->implode(''));
    }

    /**
     * Ringkasan per baris yang mudah dibaca, sesi dengan jam sama digabung:
     * [['days' => 'Senin – Kamis', 'time' => '07.00 – 13.00', 'type' => 'pagi'], ...]
     */
    protected function summarize(array $sessions): array
    {
        return collect($sessions)
            ->groupBy(fn ($s) => $s['type'].'|'.$s['label'])
            ->map(fn ($group) => [
                'days' => $this->dayRange($group->pluck('days')->flatten()->unique()->sort()->values()->all()),
                'time' => $group->first()['label'],
                'type' => $group->first()['type'],
                'first_day' => $group->pluck('days')->flatten()->min(),
            ])
            ->sortBy([['type', 'asc'], ['first_day', 'asc']]) // 'pagi' < 'sore'
            ->values()
            ->all();
    }

    /** Jadwal per hari (1–7) untuk strip mingguan. */
    protected function week(array $sessions): array
    {
        $week = [];

        foreach (self::DAY_NAMES as $day => $name) {
            $week[$day] = [
                'name' => $name,
                'short' => self::DAY_SHORT[$day],
                'sessions' => collect($sessions)
                    ->filter(fn ($s) => in_array($day, $s['days'], true))
                    ->map(fn ($s) => ['label' => $s['label'], 'type' => $s['type']])
                    ->values()
                    ->all(),
            ];
        }

        return $week;
    }

    /** [1,2,3,4] → "Senin – Kamis"; [2,4] → "Selasa & Kamis". */
    protected function dayRange(array $days): string
    {
        $runs = [];

        foreach ($days as $day) {
            $last = array_key_last($runs);

            if ($last !== null && end($runs[$last]) === $day - 1) {
                $runs[$last][] = $day;
            } else {
                $runs[] = [$day];
            }
        }

        $parts = array_map(fn ($run) => count($run) >= 3
            ? self::DAY_NAMES[$run[0]].' – '.self::DAY_NAMES[end($run)]
            : implode(', ', array_map(fn ($d) => self::DAY_NAMES[$d], $run)), $runs);

        // Gabungkan dengan koma, dan "&" untuk bagian terakhir
        $flat = explode(', ', implode(', ', $parts));

        return count($flat) > 1
            ? implode(', ', array_slice($flat, 0, -1)).' & '.end($flat)
            : $flat[0];
    }
}
