<?php

namespace App\Services;


/**
 * Menyediakan konten dinamis beranda.
 *
 * Dokter unggulan diambil dari jadwal resmi (DoctorScheduleService).
 * Berita masih DATA DEMO karena tabel dan CMS
 * belum dibangun (Phase 5/6). Setiap item demo memiliki 'is_demo' => true
 * dan ditampilkan dengan label DEMO. Saat model Eloquent tersedia, ganti
 * isi kedua method ini dengan query; bentuk array yang dikembalikan
 * sengaja disamakan dengan atribut model nantinya.
 */
class HomepageService
{
    /**
     * Dokter yang ditampilkan di beranda: [slug klinik, urutan dokter, label spesialisasi].
     * Nama & jadwal diambil dari config/doctor_schedule.php (data resmi).
     */
    protected const FEATURED = [
        ['anak', 0, 'Spesialis Anak'],
        ['obgyn', 0, 'Spesialis Obstetri & Ginekologi'],
        ['penyakit-dalam', 0, 'Spesialis Penyakit Dalam'],
        ['jantung', 0, 'Spesialis Jantung & Pembuluh Darah'],
        ['bedah-anak', 0, 'Spesialis Bedah Anak'],
        ['mata', 0, 'Spesialis Mata'],
    ];

    public function __construct(protected DoctorScheduleService $schedule) {}

    /**
     * @return list<array{name: string, specialty: string, clinic: string, days: list<string>, times: list<string>, is_demo: bool}>
     */
    public function featuredDoctors(): array
    {
        $clinics = collect($this->schedule->clinics())->keyBy('slug');

        return collect(self::FEATURED)
            ->map(function (array $item) use ($clinics) {
                [$slug, $index, $specialty] = $item;
                $clinic = $clinics->get($slug);
                $doctor = $clinic['doctors'][$index] ?? null;

                if (! $clinic || ! $doctor) {
                    return null;
                }

                return [
                    'slug' => $slug,
                    'name' => $doctor['name'],
                    'initials' => $doctor['initials'],
                    'icon' => $clinic['icon'],
                    'specialty' => $specialty,
                    'clinic' => $clinic['name'].' · '.$clinic['floor_label'],
                    'days' => array_map(fn (int $d) => DoctorScheduleService::DAY_SHORT[$d], $clinic['open_days']),
                    'times' => array_map(
                        fn (array $row) => $row['days'].' · '.$row['time'].' WIB'.($row['type'] === 'sore' ? ' (sore)' : ''),
                        $clinic['summary'],
                    ),
                    'is_demo' => false,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Berita terbaru untuk beranda (sumber yang sama dengan halaman Berita).
     *
     * @return list<array<string, mixed>>
     */
    public function latestNews(): array
    {
        return app(NewsService::class)->latest(3)->all();
    }
}
