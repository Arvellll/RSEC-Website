<?php

/*
|--------------------------------------------------------------------------
| Capaian indikator mutu
|--------------------------------------------------------------------------
|
| Sumber: https://rsudekacandrarini.surabaya.go.id/capaian-mutu (dibaca
| 22-12-2026). Angka disalin otomatis dari tabel website lama; sel kosong
| = belum dilaporkan (null).
|
|   op      '>=' semakin tinggi semakin baik, '<=' semakin rendah semakin baik
|   target  standar dalam persen
|   values  capaian Januari–Desember (persen), null bila belum ada
|
| Status "memenuhi standar" dihitung otomatis oleh QualityIndicatorController.
| Perbarui `values` tiap bulan setelah rapat Komite Mutu, lalu ubah
| `updated_at`. Pada Phase 5/6 data ini pindah ke CMS.
|
| VERIFY: teks `description` tiap grup ditulis untuk website baru.
|
*/

return [

    'year' => 2026,

    'updated_at' => '2026-12-22',

    'groups' => [

        'pasien' => [
            'label' => 'Indikator Mutu Pasien',
            'description' => 'Indikator nasional mutu (INM) yang wajib dilaporkan setiap rumah sakit.',
            'icon' => 'person-check',
            'indicators' => [
                ['name' => 'Kepatuhan kebersihan tangan', 'op' => '>=', 'target' => 85, 'values' => [99.8, 99.6, 99.7, 99.9, 99.1, 99.2, 99.3, 100, 100, null, null, null]],
                ['name' => 'Kepatuhan penggunaan Alat Pelindung Diri (APD)', 'op' => '>=', 'target' => 100, 'values' => [95, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Kepatuhan Identifikasi Pasien', 'op' => '>=', 'target' => 80, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Waktu Tanggap Seksio Sesarea Emergensi', 'op' => '>=', 'target' => 80, 'values' => [null, null, null, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Waktu Tunggu Rawat Jalan', 'op' => '>=', 'target' => 80, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Penundaan Operasi Elektif', 'op' => '<=', 'target' => 5, 'values' => [1, 0, 0, 0, 0, 0, 0, 0, 3.6, null, null, null]],
                ['name' => 'Kepatuhan Waktu Visite Dokter Spesialis', 'op' => '>=', 'target' => 80, 'values' => [100, 96, 95, 100, 99.9, 100, 99.6, 100, 100, null, null, null]],
                ['name' => 'Pelaporan Hasil Kritis Laboratorium', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Kepatuhan Penggunaan Formularium Nasional', 'op' => '>=', 'target' => 80, 'values' => [100, 100, 100, 96.2, 97.2, 97, 95.5, 89.9, 93.2, null, null, null]],
                ['name' => 'Kepatuhan Terhadap Clinical Pathways', 'op' => '>=', 'target' => 80, 'values' => [0, 0, 0, 0, 0, 0, 100, 100, 100, null, null, null]],
                ['name' => 'Kepatuhan Upaya Pencegahan Resiko Jatuh', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Kecepatan Waktu Tanggap Komplain', 'op' => '>=', 'target' => 80, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Kepuasan Pasien dan Keluarga', 'op' => '>=', 'target' => 76.61, 'values' => [100, 99.2, 100, 100, 98.7, 98.1, 97.8, 94.9, 98.5, null, null, null]],
            ],
        ],

        'prioritas' => [
            'label' => 'Indikator Mutu Prioritas',
            'description' => 'Indikator yang dipilih rumah sakit sebagai prioritas perbaikan, banyak di antaranya pada layanan ibu dan anak.',
            'icon' => 'star',
            'indicators' => [
                ['name' => 'Angka Pemasangan Gelang Pada Bayi Baru Lahir', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Waktu Tunggu Pelaporan Hasil Kritis Laboratorium Pada Pasien Ibu & Anak', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Kepatuhan petugas melakukan double check obat High Alert di Farmasi', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Kepatuhan pengisian Surgical Safety Ceklist', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Kepatuhan cuci tangan petugas sebelum kontak dengan pasien bayi di ruang rawat inap', 'op' => '>=', 'target' => 85, 'values' => [100, 100, 100, 100, 99.8, 99.9, 100, 100, 100, null, null, null]],
                ['name' => 'Tidak adanya insiden pasien jatuh di ruang anak', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Waktu tanggap pelayanan dokter di PONEK', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Tidak adanya keterlambatan pengiriman klaim BPJS karena ketidaksesuaian persyaratan administrasi', 'op' => '>=', 'target' => 100, 'values' => [99.7, 99.7, 99.7, 100, 100, 100, 99.8, 99.8, 99.8, null, null, null]],
                ['name' => 'Kepuasan Ibu dan Keluarga Terhadap Pelayanan KIA', 'op' => '>=', 'target' => 80, 'values' => [95, 98, 97, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Tidak adanya petugas yang tertusuk jarum', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 99.9, 99.9, 99.9, 100, 100, 100, null, null, null]],
            ],
        ],

        'unit' => [
            'label' => 'Pencapaian Indikator Unit',
            'description' => 'Rekap capaian indikator mutu tiap instalasi pelayanan.',
            'icon' => 'building',
            'indicators' => [
                ['name' => 'Instalasi Gawat Darurat (IGD)', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Instalasi Rawat Inap', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
                ['name' => 'Instalasi Rawat Jalan', 'op' => '>=', 'target' => 100, 'values' => [100, 100, 100, 100, 100, 100, 100, 100, 100, null, null, null]],
            ],
        ],

    ],

];
