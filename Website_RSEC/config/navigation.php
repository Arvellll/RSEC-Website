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
                ['label' => 'Sejarah', 'route' => 'profil.sejarah'],
                ['label' => 'Visi, Misi & Nilai', 'route' => 'profil.visi-misi'],
                ['label' => 'Struktur Organisasi', 'route' => 'profil.struktur'],
                ['label' => 'Direktur', 'route' => 'profil.direktur'],
                ['label' => 'Maklumat Pelayanan', 'route' => 'profil.maklumat'],
                ['label' => 'Akreditasi & Mutu', 'route' => 'profil.akreditasi'],
            ],
        ],
        [
            'label' => 'Pelayanan',
            'active' => ['pelayanan.*', 'fasilitas.*'],
            'children' => [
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
            'label' => 'Informasi',
            'active' => 'informasi.*',
            'children' => [
                ['label' => 'Jadwal Dokter', 'route' => 'informasi.jadwal-dokter'],
                ['label' => 'Ketersediaan Kamar', 'route' => 'informasi.ketersediaan-kamar'],
                ['label' => 'Capaian Indikator Mutu', 'route' => 'informasi.indikator-mutu'],
                ['label' => 'Alur Pendaftaran', 'route' => 'informasi.alur-pendaftaran'],
                ['label' => 'Pengaduan', 'route' => 'informasi.pengaduan'],
                ['label' => 'Tanya Jawab (FAQ)', 'route' => 'informasi.faq'],
            ],
        ],
        ['label' => 'Berita', 'route' => 'berita.index', 'active' => 'berita.*'],
        ['label' => 'Kontak', 'route' => 'kontak'],
    ],

];
