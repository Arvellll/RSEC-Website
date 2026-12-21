<?php

/*
|--------------------------------------------------------------------------
| Tarif pelayanan
|--------------------------------------------------------------------------
|
| DEMO / VERIFY: semua angka di bawah adalah CONTOH, bukan tarif resmi.
| Tarif RSUD milik Pemerintah Kota Surabaya ditetapkan lewat Peraturan
| Wali Kota; minta tabel resminya ke bagian keuangan sebelum dipublikasikan
| dan isi 'regulation' dengan nomor peraturannya.
|
| Tarif juga bisa diambil dari SIMRS nanti (tabel tarif tindakan); bentuk
| data di sini sengaja dibuat datar agar mudah diganti.
|
*/

return [

    'demo' => true,

    'regulation' => null, // VERIFY: mis. 'Peraturan Wali Kota Surabaya Nomor ... Tahun ...'

    'updated_at' => '2026-12-21',

    'notes' => [
        'Pasien BPJS Kesehatan dengan rujukan sesuai prosedur tidak dikenakan biaya untuk layanan yang dijamin JKN.',
        'Tarif dapat berbeda sesuai kondisi pasien, tindakan tambahan, obat, dan bahan habis pakai.',
        'Untuk perkiraan biaya yang lebih tepat, tanyakan ke petugas info layanan atau kasir.',
    ],

    'categories' => [
        'obgyn' => [
            'label' => 'Kebidanan & Kandungan (Obgyn)',
            'icon' => 'gender-female',
            'items' => [
                ['name' => 'Konsultasi dokter spesialis kandungan', 'unit' => 'per kunjungan', 'price' => 150000],
                ['name' => 'Pemeriksaan kehamilan (ANC) + USG 2D', 'unit' => 'per kunjungan', 'price' => 250000],
                ['name' => 'USG 4D', 'unit' => 'per pemeriksaan', 'price' => 450000],
                ['name' => 'Persalinan normal', 'unit' => 'paket, rawat inap kelas 3', 'price' => 3500000, 'max' => 5500000],
                ['name' => 'Persalinan sectio caesarea (SC)', 'unit' => 'paket, rawat inap kelas 3', 'price' => 9000000, 'max' => 14000000],
                ['name' => 'Kuretase', 'unit' => 'per tindakan', 'price' => 3000000],
                ['name' => 'Pemasangan IUD / KB spiral', 'unit' => 'per tindakan', 'price' => 400000],
                ['name' => 'Pap smear', 'unit' => 'per pemeriksaan', 'price' => 200000],
            ],
        ],
        'konsultasi' => [
            'label' => 'Konsultasi Rawat Jalan',
            'icon' => 'person-badge',
            'items' => [
                ['name' => 'Konsultasi dokter umum', 'unit' => 'per kunjungan', 'price' => 50000],
                ['name' => 'Konsultasi dokter spesialis', 'unit' => 'per kunjungan', 'price' => 150000],
                ['name' => 'Konsultasi dokter gigi', 'unit' => 'per kunjungan', 'price' => 75000],
                ['name' => 'Konsultasi psikolog', 'unit' => 'per sesi', 'price' => 150000],
            ],
        ],
        'rawat-inap' => [
            'label' => 'Rawat Inap (akomodasi per hari)',
            'icon' => 'hospital',
            'items' => [
                ['name' => 'Kelas 3', 'unit' => 'per hari', 'price' => 150000],
                ['name' => 'Kelas 2', 'unit' => 'per hari', 'price' => 250000],
                ['name' => 'Kelas 1', 'unit' => 'per hari', 'price' => 400000],
                ['name' => 'VIP', 'unit' => 'per hari', 'price' => 750000],
                ['name' => 'ICU / NICU / PICU', 'unit' => 'per hari', 'price' => 1000000],
            ],
        ],
        'penunjang' => [
            'label' => 'Penunjang Medik',
            'icon' => 'clipboard2-pulse',
            'items' => [
                ['name' => 'Darah lengkap', 'unit' => 'per pemeriksaan', 'price' => 85000],
                ['name' => 'Gula darah', 'unit' => 'per pemeriksaan', 'price' => 30000],
                ['name' => 'Rontgen dada (thorax)', 'unit' => 'per pemeriksaan', 'price' => 175000],
                ['name' => 'USG abdomen', 'unit' => 'per pemeriksaan', 'price' => 300000],
                ['name' => 'EKG', 'unit' => 'per pemeriksaan', 'price' => 100000],
                ['name' => 'Hemodialisa (cuci darah)', 'unit' => 'per tindakan', 'price' => 900000],
            ],
        ],
    ],

];
