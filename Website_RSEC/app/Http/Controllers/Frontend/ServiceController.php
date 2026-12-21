<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\DoctorScheduleService;
use Illuminate\View\View;

/**
 * Halaman Pelayanan: daftar semua layanan dan detail per layanan.
 * Konten diambil dari config/pelayanan.php; daftar klinik untuk
 * Rawat Jalan & Pelayanan Spesialis memakai data jadwal dokter agar
 * tidak ada dua sumber data klinik yang berbeda.
 */
class ServiceController extends Controller
{
    /** Klinik non-spesialis yang tidak ditampilkan di halaman Pelayanan Spesialis. */
    private const NON_SPECIALIST = ['mcu', 'gigi-umum', 'pijat-bayi', 'gizi', 'psikolog', 'laktasi'];

    public function index(DoctorScheduleService $schedule): View
    {
        return view('pages.pelayanan.index', [
            'hospital' => config('hospital'),
            'services' => config('pelayanan'),
            'clinicCount' => count($schedule->clinics()),
        ]);
    }

    public function show(string $slug, DoctorScheduleService $schedule): View
    {
        $services = config('pelayanan');
        abort_unless(isset($services[$slug]), 404);

        $service = $services[$slug];
        $floors = [];

        if (isset($service['clinics'])) {
            $clinics = $schedule->clinics();

            if ($service['clinics'] === 'specialist') {
                $clinics = array_values(array_filter(
                    $clinics,
                    fn (array $c) => ! in_array($c['slug'], self::NON_SPECIALIST, true),
                ));
            }

            $floors = $schedule->groupedByFloor($clinics);
        }

        return view('pages.pelayanan.show', [
            'hospital' => config('hospital'),
            'slug' => $slug,
            'service' => $service,
            'floors' => $floors,
            'related' => collect($service['related'] ?? [])
                ->filter(fn (string $key) => isset($services[$key]))
                ->mapWithKeys(fn (string $key) => [$key => $services[$key]])
                ->all(),
        ]);
    }
}
