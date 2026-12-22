<?php

/*
|--------------------------------------------------------------------------
| Fasilitas rumah sakit
|--------------------------------------------------------------------------
|
| 'medical' — Sumber: https://rsudekacandrarini.surabaya.go.id/penunjang-medik
|   (dibaca 22-12-2026). Nama & deskripsi disalin dari website resmi;
|   hanya ejaan kecil dirapikan. `slug` = halaman pelayanan terkait (boleh null).
|
| 'amenities' — VERIFY: dihimpun dari daftar fasilitas di config/pelayanan.php
|   yang masih berstatus draf. Pastikan setiap butir memang tersedia sebelum
|   rilis; hapus yang tidak ada. Jangan menambahkan jumlah/angka alat.
|
| Angka (tempat tidur, klinik) diambil dari config/hospital.php.
|
*/

return [

    'medical' => [
        [
            'name' => 'Instalasi Gawat Darurat & Ambulans 24 Jam',
            'icon' => 'truck-front',
            'slug' => 'igd',
            'text' => 'Layanan Instalasi Gawat Darurat (IGD) bersiaga 24 jam penuh untuk memberikan penanganan medis yang cepat dan tepat bagi pasien dalam kondisi kritis atau situasi kedaruratan lainnya.',
        ],
        [
            'name' => 'Kamar Operasi',
            'icon' => 'heart-pulse',
            'slug' => 'penunjang-medik',
            'text' => 'Kamar operasi berstandar medis dan steril untuk menangani berbagai tindakan pembedahan, baik bedah terencana maupun darurat.',
        ],
        [
            'name' => 'Intensive Care Unit (ICU, NICU, PICU)',
            'icon' => 'activity',
            'slug' => 'penunjang-medik',
            'text' => 'Perawatan intensif dan pemantauan medis nonstop untuk pasien dewasa dalam kondisi kritis (ICU), bayi baru lahir serta bayi prematur (NICU), dan anak usia di atas 28 hari hingga remaja (PICU).',
        ],
        [
            'name' => 'Laboratorium',
            'icon' => 'droplet-half',
            'slug' => 'laboratorium',
            'text' => 'Layanan pemeriksaan dan analisis spesimen medis yang didukung oleh tenaga profesional untuk memastikan akurasi diagnosis penyakit.',
        ],
        [
            'name' => 'Radiologi',
            'icon' => 'radioactive',
            'slug' => 'radiologi',
            'text' => 'Layanan pemindaian diagnostik yang lengkap, meliputi pemeriksaan CBCT, USG, Dental Panoramic, dan X-Ray.',
        ],
        [
            'name' => 'Farmasi',
            'icon' => 'capsule',
            'slug' => 'farmasi',
            'text' => 'Pengendalian, penyimpanan, dan distribusi obat, bahan medis habis pakai (BMHP), serta alat kesehatan secara aman dan terintegrasi ke seluruh unit pelayanan.',
        ],
        [
            'name' => 'Bank Darah',
            'icon' => 'droplet',
            'slug' => null,
            'text' => 'Pengelolaan dan penyediaan stok kantong darah yang aman untuk mendukung kebutuhan transfusi pasien, khususnya pada penanganan darurat.',
        ],
        [
            'name' => 'Instalasi Gizi',
            'icon' => 'egg-fried',
            'slug' => null,
            'text' => 'Penyusunan dan penyediaan menu makanan higienis yang takaran nutrisinya disesuaikan secara khusus dengan kondisi medis masing-masing pasien.',
        ],
    ],

    'amenities' => [
        ['name' => 'Ruang tunggu ber-AC', 'icon' => 'snow'],
        ['name' => 'Loket pendaftaran & anjungan', 'icon' => 'pc-display'],
        ['name' => 'Akses lift & kursi roda', 'icon' => 'person-wheelchair'],
        ['name' => 'Toilet ramah disabilitas', 'icon' => 'universal-access'],
        ['name' => 'Ruang laktasi', 'icon' => 'person-hearts'],
        ['name' => 'Area bermain anak', 'icon' => 'balloon'],
        ['name' => 'Musala', 'icon' => 'moon-stars'],
        ['name' => 'Area parkir', 'icon' => 'p-square'],
    ],

];
