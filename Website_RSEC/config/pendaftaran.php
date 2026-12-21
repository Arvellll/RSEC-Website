<?php

/*
|--------------------------------------------------------------------------
| Isian formulir pendaftaran online (janji temu, MCU, hemodialisa)
|--------------------------------------------------------------------------
|
| VERIFY: paket MCU, harga, dan jadwal unit hemodialisa di bawah adalah
| contoh (DEMO). Ganti dengan data resmi dari Instalasi Rawat Jalan dan
| Unit Hemodialisa sebelum situs dipublikasikan.
|
*/

return [

    'guarantors' => [
        'umum' => 'Umum / biaya sendiri',
        'bpjs' => 'BPJS Kesehatan',
        'asuransi' => 'Asuransi lain',
        'instansi' => 'Instansi / perusahaan',
    ],

    'mcu' => [
        'demo' => true,
        'packages' => [
            'dasar' => [
                'name' => 'MCU Dasar',
                'price' => 250000,
                'for' => 'Pemeriksaan rutin tahunan',
                'items' => ['Pemeriksaan fisik dokter', 'Tekanan darah, BB, TB', 'Darah lengkap', 'Urine lengkap', 'Gula darah puasa'],
            ],
            'kerja' => [
                'name' => 'MCU Pra-kerja',
                'price' => 450000,
                'for' => 'Syarat melamar kerja',
                'items' => ['Semua isi MCU Dasar', 'Rontgen dada (thorax)', 'Tes buta warna', 'Pemeriksaan mata', 'Surat keterangan sehat'],
            ],
            'sekolah' => [
                'name' => 'MCU Sekolah / CPNS',
                'price' => 350000,
                'for' => 'Syarat pendaftaran sekolah atau CPNS',
                'items' => ['Pemeriksaan fisik dokter', 'Darah lengkap', 'Tes buta warna', 'Surat keterangan sehat'],
            ],
            'lengkap' => [
                'name' => 'MCU Lengkap',
                'price' => 1250000,
                'for' => 'Skrining menyeluruh usia 40 tahun ke atas',
                'items' => ['Semua isi MCU Pra-kerja', 'Profil lemak & fungsi hati', 'Fungsi ginjal & asam urat', 'EKG jantung', 'USG abdomen', 'Konsultasi hasil dengan dokter'],
            ],
        ],
        'preparation' => [
            'Puasa 10–12 jam sebelum pemeriksaan (boleh minum air putih).',
            'Datang pukul 07.00–09.00 WIB pada tanggal yang dipilih.',
            'Bawa KTP dan surat pengantar instansi bila ada.',
            'Hindari olahraga berat dan alkohol 24 jam sebelumnya.',
        ],
    ],

    'hemodialisa' => [
        'demo' => true,
        'patient_types' => [
            'baru' => 'Pasien baru (pertama kali cuci darah di sini)',
            'rutin' => 'Pasien rutin (pindah jadwal / lanjutan)',
            'traveling' => 'Pasien traveling (sementara di Surabaya)',
        ],
        'schedules' => [
            'senin-kamis' => 'Senin & Kamis',
            'selasa-jumat' => 'Selasa & Jumat',
            'rabu-sabtu' => 'Rabu & Sabtu',
        ],
        'shifts' => [
            'pagi' => 'Pagi (06.00 – 11.00)',
            'siang' => 'Siang (11.00 – 16.00)',
        ],
        'requirements' => [
            'Surat rujukan dari dokter spesialis penyakit dalam / ginjal-hipertensi.',
            'Hasil laboratorium terbaru (ureum, kreatinin, HBsAg, anti-HCV, anti-HIV).',
            'Pasien traveling: surat keterangan dari unit hemodialisa asal (traveling dialysis).',
            'Kartu BPJS Kesehatan aktif untuk pasien BPJS.',
        ],
    ],

];
