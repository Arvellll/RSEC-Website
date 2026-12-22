<?php

/*
|--------------------------------------------------------------------------
| Halaman Tanya Jawab (FAQ)
|--------------------------------------------------------------------------
|
| Halaman ini MENGHIMPUN tanya jawab yang sudah ada, bukan menyalinnya:
|   - 'from' => 'alur_pendaftaran'      → config/alur_pendaftaran.php ['faqs']
|   - 'from' => 'pelayanan:<slug>'      → config/pelayanan.php [<slug>]['faqs']
| Jadi cukup ubah jawaban di sumbernya, halaman FAQ ikut berubah.
|
| Hanya grup 'umum' yang ditulis di sini. Token :jam_rawat_jalan, :telepon,
| :whatsapp, :email diisi dari config/hospital.php oleh FaqController agar
| tidak ada nomor/jam yang berbeda antarhalaman.
|
*/

return [

    'groups' => [

        'umum' => [
            'label' => 'Umum',
            'icon' => 'info-circle',
            'items' => [
                ['q' => 'Kapan jam buka layanan rawat jalan?', 'a' => 'Poli rawat jalan buka :jam_rawat_jalan. Beberapa klinik membuka sesi sore; lihat halaman Jadwal Dokter untuk detailnya.', 'link' => ['label' => 'Jadwal Dokter', 'route' => 'informasi.jadwal-dokter']],
                ['q' => 'Apakah IGD buka setiap hari?', 'a' => 'Ya. IGD dan layanan ambulans buka 24 jam setiap hari, termasuk akhir pekan dan hari libur nasional.', 'link' => ['label' => 'IGD 24 Jam', 'route' => 'pelayanan.show', 'params' => ['igd']]],
                ['q' => 'Bagaimana cara menghubungi rumah sakit?', 'a' => 'Hubungi telepon :telepon, WhatsApp info layanan :whatsapp, atau email :email.'],
                ['q' => 'Ke mana saya menyampaikan keluhan atau saran?', 'a' => 'Sampaikan melalui halaman Pengaduan. Setiap pengaduan dicatat dan ditindaklanjuti oleh rumah sakit.', 'link' => ['label' => 'Pengaduan', 'route' => 'informasi.pengaduan']],
                ['q' => 'Di mana saya bisa membaca dokumen resmi rumah sakit?', 'a' => 'Program, surat keputusan, panduan, dan standar pelayanan publik dapat dibaca atau diunduh di halaman E-Book & Dokumen.', 'link' => ['label' => 'E-Book & Dokumen', 'route' => 'informasi.ebook']],
            ],
        ],

        'pendaftaran' => [
            'label' => 'Pendaftaran',
            'icon' => 'clipboard-check',
            'from' => ['alur_pendaftaran'],
            'link' => ['label' => 'Alur Pendaftaran', 'route' => 'pendaftaran.alur'],
        ],

        'rawat-jalan' => [
            'label' => 'Rawat Jalan & Spesialis',
            'icon' => 'clipboard2-pulse',
            'from' => ['pelayanan:rawat-jalan', 'pelayanan:spesialis'],
        ],

        'rawat-inap' => [
            'label' => 'Rawat Inap',
            'icon' => 'hospital',
            'from' => ['pelayanan:rawat-inap'],
        ],

        'igd' => [
            'label' => 'IGD & Ambulans',
            'icon' => 'truck-front',
            'from' => ['pelayanan:igd'],
        ],

        'penunjang' => [
            'label' => 'Penunjang & Farmasi',
            'icon' => 'droplet-half',
            'from' => ['pelayanan:penunjang-medik', 'pelayanan:laboratorium', 'pelayanan:radiologi', 'pelayanan:farmasi'],
        ],

    ],

];
