<?php

/*
|--------------------------------------------------------------------------
| Jadwal praktik dokter rawat jalan
|--------------------------------------------------------------------------
|
| Sumber: https://rsudekacandrarini.surabaya.go.id/schedule
| (dibaca 16-12-2026, "Terakhir diperbarui: Rabu, 16-12-2026 08:30").
| Penulisan nama dirapikan (huruf kapital & tanda baca), gelar tidak diubah.
|
| Struktur sengaja dibuat mirip tabel database (clinics, doctors,
| clinic_sessions) agar mudah dipindah ke CMS pada Phase 5/6.
|
| Hari memakai ISO-8601: 1 = Senin ... 7 = Minggu.
| Setiap klinik otomatis memakai 'default_sessions' kecuali menulis
| 'sessions' sendiri; 'extra_sessions' ditambahkan di atasnya (mis. sore).
|
*/

return [

    'updated_at' => '2026-12-16 08:30',

    'source_url' => 'https://rsudekacandrarini.surabaya.go.id/schedule',

    'notes' => [
        'Klinik tutup pada hari Sabtu, Minggu, dan tanggal merah (libur nasional).',
        'Jadwal dapat berubah sewaktu-waktu. Hubungi info layanan sebelum berkunjung.',
        'Daftar lebih awal melalui eHealth Surabaya agar tidak menunggu lama di loket.',
    ],

    'floors' => [
        'lantai-1' => 'Lantai 1',
        'lantai-2' => 'Lantai 2',
        'lantai-4a' => 'Lantai 4A',
    ],

    'default_sessions' => [
        ['days' => [1, 2, 3, 4], 'start' => '07:00', 'end' => '13:00', 'type' => 'pagi'],
        ['days' => [5], 'start' => '07:00', 'end' => '11:00', 'type' => 'pagi'],
    ],

    'clinics' => [

        // ---------------------------------------------------------------- Lantai 1
        [
            'slug' => 'paru', 'name' => 'Klinik Paru', 'floor' => 'lantai-1',
            'specialty' => 'Pulmonologi & kesehatan pernapasan', 'icon' => 'lungs',
            'doctors' => [
                'dr. Risa Natalia Siburian, Sp.P',
                'dr. Caesar Rozaq Auditiawan, Sp.P',
            ],
        ],

        // ---------------------------------------------------------------- Lantai 2
        [
            'slug' => 'jantung', 'name' => 'Klinik Jantung', 'floor' => 'lantai-2',
            'specialty' => 'Jantung & pembuluh darah', 'icon' => 'heart-pulse',
            'doctors' => [
                'dr. Denisa Nugrahita Asmarani, Sp.JP',
                'dr. Arman Christiawan, Sp.JP',
            ],
        ],
        [
            'slug' => 'gigi-umum', 'name' => 'Klinik Gigi Umum', 'floor' => 'lantai-2',
            'specialty' => 'Perawatan gigi & mulut', 'icon' => 'emoji-smile',
            'doctors' => [
                'drg. Liliany Goenharto, Sp.KG',
                'drg. Shifa Nabila Putri',
                'drg. Raihan Liandro',
                'drg. Natasya Oktaviani Putri',
                'drg. Indi Mazaya',
            ],
            'extra_sessions' => [
                ['days' => [2, 4], 'start' => '13:00', 'end' => '17:00', 'type' => 'sore'],
            ],
        ],
        [
            'slug' => 'bedah-umum', 'name' => 'Klinik Bedah Umum', 'floor' => 'lantai-2',
            'specialty' => 'Konsultasi & tindakan bedah', 'icon' => 'bandaid',
            'doctors' => [
                'dr. Silvia, Sp.B, FINACS',
                'dr. Agung Permana, Sp.B',
                'dr. Danang Irsayanto, M.Ked., Sp.U',
                'dr. Reynard Budy Setiawan, Sp.B., M.Ked.Klin.',
                'dr. Inomy Claudia Katherine, Sp.B., M.Ked.Klin.',
            ],
        ],
        [
            'slug' => 'bedah-plastik', 'name' => 'Klinik Bedah Plastik', 'floor' => 'lantai-2',
            'specialty' => 'Bedah plastik rekonstruksi & estetik', 'icon' => 'stars',
            'doctors' => [
                'dr. Citra Ayu Hidayati, Sp.BP-RE., M.Ked.Klin',
            ],
        ],
        [
            'slug' => 'penyakit-dalam', 'name' => 'Klinik Penyakit Dalam', 'floor' => 'lantai-2',
            'specialty' => 'Penyakit dalam (internis)', 'icon' => 'clipboard2-pulse',
            'doctors' => [
                'dr. Edwin Nugroho Njoto, Sp.PD, MIPH, MHM',
                'dr. Rendy Revandana Bramantya, Sp.PD',
                'dr. Atina Irani Wiraputri, Sp.PD',
                'dr. Dio Brimantyo, Sp.PD',
                'dr. Rheza Rahmadika Putra, Sp.PD',
            ],
        ],
        [
            'slug' => 'orthopedi', 'name' => 'Klinik Orthopedi', 'floor' => 'lantai-2',
            'specialty' => 'Tulang, sendi & otot', 'icon' => 'person-walking',
            'doctors' => [
                'dr. Ilham Pratamanugroho, Sp.OT, M.Ked.Klin',
                'dr. Yuga Rahmadana, Sp.OT., M.Ked.Klin.',
            ],
        ],
        [
            'slug' => 'mcu', 'name' => 'Klinik MCU', 'floor' => 'lantai-2',
            'specialty' => 'Medical check-up', 'icon' => 'clipboard2-check',
            'doctors' => [
                'dr. Zenda Wedman Arkulentha',
                'dr. Nita Legiantini Purnamasari',
            ],
        ],
        [
            'slug' => 'mata', 'name' => 'Klinik Mata', 'floor' => 'lantai-2',
            'specialty' => 'Kesehatan mata', 'icon' => 'eye',
            'doctors' => [
                'dr. Paramitha Putri, Sp.M',
                'dr. Atina Yustisia Lestari, Sp.M',
            ],
        ],
        [
            'slug' => 'tht', 'name' => 'Klinik THT', 'floor' => 'lantai-2',
            'specialty' => 'Telinga, hidung, tenggorokan, bedah kepala & leher', 'icon' => 'ear',
            'doctors' => [
                'dr. Adriadi Yanuar Saifurizal, Sp.T.H.T.B.K.L',
                'dr. Aningdita Kesumo, Sp.THT.BKL',
            ],
        ],
        [
            'slug' => 'konservasi-gigi', 'name' => 'Klinik Konservasi Gigi', 'floor' => 'lantai-2',
            'specialty' => 'Perawatan saluran akar & tambal gigi', 'icon' => 'emoji-smile',
            'doctors' => [
                'drg. Liliany Goenharto, Sp.KG',
                'drg. Dania Vergeina Putri, Sp.KG',
            ],
        ],
        [
            'slug' => 'gigi-prosthodonti', 'name' => 'Klinik Gigi Prosthodonti', 'floor' => 'lantai-2',
            'specialty' => 'Gigi tiruan & rehabilitasi mulut', 'icon' => 'emoji-smile',
            'doctors' => [
                'drg. Junaidi, Sp.Pros',
            ],
        ],
        [
            'slug' => 'jiwa', 'name' => 'Klinik Jiwa', 'floor' => 'lantai-2',
            'specialty' => 'Kesehatan jiwa (psikiatri)', 'icon' => 'chat-heart',
            'doctors' => [
                'dr. Hesty Novitasari, Sp.KJ',
                'dr. Zain Budi Syulthoni, Sp.KJ',
            ],
        ],
        [
            'slug' => 'bedah-urologi', 'name' => 'Klinik Bedah Urologi', 'floor' => 'lantai-2',
            'specialty' => 'Saluran kemih & reproduksi pria', 'icon' => 'droplet',
            'doctors' => [
                'dr. Danang Irsayanto, M.Ked., Sp.U',
            ],
        ],
        [
            'slug' => 'kulit-kelamin', 'name' => 'Klinik Kulit & Kelamin', 'floor' => 'lantai-2',
            'specialty' => 'Dermatologi, venereologi & estetika', 'icon' => 'person-bounding-box',
            'doctors' => [
                'dr. Kartika Misalina, M.Ked.Klin., Sp.D.V.E.',
                'dr. Maria Ulfa Sheilaadji, M.Ked.Klin., Sp.DV',
            ],
        ],
        [
            'slug' => 'syaraf', 'name' => 'Klinik Syaraf', 'floor' => 'lantai-2',
            'specialty' => 'Neurologi', 'icon' => 'activity',
            'doctors' => [
                'dr. Ade Pambayu Suharto, Sp.N',
                'dr. Nur Akbaryan Anandito, Sp.N., S.Kom',
                'dr. Galuh Puspa Ayu Wigansari, Sp.N',
            ],
        ],

        // --------------------------------------------------------------- Lantai 4A
        [
            'slug' => 'laktasi', 'name' => 'Klinik Laktasi', 'floor' => 'lantai-4a',
            'specialty' => 'Konsultasi menyusui', 'icon' => 'heart',
            'doctors' => [
                'dr. Glabela Christiana Pandango, Sp.A., M.Ked.Klin.',
            ],
        ],
        [
            'slug' => 'obgyn', 'name' => 'Klinik Obgyn', 'floor' => 'lantai-4a',
            'specialty' => 'Kebidanan & kandungan', 'icon' => 'gender-female',
            'doctors' => [
                'dr. Fariska Zata Amani, Sp.OG., M.Ked.Klin',
                'dr. Florencia Desiree, Sp.OG',
                'dr. Dito Oktawaijaya Pratama, Sp.OG., M.Ked.Klin',
            ],
            'extra_sessions' => [
                ['days' => [2], 'start' => '15:00', 'end' => '17:00', 'type' => 'sore'],
                ['days' => [4], 'start' => '13:00', 'end' => '17:00', 'type' => 'sore'],
            ],
        ],
        [
            'slug' => 'anak', 'name' => 'Klinik Anak', 'floor' => 'lantai-4a',
            'specialty' => 'Kesehatan anak (pediatri)', 'icon' => 'balloon-heart',
            'doctors' => [
                'dr. Uuk Riuh Kusuma Wardana, Sp.A',
                'dr. Glabela Christiana Pandango, Sp.A., M.Ked.Klin.',
                'dr. Stephanie Kusbianto, Sp.A',
                'dr. Kadek Ayu Atrie Swarita, Sp.A., M.Ked.Klin.',
            ],
        ],
        [
            'slug' => 'bedah-anak', 'name' => 'Klinik Bedah Anak', 'floor' => 'lantai-4a',
            'specialty' => 'Tindakan bedah pada anak', 'icon' => 'bandaid',
            'doctors' => [
                'dr. Astri Taufi Ramadhani, Sp.BA, M.Ked.Klin',
            ],
        ],
        [
            'slug' => 'pijat-bayi', 'name' => 'Klinik Pijat Bayi', 'floor' => 'lantai-4a',
            'specialty' => 'Stimulasi & pijat bayi', 'icon' => 'hand-thumbs-up', 'doctors' => [],
        ],
        [
            'slug' => 'tumbuh-kembang', 'name' => 'Klinik Tumbuh Kembang', 'floor' => 'lantai-4a',
            'specialty' => 'Pemantauan tumbuh kembang anak', 'icon' => 'graph-up-arrow', 'doctors' => [],
        ],
        [
            'slug' => 'gizi', 'name' => 'Klinik Gizi', 'floor' => 'lantai-4a',
            'specialty' => 'Konsultasi gizi & diet', 'icon' => 'egg-fried', 'doctors' => [],
        ],
        [
            'slug' => 'psikolog', 'name' => 'Klinik Psikolog', 'floor' => 'lantai-4a',
            'specialty' => 'Konseling & asesmen psikologi', 'icon' => 'chat-dots', 'doctors' => [],
        ],
        [
            'slug' => 'rehab-medik-anak', 'name' => 'Klinik Rehabilitasi Medik Anak', 'floor' => 'lantai-4a',
            'specialty' => 'Terapi wicara, okupasi & fisioterapi anak', 'icon' => 'puzzle', 'doctors' => [],
        ],
        [
            'slug' => 'rehab-medik', 'name' => 'Klinik Rehabilitasi Medik', 'floor' => 'lantai-4a',
            'specialty' => 'Fisioterapi & rehabilitasi', 'icon' => 'universal-access', 'doctors' => [],
        ],
        [
            'slug' => 'gigi-anak', 'name' => 'Klinik Gigi Anak', 'floor' => 'lantai-4a',
            'specialty' => 'Perawatan gigi anak', 'icon' => 'emoji-smile', 'doctors' => [],
        ],
        [
            'slug' => 'gigi-orthodonti', 'name' => 'Klinik Gigi Orthodonti', 'floor' => 'lantai-4a',
            'specialty' => 'Perapian susunan gigi (behel)', 'icon' => 'emoji-smile', 'doctors' => [],
        ],
    ],

];
