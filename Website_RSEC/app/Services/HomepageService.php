<?php

namespace App\Services;

use Illuminate\Support\Carbon;

/**
 * Menyediakan konten dinamis beranda.
 *
 * Saat ini dokter dan berita masih DATA DEMO karena tabel dan CMS
 * belum dibangun (Phase 5/6). Setiap item demo memiliki 'is_demo' => true
 * dan ditampilkan dengan label DEMO. Saat model Eloquent tersedia, ganti
 * isi kedua method ini dengan query; bentuk array yang dikembalikan
 * sengaja disamakan dengan atribut model nantinya.
 */
class HomepageService
{
    /**
     * @return list<array{name: string, specialty: string, clinic: string, days: list<string>, time: string, is_demo: bool}>
     */
    public function featuredDoctors(): array
    {
        // Spesialisasi diambil dari daftar klinik resmi; nama & jadwal adalah DEMO.
        return [
            ['name' => 'dr. Nama Dokter, Sp.A', 'specialty' => 'Spesialis Anak', 'clinic' => 'Klinik Anak', 'days' => ['Sen', 'Rab', 'Jum'], 'time' => '08.00 – 12.00', 'is_demo' => true],
            ['name' => 'dr. Nama Dokter, Sp.OG', 'specialty' => 'Spesialis Obstetri & Ginekologi', 'clinic' => 'Klinik Obgyn', 'days' => ['Sel', 'Kam'], 'time' => '08.00 – 12.00', 'is_demo' => true],
            ['name' => 'dr. Nama Dokter, Sp.PD', 'specialty' => 'Spesialis Penyakit Dalam', 'clinic' => 'Klinik Penyakit Dalam', 'days' => ['Sen', 'Sel', 'Kam'], 'time' => '07.30 – 12.00', 'is_demo' => true],
            ['name' => 'drg. Nama Dokter, Sp.KGA', 'specialty' => 'Spesialis Kedokteran Gigi Anak', 'clinic' => 'Klinik Gigi Anak', 'days' => ['Rab', 'Jum'], 'time' => '08.00 – 11.00', 'is_demo' => true],
        ];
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
