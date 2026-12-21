<?php

/*
|--------------------------------------------------------------------------
| Berita & artikel — DATA CONTOH (DEMO)
|--------------------------------------------------------------------------
| Belum ada CMS. Semua entri di bawah ini adalah contoh tata letak, bukan
| informasi resmi rumah sakit, dan selalu tampil dengan label DEMO.
| Saat dashboard admin tersedia, ganti sumber data di App\Services\NewsService
| tanpa mengubah tampilan.
|
| Kunci array = slug URL (/berita/{slug}). Urutan bebas; diurutkan menurut
| tanggal terbaru oleh NewsService. image: path di public/ atau null.
*/

return [

    'categories' => [
        'kegiatan' => 'Kegiatan',
        'pengumuman' => 'Pengumuman',
        'artikel-kesehatan' => 'Artikel Kesehatan',
    ],

    'posts' => [

        'contoh-kegiatan-pelayanan-pasien' => [
            'title' => 'Contoh berita utama: kegiatan rumah sakit akan tampil di sini',
            'category' => 'kegiatan',
            'date' => '2026-12-10',
            'image' => 'images/hero/slide-pelayanan.jpg',
            'excerpt' => 'Ringkasan berita akan diambil dari CMS. Konten ini adalah contoh tata letak dan bukan informasi resmi rumah sakit.',
            'body' => [
                ['p', 'Paragraf pembuka berita akan menjelaskan inti kegiatan: apa yang terjadi, kapan, di mana, dan siapa yang terlibat. Teks ini hanya contoh untuk menunjukkan tata letak halaman berita.'],
                ['p', 'Paragraf berikutnya dapat berisi latar belakang kegiatan dan manfaatnya bagi pasien serta masyarakat. Isi resmi akan ditulis oleh tim humas rumah sakit melalui dashboard admin.'],
                ['h2', 'Contoh subjudul dalam berita'],
                ['p', 'Subjudul membantu pembaca memindai isi berita yang panjang. Gunakan kalimat singkat dan bahasa yang mudah dipahami.'],
                ['ul', ['Contoh poin pertama dalam daftar', 'Contoh poin kedua dalam daftar', 'Contoh poin ketiga dalam daftar']],
                ['quote', 'Contoh kutipan dari narasumber akan tampil dengan gaya seperti ini.'],
                ['p', 'Paragraf penutup dapat berisi informasi lanjutan, misalnya nomor yang dapat dihubungi atau tautan ke layanan terkait.'],
            ],
        ],

        'contoh-pengumuman-jadwal-layanan' => [
            'title' => 'Contoh pengumuman perubahan jadwal layanan',
            'category' => 'pengumuman',
            'date' => '2026-12-05',
            'image' => null,
            'excerpt' => 'Pengumuman resmi akan dikelola melalui dashboard admin.',
            'body' => [
                ['p', 'Ini adalah contoh pengumuman. Pengumuman resmi tentang perubahan jadwal layanan akan ditulis oleh admin rumah sakit dan tampil di halaman ini.'],
                ['p', 'Untuk jadwal dokter terbaru, pasien selalu dapat membuka halaman Jadwal Dokter.'],
            ],
        ],

        'contoh-artikel-kesehatan-ibu-anak' => [
            'title' => 'Contoh artikel kesehatan untuk ibu dan anak',
            'category' => 'artikel-kesehatan',
            'date' => '2026-11-28',
            'image' => null,
            'excerpt' => 'Artikel edukasi kesehatan dari tenaga medis akan tampil di bagian ini.',
            'body' => [
                ['p', 'Ini adalah contoh artikel edukasi kesehatan. Artikel resmi akan ditulis atau ditinjau oleh tenaga medis rumah sakit sebelum dipublikasikan.'],
                ['h2', 'Contoh subjudul artikel'],
                ['p', 'Artikel kesehatan sebaiknya menyertakan nama penulis atau peninjau medis dan tanggal pembaruan agar pembaca dapat menilai keandalannya.'],
            ],
        ],

        'contoh-kegiatan-ruang-perawatan' => [
            'title' => 'Contoh liputan kegiatan di ruang perawatan',
            'category' => 'kegiatan',
            'date' => '2026-11-20',
            'image' => 'images/pelayanan-rsec2.jpeg',
            'excerpt' => 'Contoh berita kegiatan dengan foto. Foto dan isi resmi akan diunggah melalui dashboard admin.',
            'body' => [
                ['p', 'Ini adalah contoh liputan kegiatan. Foto di halaman ini adalah foto rumah sakit yang dipakai sementara untuk menunjukkan tata letak.'],
                ['p', 'Isi berita resmi akan ditulis oleh tim humas rumah sakit.'],
            ],
        ],

        'contoh-pengumuman-layanan-libur' => [
            'title' => 'Contoh pengumuman layanan pada hari libur nasional',
            'category' => 'pengumuman',
            'date' => '2026-11-14',
            'image' => null,
            'excerpt' => 'Contoh pengumuman. IGD tetap melayani 24 jam setiap hari, termasuk hari libur.',
            'body' => [
                ['p', 'Ini adalah contoh pengumuman layanan pada hari libur. Pengumuman resmi akan tampil di sini.'],
                ['p', 'IGD dan ambulans tetap siaga setiap hari, 24 jam.'],
            ],
        ],

        'contoh-artikel-persiapan-tindakan' => [
            'title' => 'Contoh artikel: hal yang perlu disiapkan sebelum tindakan medis',
            'category' => 'artikel-kesehatan',
            'date' => '2026-11-06',
            'image' => 'images/hero/slide-tindakan.jpg',
            'excerpt' => 'Contoh artikel edukasi dengan foto. Isi resmi akan ditinjau oleh tenaga medis.',
            'body' => [
                ['p', 'Ini adalah contoh artikel edukasi. Isi resmi akan ditulis atau ditinjau oleh tenaga medis rumah sakit.'],
                ['ul', ['Contoh persiapan pertama', 'Contoh persiapan kedua', 'Contoh persiapan ketiga']],
            ],
        ],

        'contoh-kegiatan-penyuluhan' => [
            'title' => 'Contoh berita kegiatan penyuluhan kesehatan masyarakat',
            'category' => 'kegiatan',
            'date' => '2026-10-30',
            'image' => null,
            'excerpt' => 'Contoh berita kegiatan tanpa foto. Placeholder tampil sampai foto resmi diunggah.',
            'body' => [
                ['p', 'Ini adalah contoh berita kegiatan tanpa foto. Placeholder di atas akan diganti foto resmi saat diunggah.'],
            ],
        ],

    ],

];
