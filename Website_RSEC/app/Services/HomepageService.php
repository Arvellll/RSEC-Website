<?php

namespace App\Services;

use Illuminate\Support\Carbon;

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
                    'specialty' => $specialty,
                    'clinic' => $clinic['name'].' · '.$clinic['floor_label'],
                    'days' => array_map(fn (int $d) => DoctorScheduleService::DAY_SHORT[$d], $clinic['open_days']),
                    'times' => array_map(
                        fn (array $row) => $row['days'].' · '.$row['time'].($row['type'] === 'sore' ? ' (sore)' : ''),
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
     * @return list<array{title: string, excerpt: string, category: string, date: Carbon, is_demo: bool}>
     */
    public function latestNews(): array
    {
        return [
            [
                'title' => 'Contoh berita utama: kegiatan rumah sakit akan tampil di sini',
                'excerpt' => 'Ringkasan berita akan diambil dari CMS. Konten ini adalah contoh tata letak dan bukan informasi resmi rumah sakit.',
                'category' => 'Kegiatan',
                'date' => Carbon::create(2026, 12, 10),
                'is_demo' => true,
            ],
            [
                'title' => 'Contoh pengumuman perubahan jadwal layanan',
                'excerpt' => 'Pengumuman resmi akan dikelola melalui dashboard admin.',
                'category' => 'Pengumuman',
                'date' => Carbon::create(2026, 12, 5),
                'is_demo' => true,
            ],
            [
                'title' => 'Contoh artikel kesehatan untuk ibu dan anak',
                'excerpt' => 'Artikel edukasi kesehatan dari tenaga medis akan tampil di bagian ini.',
                'category' => 'Artikel Kesehatan',
                'date' => Carbon::create(2026, 11, 28),
                'is_demo' => true,
            ],
        ];
    }
}
