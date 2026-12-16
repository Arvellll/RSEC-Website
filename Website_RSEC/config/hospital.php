<?php

/*
|--------------------------------------------------------------------------
| Identitas & informasi resmi RSUD Eka Candrarini
|--------------------------------------------------------------------------
|
| Sumber: website resmi https://rsudekacandrarini.surabaya.go.id/
| (dibaca 14-12-2026). Nilai yang ditandai VERIFY tidak konsisten di
| website lama dan WAJIB dikonfirmasi pihak rumah sakit sebelum rilis.
|
| Pada Phase 5/6 data ini dipindahkan ke tabel `settings` agar dapat
| dikelola dari CMS. Hingga saat itu, file ini satu-satunya sumber data
| kontak supaya tidak ada nomor/alamat yang berbeda di tiap halaman.
|
*/

return [

    'name' => 'RSUD Eka Candrarini',
    'short_name' => 'RSEC',
    'legal_name' => 'Rumah Sakit Umum Daerah Eka Candrarini Kota Surabaya',
    'owner' => 'Pemerintah Kota Surabaya',
    'class' => 'C',
    'tagline' => 'Rumah Sakit Unggulan dalam Pelayanan Kesehatan yang Bermutu',

    'contact' => [
        'address' => 'Jl. Medokan Asri Tengah, Kali Rungkut, Kec. Rungkut',
        'city' => 'Surabaya',
        'province' => 'Jawa Timur',

        // VERIFY: website lama menampilkan "1500655" tetapi tautannya ke 0318439473.
        'phone' => '(031) 8439473',
        'phone_href' => 'tel:+62318439473',

        'whatsapp' => '0822-4581-1137',
        'whatsapp_href' => 'https://wa.me/6282245811137',
        'email' => 'rsud_eka_candrarini@surabaya.go.id',

        'maps_query' => 'RSUD Eka Candrarini Surabaya',
    ],

    'social' => [
        ['label' => 'Instagram', 'icon' => 'instagram', 'url' => 'https://www.instagram.com/rsudekacandrarini'],
    ],

    'external' => [
        'registration' => [
            'label' => 'Pendaftaran Online eHealth',
            'url' => 'https://ehealth.surabaya.go.id/pendaftaranv2/',
        ],
        'complaint' => [
            'label' => 'SP4N-LAPOR!',
            'url' => 'https://www.lapor.go.id/',
        ],
    ],

    'hours' => [
        'emergency' => 'IGD & Ambulans: setiap hari, 24 jam',
        'outpatient' => [
            ['days' => 'Senin – Kamis', 'time' => '07.00 – 13.00'],
            ['days' => 'Jumat', 'time' => '07.00 – 11.00'],
            ['days' => 'Sabtu, Minggu & libur nasional', 'time' => 'Tutup'],
        ],
        'outpatient_note' => 'Beberapa klinik membuka sesi sore. Lihat jadwal dokter untuk detail.',
    ],

    // VERIFY: 170 TT menurut beranda lama; tabel ketersediaan kamar lama berjumlah 141.
    'stats' => [
        ['value' => 170, 'label' => 'Tempat tidur', 'icon' => 'hospital'],
        ['value' => 31, 'label' => 'Klinik rawat jalan', 'icon' => 'clipboard2-pulse'],
        ['value' => 47, 'label' => 'Dokter spesialis', 'icon' => 'person-badge'],
        ['value' => 242, 'label' => 'Perawat', 'icon' => 'heart-pulse'],
    ],

    'stats_detail' => [
        ['value' => 21, 'label' => 'Dokter umum'],
        ['value' => 50, 'label' => 'Bidan'],
        ['value' => 13, 'label' => 'Apoteker'],
        ['value' => 11, 'label' => 'Dokter gigi & spesialis gigi'],
    ],

    /*
    | Profil resmi — sumber: https://rsudekacandrarini.surabaya.go.id/visi-misi
    | (dibaca 16-12-2026). Visi, misi & motto disalin apa adanya.
    | VERIFY: `description` nilai dasar dan `philosophy` diparafrasekan dari
    | halaman tersebut; samakan redaksinya dengan dokumen resmi rumah sakit.
    */
    'vision' => 'Menjadi rumah sakit unggulan dalam pelayanan kesehatan yang bermutu di Kota Surabaya',

    'missions' => [
        'Menyediakan pelayanan kesehatan paripurna, terjangkau, dan inovatif',
        'Meningkatkan kualitas SDM rumah sakit yang profesional, berintegritas, dan humanis melalui pendidikan dan pelatihan',
        'Membangun tata kelola organisasi yang terintegrasi, efektif, efisien, dan akuntabel',
        'Menyediakan sarana dan prasarana rumah sakit yang berkualitas sesuai dengan standar teknologi',
    ],

    'motto' => 'Keselamatan Pasien Prioritas Kami',

    // Nilai dasar resmi (akronim RSEC). `text` = versi singkat untuk beranda.
    'values' => [
        [
            'letter' => 'R', 'name' => 'Responsibility', 'icon' => 'shield-check',
            'text' => 'Bertanggung jawab atas setiap layanan.',
            'description' => 'Memberikan pelayanan kesehatan dengan penuh tanggung jawab, dedikasi, kepedulian yang tinggi, dan integritas.',
        ],
        [
            'letter' => 'S', 'name' => 'Synergy', 'icon' => 'people',
            'text' => 'Bekerja sama lintas profesi.',
            'description' => 'Bekerja sama dengan berbagai pihak untuk mencapai keseimbangan yang harmonis sehingga pelayanan kesehatan dapat diberikan secara optimal.',
        ],
        [
            'letter' => 'E', 'name' => 'Earnest', 'icon' => 'heart',
            'text' => 'Bersungguh-sungguh melayani.',
            'description' => 'Memberikan pelayanan dengan sepenuh hati, tanpa diskriminasi, tulus, dan berpusat pada pasien.',
        ],
        [
            'letter' => 'C', 'name' => 'Caring', 'icon' => 'hand-thumbs-up',
            'text' => 'Peduli pada pasien dan keluarga.',
            'description' => 'Melayani dengan sepenuh hati sehingga masyarakat merasa diperhatikan dan menaruh kepercayaan kepada rumah sakit.',
        ],
    ],

    'philosophy' => [
        [
            'term' => 'Eka',
            'meaning' => 'Yang pertama',
            'text' => 'Bermakna menjadi yang pertama dalam memberikan pelayanan prima kepada masyarakat.',
        ],
        [
            'term' => 'Candrarini',
            'meaning' => 'Dari Serat Candrarini',
            'text' => 'Diambil dari karya sastra Jawa Serat Candrarini yang memuat sembilan ajaran luhur bagi perempuan.',
        ],
    ],
    'philosophy_summary' => 'Dengan nama ini, rumah sakit bertekad menjadi yang terdepan dalam pelayanan prima sekaligus menjadi teladan yang baik bagi masyarakat.',

    // Layanan unggulan resmi.
    'featured_services' => [
        'ibu' => [
            'title' => 'Kesehatan Ibu',
            'lead' => 'Pendampingan sejak persiapan kehamilan hingga menyusui.',
            'items' => [
                'Persiapan & pemeriksaan kehamilan',
                'Konsultasi kesehatan reproduksi wanita',
                'Penanganan masalah reproduksi',
                'Persalinan normal & caesar',
                'Klinik laktasi',
            ],
        ],
        'anak' => [
            'title' => 'Kesehatan Anak',
            'lead' => 'Layanan menyeluruh untuk tumbuh kembang anak.',
            'items' => [
                'Tumbuh kembang & imunisasi anak',
                'Perawatan bayi baru lahir',
                'Bedah anak & gigi anak',
                'Rehabilitasi anak (terapi wicara, okupasi)',
                'Skrining mata & THT anak',
                'Gizi anak & pijat bayi',
            ],
        ],
    ],

    'support_services' => [
        ['name' => 'IGD & Ambulans 24 Jam', 'icon' => 'truck-front', 'slug' => 'igd'],
        ['name' => 'Laboratorium', 'icon' => 'droplet-half', 'slug' => 'laboratorium'],
        ['name' => 'Radiologi', 'icon' => 'radioactive', 'slug' => 'radiologi', 'note' => 'X-Ray, USG, CBCT, Dental Panoramic'],
        ['name' => 'Farmasi', 'icon' => 'capsule', 'slug' => 'farmasi'],
        ['name' => 'Kamar Operasi', 'icon' => 'heart-pulse', 'slug' => 'penunjang-medik'],
        ['name' => 'ICU / NICU / PICU', 'icon' => 'activity', 'slug' => 'penunjang-medik'],
    ],

];
