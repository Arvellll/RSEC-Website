<?php

/*
|--------------------------------------------------------------------------
| E-Book & dokumen publik rumah sakit
|--------------------------------------------------------------------------
|
| Sumber: https://rsudekacandrarini.surabaya.go.id/listebook (dibaca
| 22-12-2026, 11 dokumen). Berkas PDF masih disajikan oleh website lama;
| `id` adalah nomor dokumen di sana, dipakai untuk membentuk tautan
| lihat/unduh di bawah.
|
| VERIFY: judul dirapikan kapitalisasinya ("Standart Pelayanan Public"
| ditulis "Standar Pelayanan Publik") dan pengelompokan kategori dibuat
| untuk website baru. Pada Phase 5/6 data & berkas dipindah ke CMS dan
| disimpan di storage sendiri agar tidak bergantung pada website lama.
|
*/

return [

    'source' => [
        'view' => 'https://rsudekacandrarini.surabaya.go.id/listebook/{id}/view',
        'download' => 'https://rsudekacandrarini.surabaya.go.id/listebook/{id}/download',
    ],

    'categories' => [
        'keselamatan-pasien' => ['label' => 'Keselamatan Pasien', 'icon' => 'shield-check'],
        'mutu' => ['label' => 'Peningkatan Mutu (PMKP)', 'icon' => 'graph-up-arrow'],
        'manajemen-risiko' => ['label' => 'Manajemen Risiko', 'icon' => 'exclamation-triangle'],
        'pelayanan-publik' => ['label' => 'Etik & Pelayanan Publik', 'icon' => 'people'],
    ],

    'documents' => [
        ['id' => 2, 'category' => 'keselamatan-pasien', 'title' => 'Alur Pelaporan Insiden Keselamatan Pasien', 'date' => '2025-02-11'],
        ['id' => 3, 'category' => 'keselamatan-pasien', 'title' => 'SK Sistem Pelaporan', 'date' => '2025-02-11'],
        ['id' => 4, 'category' => 'keselamatan-pasien', 'title' => 'Program Budaya Keselamatan Pasien', 'date' => '2025-02-11'],
        ['id' => 5, 'category' => 'keselamatan-pasien', 'title' => 'SK Penetapan Program Budaya Keselamatan', 'date' => '2025-02-11'],
        ['id' => 6, 'category' => 'mutu', 'title' => 'Program PMKP', 'date' => '2025-02-11'],
        ['id' => 7, 'category' => 'mutu', 'title' => 'SK Program PMKP', 'date' => '2025-02-11'],
        ['id' => 14, 'category' => 'mutu', 'title' => 'SK Pembentukan Komite Mutu', 'date' => '2026-10-16'],
        ['id' => 8, 'category' => 'manajemen-risiko', 'title' => 'SK Program Manajemen Risiko', 'date' => '2025-02-11'],
        ['id' => 9, 'category' => 'manajemen-risiko', 'title' => 'Program Manajemen Risiko', 'date' => '2025-02-11'],
        ['id' => 10, 'category' => 'pelayanan-publik', 'title' => 'Panduan Etik dan Perilaku', 'date' => '2025-02-11'],
        ['id' => 15, 'category' => 'pelayanan-publik', 'title' => 'Standar Pelayanan Publik', 'date' => '2026-10-16'],
    ],

];
