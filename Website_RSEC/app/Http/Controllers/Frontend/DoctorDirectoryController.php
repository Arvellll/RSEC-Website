<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\DoctorScheduleService;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Halaman Dokter Kami: direktori semua dokter dari sumber yang sama dengan
 * Jadwal Dokter (DoctorScheduleService). Dokter yang praktik di beberapa
 * klinik ditampilkan sekali, dengan semua kliniknya.
 */
class DoctorDirectoryController extends Controller
{
    public function __invoke(DoctorScheduleService $schedule): View
    {
        $clinics = $schedule->clinics();

        $doctors = collect($clinics)
            ->flatMap(fn (array $clinic) => collect($clinic['doctors'])->map(fn (array $doctor) => [...$doctor, 'clinic' => $clinic]))
            ->groupBy('name')
            ->map(function ($rows) {
                $first = $rows->first();
                $clinics = $rows->pluck('clinic');

                return [
                    'slug' => $first['clinic']['slug'],
                    'name' => $first['name'],
                    'initials' => $first['initials'],
                    'icon' => $first['clinic']['icon'],
                    'specialty' => $clinics->pluck('specialty')->unique()->join(' · '),
                    'clinic' => $clinics->map(fn ($c) => $c['name'].' · '.$c['floor_label'])->join(', '),
                    'days' => $clinics->pluck('open_days')->flatten()->unique()->sort()
                        ->map(fn (int $d) => DoctorScheduleService::DAY_SHORT[$d])->values()->all(),
                    'times' => $this->times($clinics),
                    'clinic_slugs' => $clinics->pluck('slug')->all(),
                    'search' => Str::lower(Str::ascii($first['name'].' '.$clinics->map(fn ($c) => $c['name'].' '.$c['specialty'])->join(' '))),
                ];
            })
            ->sortBy(fn (array $d) => Str::lower(preg_replace('/^(drg?\.)\s*/i', '', $d['name'])))
            ->values();

        $withDoctors = collect($clinics)->filter(fn (array $c) => $c['doctors'] !== []);

        return view('pages.dokter.index', [
            'hospital' => config('hospital'),
            'doctors' => $doctors->all(),
            'clinicOptions' => $withDoctors->map(fn (array $c) => ['slug' => $c['slug'], 'name' => $c['name']])
                ->sortBy('name')->values()->all(),
            'clinicCount' => $withDoctors->count(),
            'updatedAt' => $schedule->updatedAt(),
        ]);
    }

    /**
     * Baris jam praktik. Nama klinik hanya ditulis bila dokter praktik di
     * beberapa klinik dengan jam yang berbeda; jam yang sama cukup sekali.
     *
     * @return list<string>
     */
    private function times(Collection $clinics): array
    {
        $lines = $clinics->map(fn (array $c) => collect($c['summary'])->map(
            fn (array $row) => $row['days'].' · '.$row['time'].' WIB'.($row['type'] === 'sore' ? ' (sore)' : '')
        )->all());

        if ($lines->unique(fn (array $l) => implode('|', $l))->count() === 1) {
            return $lines->first();
        }

        return $clinics->flatMap(fn (array $c, int $i) => collect($lines[$i])
            ->map(fn (string $line) => Str::after($c['name'], 'Klinik ').': '.$line))->values()->all();
    }
}
