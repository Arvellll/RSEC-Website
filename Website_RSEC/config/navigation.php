<?php

/*
|--------------------------------------------------------------------------
| Navigasi utama website publik
|--------------------------------------------------------------------------
|
| Dipakai bersama oleh navbar desktop, menu mobile, dan footer agar
| struktur menu hanya didefinisikan di satu tempat. Setiap item merujuk
| ke nama route (lihat routes/web.php), bukan URL mentah.
|
*/

return [

    'main' => [
        ['label' => 'Beranda', 'route' => 'home'],
        [
            'label' => 'Profil',
            'active' => 'profil.*',
            'children' => [
                ['label' => 'Tentang Rumah Sakit', 'route' => 'profil.tentang'],
                ['label' => 'Visi, Misi & Nilai', 'route' => 'profil.tentang', 'fragment' => 'visi-misi'],
                ['label' => 'Maklumat Pelayanan', 'route' => 'profil.maklumat'],
            ],
        ],
        [
            'label' => 'Pelayanan',
            'active' => ['pelayanan.*', 'fasilitas.*'],
            'children' => [
                ['label' => 'Semua Pelayanan', 'route' => 'pelayanan.index'],
                ['label' => 'Pelayanan Spesialis', 'route' => 'pelayanan.show', 'params' => ['spesialis']],
                ['label' => 'Rawat Jalan', 'route' => 'pelayanan.show', 'params' => ['rawat-jalan']],
                ['label' => 'Rawat Inap', 'route' => 'pelayanan.show', 'params' => ['rawat-inap']],
                ['label' => 'IGD 24 Jam', 'route' => 'pelayanan.show', 'params' => ['igd']],
                ['label' => 'Penunjang Medik', 'route' => 'pelayanan.show', 'params' => ['penunjang-medik']],
                ['label' => 'Farmasi', 'route' => 'pelayanan.show', 'params' => ['farmasi']],
                ['label' => 'Laboratorium', 'route' => 'pelayanan.show', 'params' => ['laboratorium']],
                ['label' => 'Radiologi', 'route' => 'pelayanan.show', 'params' => ['radiologi']],
                ['label' => 'Fasilitas Rumah Sakit', 'route' => 'fasilitas.index'],
            ],
        ],
        [
            'label' => 'Pendaftaran',
            'active' => 'pendaftaran.*',
            'children' => [
                ['label' => 'Alur Pendaftaran', 'route' => 'pendaftaran.alur'],
                ['label' => 'Janji Temu Dokter', 'route' => 'pendaftaran.janji-temu'],
                ['label' => 'Medical Check Up (MCU)', 'route' => 'pendaftaran.mcu'],
                ['label' => 'Hemodialisa', 'route' => 'pendaftaran.hemodialisa'],
            ],
        ],
        [
            'label' => 'Informasi',
            'active' => ['informasi.*', 'dokter.*'],
            'children' => [
                ['label' => 'Dokter Kami', 'route' => 'dokter.index'],
                ['label' => 'Jadwal Dokter', 'route' => 'informasi.jadwal-dokter'],
                ['label' => 'Jadwal Operasi', 'route' => 'informasi.jadwal-operasi'],
                ['label' => 'Ketersediaan Kamar', 'route' => 'informasi.ketersediaan-kamar'],
                ['label' => 'Tarif Layanan', 'route' => 'informasi.tarif'],
                ['label' => 'Kalkulator Kesehatan', 'route' => 'informasi.kalkulator'],
                ['label' => 'Capaian Indikator Mutu', 'route' => 'informasi.indikator-mutu'],
                ['label' => 'E-Book & Dokumen', 'route' => 'informasi.ebook'],
                ['label' => 'Pengaduan', 'route' => 'informasi.pengaduan'],
                ['label' => 'Tanya Jawab (FAQ)', 'route' => 'informasi.faq'],
            ],
        ],
        ['label' => 'Berita', 'route' => 'berita.index', 'active' => 'berita.*'],
        ['label' => 'Kontak', 'route' => 'kontak'],
    ],

];
