<?php

/*
|--------------------------------------------------------------------------
| Konten halaman Pelayanan
|--------------------------------------------------------------------------
|
| Susunan halaman mengikuti pola halaman layanan RSUD dr. Mohamad Soewandhie
| (https://rs-soewandhi.surabaya.go.id/services/rawat-jalan): deskripsi,
| keunggulan, alur pelayanan, fasilitas, dan ajakan bertindak. Isinya
| ditulis untuk RSEC berdasarkan config/hospital.php & doctor_schedule.php.
|
| VERIFY: teks yang tidak berasal dari website resmi RSEC (alur, fasilitas,
| persyaratan, FAQ) adalah draf umum layanan RSUD dan WAJIB dicek pihak
| rumah sakit sebelum rilis. Jangan menambahkan angka (jumlah bed, alat)
| yang belum dikonfirmasi.
|
| Kunci array = slug URL (lihat routes/web.php). Urutan = urutan tampil.
|
| Field:
|   title, icon (Bootstrap Icons), tone (rose|blue|yellow|danger)
|   summary      ringkasan satu kalimat untuk kartu
|   lead         paragraf pembuka di header
|   image        path di public/ (boleh null → placeholder jujur)
|   about        paragraf "Tentang layanan"
|   info         kotak info singkat [icon, label, value]
|   highlights   keunggulan [icon, title, text]
|   clinics      'all' | 'specialist' → daftar klinik dari jadwal dokter
|   units        sub-unit / jenis pemeriksaan [icon, name, text]
|   steps        alur pelayanan [title, text]
|   facilities   fasilitas (teks singkat)
|   bring        yang perlu disiapkan pasien
|   faqs         [q, a]
|   related      slug layanan terkait
|
*/

return [

    'spesialis' => [
        'title' => 'Pelayanan Spesialis',
        'icon' => 'person-badge',
        'tone' => 'rose',
        'summary' => 'Klinik spesialis dan subspesialis dengan layanan unggulan kesehatan ibu dan anak.',
        'lead' => 'Dokter spesialis kami melayani konsultasi, pemeriksaan, dan tindakan di satu gedung, dengan layanan unggulan kesehatan ibu dan anak.',
        'image' => null,
        'image_label' => 'Foto dokter spesialis sedang memeriksa pasien',
        'about' => [
            'Pelayanan spesialis RSUD Eka Candrarini mencakup bidang penyakit dalam, bedah, jantung, paru, saraf, mata, THT, kulit dan kelamin, jiwa, gigi, hingga rehabilitasi medik.',
            'Sebagai rumah sakit dengan layanan unggulan kesehatan ibu dan anak, kami memiliki klinik obgyn, laktasi, anak, bedah anak, tumbuh kembang, gizi, psikologi, dan rehabilitasi medik anak yang berada di satu lantai agar keluarga mudah berpindah antarklinik.',
        ],
        'info' => [
            ['icon' => 'clock', 'label' => 'Jam klinik', 'value' => 'Senin – Kamis 07.00 – 13.00, Jumat 07.00 – 11.00'],
            ['icon' => 'geo-alt', 'label' => 'Lokasi', 'value' => 'Lantai 1, 2, dan 4A gedung utama'],
            ['icon' => 'card-checklist', 'label' => 'Penjaminan', 'value' => 'BPJS Kesehatan (dengan rujukan) dan pasien umum'],
        ],
        'highlights' => [
            ['icon' => 'person-hearts', 'title' => 'Unggulan ibu & anak', 'text' => 'Pendampingan sejak persiapan kehamilan, persalinan, menyusui, hingga tumbuh kembang anak.'],
            ['icon' => 'diagram-3', 'title' => 'Lintas spesialis', 'text' => 'Dokter dari berbagai bidang bekerja sama untuk kasus yang membutuhkan lebih dari satu keahlian.'],
            ['icon' => 'clipboard2-pulse', 'title' => 'Penunjang di satu tempat', 'text' => 'Laboratorium, radiologi, dan farmasi berada di gedung yang sama sehingga pemeriksaan lebih cepat.'],
            ['icon' => 'calendar-week', 'title' => 'Jadwal terbuka', 'text' => 'Jadwal praktik setiap dokter dapat dilihat sebelum berangkat, termasuk sesi sore di beberapa klinik.'],
        ],
        'clinics' => 'specialist',
        'steps' => [
            ['title' => 'Daftar', 'text' => 'Daftar online melalui eHealth Surabaya atau di loket pendaftaran.'],
            ['title' => 'Verifikasi', 'text' => 'Petugas memeriksa identitas, kartu BPJS, dan surat rujukan.'],
            ['title' => 'Pemeriksaan awal', 'text' => 'Perawat mengukur tanda vital dan mencatat keluhan Anda.'],
            ['title' => 'Konsultasi spesialis', 'text' => 'Dokter memeriksa, menegakkan diagnosis, dan menjelaskan rencana terapi.'],
            ['title' => 'Tindak lanjut', 'text' => 'Pemeriksaan penunjang, tindakan, resep, atau jadwal kontrol berikutnya.'],
        ],
        'facilities' => [
            'Ruang periksa tiap klinik', 'Ruang tindakan minor', 'Ruang laktasi', 'Area bermain anak',
            'Ruang tunggu ber-AC', 'Akses lift & kursi roda',
        ],
        'bring' => [
            'KTP / Kartu Keluarga (untuk anak)', 'Kartu BPJS Kesehatan atau KIS',
            'Surat rujukan dari faskes tingkat pertama', 'Hasil pemeriksaan sebelumnya (bila ada)', 'Buku KIA untuk ibu hamil dan anak',
        ],
        'faqs' => [
            ['q' => 'Apakah pasien BPJS harus membawa rujukan?', 'a' => 'Ya. Pasien BPJS Kesehatan memerlukan surat rujukan dari Puskesmas atau faskes tingkat pertama, kecuali dalam keadaan gawat darurat.'],
            ['q' => 'Bagaimana mengetahui dokter yang praktik hari ini?', 'a' => 'Buka halaman Jadwal Dokter. Anda dapat memfilter berdasarkan klinik, hari, dan sesi praktik.'],
            ['q' => 'Bisakah saya memilih dokter tertentu?', 'a' => 'Bisa, sesuai jadwal praktik dokter tersebut dan ketersediaan kuota pada hari kunjungan.'],
        ],
        'related' => ['rawat-jalan', 'penunjang-medik', 'laboratorium'],
    ],

    'rawat-jalan' => [
        'title' => 'Rawat Jalan',
        'icon' => 'clipboard2-pulse',
        'tone' => 'blue',
        'summary' => 'Konsultasi dan pemeriksaan tanpa menginap di klinik umum maupun spesialis.',
        'lead' => 'Layanan konsultasi dan pemeriksaan kesehatan tanpa rawat inap. Daftar lebih awal secara online dan datang sesuai jadwal dokter pilihan Anda.',
        'image' => null,
        'image_label' => 'Foto ruang tunggu atau loket rawat jalan',
        'about' => [
            'Instalasi Rawat Jalan RSUD Eka Candrarini menyediakan konsultasi dengan dokter spesialis, pemeriksaan kesehatan, medical check-up, serta layanan rehabilitasi medik.',
            'Pendaftaran dapat dilakukan secara online melalui eHealth Surabaya sehingga Anda tidak perlu mengantre lama di loket. Hasil pemeriksaan penunjang dan resep obat diproses langsung di gedung yang sama.',
        ],
        'info' => [
            ['icon' => 'clock', 'label' => 'Senin – Kamis', 'value' => '07.00 – 13.00 WIB'],
            ['icon' => 'clock-history', 'label' => 'Jumat', 'value' => '07.00 – 11.00 WIB'],
            ['icon' => 'x-circle', 'label' => 'Sabtu, Minggu & libur nasional', 'value' => 'Tutup (gunakan IGD bila darurat)'],
        ],
        'highlights' => [
            ['icon' => 'pc-display', 'title' => 'Pendaftaran online', 'text' => 'Ambil nomor antrean dari rumah melalui eHealth Surabaya.'],
            ['icon' => 'hospital', 'title' => 'Banyak klinik', 'text' => 'Puluhan klinik spesialis dan layanan penunjang dalam satu gedung.'],
            ['icon' => 'capsule', 'title' => 'Farmasi terintegrasi', 'text' => 'Resep dokter langsung diteruskan ke farmasi rawat jalan.'],
            ['icon' => 'sun', 'title' => 'Sesi sore', 'text' => 'Beberapa klinik membuka sesi sore. Cek jadwal dokter untuk detailnya.'],
        ],
        'clinics' => 'all',
        'steps' => [
            ['title' => 'Pendaftaran', 'text' => 'Daftar online via eHealth atau datang ke loket pendaftaran rawat jalan.'],
            ['title' => 'Tanda vital', 'text' => 'Perawat klinik memeriksa tekanan darah, suhu, berat badan, dan keluhan awal.'],
            ['title' => 'Konsultasi dokter', 'text' => 'Dokter memeriksa dan menjelaskan diagnosis serta rencana pengobatan.'],
            ['title' => 'Pemeriksaan penunjang', 'text' => 'Bila diperlukan, Anda diarahkan ke laboratorium atau radiologi.'],
            ['title' => 'Farmasi & pulang', 'text' => 'Ambil obat di farmasi rawat jalan, lalu catat jadwal kontrol berikutnya.'],
        ],
        'facilities' => [
            'Ruang tunggu nyaman ber-AC', 'Loket pendaftaran & anjungan', 'Farmasi rawat jalan', 'Area parkir',
            'Musala', 'Toilet ramah disabilitas', 'Kursi roda',
        ],
        'bring' => [
            'KTP atau identitas lain', 'Kartu BPJS Kesehatan / KIS (pasien BPJS)',
            'Surat rujukan faskes tingkat pertama (pasien BPJS)', 'Kartu berobat (pasien lama)', 'Daftar obat yang sedang dikonsumsi',
        ],
        'faqs' => [
            ['q' => 'Jam berapa sebaiknya saya datang?', 'a' => 'Datanglah 30 menit sebelum jam praktik dokter, terutama jika belum mendaftar online, agar ada waktu untuk verifikasi berkas.'],
            ['q' => 'Apakah bisa berobat tanpa BPJS?', 'a' => 'Bisa. Pasien umum dapat mendaftar langsung tanpa surat rujukan dan membayar sesuai tarif yang berlaku.'],
            ['q' => 'Bagaimana jika klinik sudah tutup tetapi kondisi saya memburuk?', 'a' => 'Segera datang ke IGD yang buka 24 jam setiap hari, termasuk akhir pekan dan hari libur.'],
        ],
        'related' => ['spesialis', 'farmasi', 'laboratorium'],
    ],

    'rawat-inap' => [
        'title' => 'Rawat Inap',
        'icon' => 'hospital',
        'tone' => 'blue',
        'summary' => 'Perawatan menginap dengan pemantauan perawat dan visite dokter setiap hari.',
        'lead' => 'Perawatan menginap yang aman dan nyaman, dipantau perawat 24 jam dan dikunjungi dokter penanggung jawab setiap hari.',
        'image' => 'images/pelayanan-rsec2.jpeg',
        'image_label' => 'Foto ruang rawat inap',
        'image_alt' => 'Ruang perawatan RSUD Eka Candrarini dengan tempat tidur pasien dan monitor',
        'about' => [
            'Instalasi Rawat Inap menyediakan ruang perawatan untuk pasien dewasa, anak, ibu bersalin, dan bayi, serta ruang perawatan intensif bagi pasien yang membutuhkan pemantauan ketat.',
            'Setiap pasien didampingi tim yang terdiri atas dokter penanggung jawab pelayanan (DPJP), perawat, bidan, ahli gizi, dan apoteker. Keluarga mendapat penjelasan rencana perawatan dan edukasi sebelum pasien pulang.',
        ],
        'info' => [
            ['icon' => 'hospital', 'label' => 'Kapasitas', 'value' => '170 tempat tidur'],
            ['icon' => 'clock', 'label' => 'Layanan', 'value' => '24 jam, setiap hari'],
            ['icon' => 'door-open', 'label' => 'Ketersediaan kamar', 'value' => 'Cek kamar kosong secara daring'],
        ],
        'highlights' => [
            ['icon' => 'heart-pulse', 'title' => 'Perawatan 24 jam', 'text' => 'Perawat dan bidan berjaga di setiap ruangan sepanjang hari.'],
            ['icon' => 'person-check', 'title' => 'Visite dokter harian', 'text' => 'Dokter penanggung jawab memantau perkembangan pasien setiap hari.'],
            ['icon' => 'egg-fried', 'title' => 'Gizi terencana', 'text' => 'Menu disusun ahli gizi sesuai diet dan kondisi pasien.'],
            ['icon' => 'shield-check', 'title' => 'Keselamatan pasien', 'text' => 'Identifikasi pasien, pencegahan jatuh, dan pencegahan infeksi sesuai standar.'],
        ],
        'units' => [
            ['icon' => 'person', 'name' => 'Rawat inap dewasa', 'text' => 'Penyakit dalam, bedah, dan spesialis lain.'],
            ['icon' => 'balloon-heart', 'name' => 'Rawat inap anak', 'text' => 'Ruang perawatan yang ramah anak.'],
            ['icon' => 'person-hearts', 'name' => 'Ruang bersalin & nifas', 'text' => 'Persalinan normal, caesar, dan perawatan ibu.'],
            ['icon' => 'activity', 'name' => 'ICU / NICU / PICU', 'text' => 'Perawatan intensif dewasa, bayi baru lahir, dan anak.'],
        ],
        'steps' => [
            ['title' => 'Surat perintah rawat', 'text' => 'Diberikan dokter IGD atau dokter klinik rawat jalan.'],
            ['title' => 'Admisi', 'text' => 'Keluarga melengkapi administrasi dan memilih kamar sesuai hak/penjaminan.'],
            ['title' => 'Masuk ruangan', 'text' => 'Pasien diantar ke ruang rawat dan dijelaskan tata tertib ruangan.'],
            ['title' => 'Perawatan & visite', 'text' => 'Pemeriksaan berkala, terapi, dan visite dokter setiap hari.'],
            ['title' => 'Pulang', 'text' => 'Edukasi, resep pulang, surat kontrol, dan penyelesaian administrasi.'],
        ],
        'facilities' => [
            'Tempat tidur pasien elektrik', 'Bedside monitor', 'Nurse call', 'Kamar mandi dalam',
            'Pendingin ruangan', 'Kursi penunggu', 'Oksigen sentral',
        ],
        'bring' => [
            'KTP pasien & penanggung jawab', 'Kartu BPJS Kesehatan / KIS atau surat jaminan',
            'Surat perintah rawat inap', 'Perlengkapan pribadi secukupnya', 'Obat yang sedang dikonsumsi',
        ],
        'faqs' => [
            ['q' => 'Berapa orang yang boleh menunggu pasien?', 'a' => 'Untuk kenyamanan dan pencegahan infeksi, umumnya satu orang penunggu. Ketentuan detail mengikuti tata tertib tiap ruangan.'],
            ['q' => 'Bagaimana mengetahui kamar yang tersedia?', 'a' => 'Lihat halaman Ketersediaan Kamar atau hubungi info layanan melalui WhatsApp.'],
            ['q' => 'Kapan jam besuk?', 'a' => 'Jam besuk mengikuti ketentuan rumah sakit dan dapat berbeda di ruang intensif. Tanyakan kepada perawat ruangan.'],
        ],
        'related' => ['igd', 'penunjang-medik', 'farmasi'],
    ],

    'igd' => [
        'title' => 'IGD 24 Jam',
        'icon' => 'truck-front',
        'tone' => 'danger',
        'emergency' => true,
        'summary' => 'Penanganan kegawatdaruratan dan layanan ambulans setiap hari, 24 jam.',
        'lead' => 'Instalasi Gawat Darurat siaga setiap hari, 24 jam, termasuk akhir pekan dan hari libur. Pasien ditangani berdasarkan tingkat kegawatan, bukan urutan kedatangan.',
        'image' => 'images/pelayanan-rsec.jpeg',
        'image_label' => 'Foto ruang IGD',
        'image_alt' => 'Petugas menyiapkan ruang tindakan IGD RSUD Eka Candrarini',
        'about' => [
            'IGD RSUD Eka Candrarini dilayani dokter jaga dan perawat terlatih kegawatdaruratan, didukung laboratorium, radiologi, farmasi, kamar operasi, dan ruang perawatan intensif yang siaga 24 jam.',
            'Setiap pasien yang datang akan menjalani triase, yaitu pemilahan berdasarkan tingkat kegawatan, sehingga pasien dengan kondisi paling mengancam nyawa ditangani lebih dahulu. Dalam keadaan gawat darurat, pasien BPJS tidak memerlukan surat rujukan.',
        ],
        'info' => [
            ['icon' => 'clock', 'label' => 'Jam layanan', 'value' => 'Setiap hari, 24 jam'],
            ['icon' => 'truck-front', 'label' => 'Ambulans', 'value' => 'Siaga 24 jam'],
            ['icon' => 'card-checklist', 'label' => 'Rujukan', 'value' => 'Tidak perlu rujukan untuk kondisi gawat darurat'],
        ],
        'highlights' => [
            ['icon' => 'stopwatch', 'title' => 'Triase cepat', 'text' => 'Pasien dipilah berdasarkan tingkat kegawatan sejak tiba di pintu IGD.'],
            ['icon' => 'heart-pulse', 'title' => 'Resusitasi & stabilisasi', 'text' => 'Ruang dan peralatan resusitasi siap untuk kondisi yang mengancam nyawa.'],
            ['icon' => 'truck-front', 'title' => 'Ambulans siaga', 'text' => 'Layanan ambulans untuk penjemputan dan rujukan pasien.'],
            ['icon' => 'diagram-3', 'title' => 'Akses penunjang', 'text' => 'Terhubung langsung dengan laboratorium, radiologi, kamar operasi, dan ICU.'],
        ],
        'when' => [
            'Nyeri dada hebat atau sesak napas',
            'Penurunan kesadaran, kejang, atau lumpuh mendadak',
            'Perdarahan hebat atau luka akibat kecelakaan',
            'Demam tinggi pada bayi atau anak disertai lemas',
            'Ibu hamil dengan perdarahan, ketuban pecah, atau kontraksi hebat',
            'Keracunan atau reaksi alergi berat',
        ],
        'steps' => [
            ['title' => 'Tiba di IGD', 'text' => 'Pasien diterima petugas di pintu IGD, keluarga mendampingi.'],
            ['title' => 'Triase', 'text' => 'Penilaian tingkat kegawatan untuk menentukan prioritas penanganan.'],
            ['title' => 'Penanganan', 'text' => 'Stabilisasi, pemeriksaan dokter, dan tindakan kegawatdaruratan.'],
            ['title' => 'Pemeriksaan penunjang', 'text' => 'Laboratorium dan radiologi bila diperlukan.'],
            ['title' => 'Keputusan lanjutan', 'text' => 'Pulang, rawat inap, operasi, ICU, atau rujukan ke rumah sakit lain.'],
        ],
        'facilities' => [
            'Ruang triase', 'Ruang resusitasi', 'Ruang tindakan', 'Ruang observasi',
            'Ruang tindakan kebidanan', 'Ambulans', 'Oksigen sentral & monitor pasien',
        ],
        'bring' => [
            'Identitas pasien (dapat menyusul)', 'Kartu BPJS Kesehatan / KIS (dapat menyusul)',
            'Obat yang sedang dikonsumsi', 'Hasil pemeriksaan sebelumnya (bila ada)',
        ],
        'faqs' => [
            ['q' => 'Mengapa pasien lain ditangani lebih dulu padahal datang belakangan?', 'a' => 'IGD menangani pasien berdasarkan tingkat kegawatan (triase). Pasien dengan kondisi yang mengancam nyawa selalu didahulukan.'],
            ['q' => 'Apakah pasien BPJS di IGD perlu rujukan?', 'a' => 'Tidak, untuk kondisi yang memenuhi kriteria gawat darurat. Bila tidak termasuk gawat darurat, pasien akan diarahkan ke layanan yang sesuai.'],
            ['q' => 'Bagaimana memanggil ambulans?', 'a' => 'Hubungi nomor telepon rumah sakit. Sebutkan nama, alamat lengkap, dan kondisi pasien dengan jelas.'],
        ],
        'related' => ['rawat-inap', 'laboratorium', 'radiologi'],
    ],

    'penunjang-medik' => [
        'title' => 'Penunjang Medik',
        'icon' => 'activity',
        'tone' => 'yellow',
        'summary' => 'Laboratorium, radiologi, farmasi, kamar operasi, perawatan intensif, gizi, dan rehabilitasi medik.',
        'lead' => 'Layanan penunjang yang membantu dokter menegakkan diagnosis dan menjalankan terapi, tersedia dalam satu gedung untuk pasien rawat jalan, rawat inap, dan IGD.',
        'image' => null,
        'image_label' => 'Foto kamar operasi atau ruang ICU',
        'about' => [
            'Instalasi penunjang medik RSUD Eka Candrarini meliputi laboratorium klinik, radiologi, farmasi, kamar operasi, ruang perawatan intensif (ICU, NICU, PICU), gizi klinik, serta rehabilitasi medik.',
            'Seluruh unit saling terhubung sehingga hasil pemeriksaan dapat segera dibaca oleh dokter yang merawat, baik untuk pasien rawat jalan, rawat inap, maupun IGD.',
        ],
        'info' => [
            ['icon' => 'clock', 'label' => 'Unit 24 jam', 'value' => 'Laboratorium, radiologi, farmasi, kamar operasi, ICU'],
            ['icon' => 'clipboard2-pulse', 'label' => 'Pengantar', 'value' => 'Pemeriksaan dilakukan atas permintaan dokter'],
            ['icon' => 'geo-alt', 'label' => 'Lokasi', 'value' => 'Gedung utama RSUD Eka Candrarini'],
        ],
        'highlights' => [
            ['icon' => 'link-45deg', 'title' => 'Terintegrasi', 'text' => 'Hasil pemeriksaan langsung tersedia bagi dokter yang merawat.'],
            ['icon' => 'clock', 'title' => 'Siaga 24 jam', 'text' => 'Unit penunjang utama melayani kebutuhan IGD dan rawat inap sepanjang hari.'],
            ['icon' => 'shield-check', 'title' => 'Mutu terjaga', 'text' => 'Kalibrasi alat dan pemantapan mutu internal dilakukan berkala.'],
            ['icon' => 'people', 'title' => 'Tenaga profesional', 'text' => 'Dilayani dokter spesialis, analis, radiografer, apoteker, dan terapis.'],
        ],
        'units' => [
            ['icon' => 'droplet-half', 'name' => 'Laboratorium', 'text' => 'Hematologi, kimia klinik, urinalisis, dan imunologi.', 'slug' => 'laboratorium'],
            ['icon' => 'radioactive', 'name' => 'Radiologi', 'text' => 'X-Ray, USG, CBCT, dan Dental Panoramic.', 'slug' => 'radiologi'],
            ['icon' => 'capsule', 'name' => 'Farmasi', 'text' => 'Pelayanan obat rawat jalan, rawat inap, dan IGD.', 'slug' => 'farmasi'],
            ['icon' => 'heart-pulse', 'name' => 'Kamar Operasi', 'text' => 'Operasi terencana dan operasi darurat, termasuk sectio caesarea.'],
            ['icon' => 'activity', 'name' => 'ICU / NICU / PICU', 'text' => 'Perawatan intensif dewasa, bayi baru lahir, dan anak.'],
            ['icon' => 'person-walking', 'name' => 'Rehabilitasi Medik', 'text' => 'Fisioterapi, terapi wicara, dan terapi okupasi untuk dewasa dan anak.'],
            ['icon' => 'egg-fried', 'name' => 'Gizi Klinik', 'text' => 'Konsultasi gizi dan penyusunan diet pasien rawat inap.'],
        ],
        'steps' => [
            ['title' => 'Permintaan dokter', 'text' => 'Dokter menuliskan permintaan pemeriksaan atau tindakan.'],
            ['title' => 'Registrasi unit', 'text' => 'Serahkan formulir permintaan di loket unit penunjang.'],
            ['title' => 'Pemeriksaan', 'text' => 'Petugas melakukan pengambilan sampel, foto, atau tindakan.'],
            ['title' => 'Hasil', 'text' => 'Hasil divalidasi dan dikirim ke dokter yang meminta.'],
            ['title' => 'Konsultasi hasil', 'text' => 'Dokter menjelaskan hasil dan rencana terapi selanjutnya.'],
        ],
        'facilities' => [
            'Laboratorium klinik', 'Ruang radiologi', 'Kamar operasi', 'ICU, NICU & PICU',
            'Ruang fisioterapi', 'Ruang terapi anak', 'Instalasi gizi',
        ],
        'bring' => [
            'Formulir permintaan pemeriksaan dari dokter', 'Identitas / kartu berobat',
            'Kartu BPJS Kesehatan / KIS (pasien BPJS)', 'Hasil pemeriksaan sebelumnya untuk perbandingan',
        ],
        'faqs' => [
            ['q' => 'Apakah saya bisa periksa laboratorium tanpa surat dokter?', 'a' => 'Untuk pasien umum, beberapa pemeriksaan dapat dilakukan atas permintaan sendiri. Silakan tanyakan ke loket laboratorium.'],
            ['q' => 'Berapa lama hasil pemeriksaan keluar?', 'a' => 'Bergantung jenis pemeriksaan. Petugas akan menginformasikan perkiraan waktu saat Anda mendaftar.'],
        ],
        'related' => ['laboratorium', 'radiologi', 'farmasi'],
    ],

    'farmasi' => [
        'title' => 'Farmasi',
        'icon' => 'capsule',
        'tone' => 'rose',
        'summary' => 'Pelayanan resep, informasi obat, dan konseling oleh apoteker.',
        'lead' => 'Instalasi Farmasi menyiapkan obat sesuai resep dokter dan memastikan Anda memahami cara pakainya, dilayani langsung oleh apoteker.',
        'image' => null,
        'image_label' => 'Foto apotek / instalasi farmasi',
        'about' => [
            'Instalasi Farmasi RSUD Eka Candrarini melayani resep pasien rawat jalan, rawat inap, dan IGD. Setiap resep ditelaah apoteker untuk memastikan obat, dosis, dan interaksinya aman sebelum diserahkan.',
            'Pada saat penyerahan, petugas menjelaskan cara minum, waktu penggunaan, cara penyimpanan, dan efek samping yang perlu diwaspadai. Pasien dengan obat jangka panjang dapat berkonsultasi lebih lanjut dengan apoteker.',
        ],
        'info' => [
            ['icon' => 'clock', 'label' => 'Farmasi rawat jalan', 'value' => 'Mengikuti jam layanan klinik'],
            ['icon' => 'moon-stars', 'label' => 'Farmasi IGD & rawat inap', 'value' => '24 jam'],
            ['icon' => 'person-badge', 'label' => 'Tenaga', 'value' => '13 apoteker'],
        ],
        'highlights' => [
            ['icon' => 'search', 'title' => 'Telaah resep', 'text' => 'Setiap resep diperiksa apoteker sebelum obat disiapkan.'],
            ['icon' => 'chat-dots', 'title' => 'Konseling obat', 'text' => 'Penjelasan cara pakai dan efek samping saat obat diserahkan.'],
            ['icon' => 'qr-code', 'title' => 'Label jelas', 'text' => 'Etiket obat mencantumkan nama pasien, dosis, dan aturan pakai.'],
            ['icon' => 'thermometer-half', 'title' => 'Penyimpanan standar', 'text' => 'Obat disimpan sesuai suhu dan ketentuan untuk menjaga mutunya.'],
        ],
        'steps' => [
            ['title' => 'Resep elektronik', 'text' => 'Dokter mengirim resep ke farmasi setelah konsultasi.'],
            ['title' => 'Ambil nomor antrean', 'text' => 'Serahkan bukti pendaftaran/kartu berobat di loket farmasi.'],
            ['title' => 'Telaah & penyiapan', 'text' => 'Apoteker memeriksa resep, lalu obat disiapkan dan diberi etiket.'],
            ['title' => 'Penyerahan & edukasi', 'text' => 'Obat diserahkan disertai penjelasan cara pakai.'],
        ],
        'facilities' => [
            'Loket farmasi rawat jalan', 'Depo farmasi IGD', 'Depo farmasi rawat inap',
            'Ruang konseling obat', 'Gudang obat bersuhu terkontrol',
        ],
        'bring' => [
            'Bukti pendaftaran / kartu berobat', 'Kartu BPJS Kesehatan / KIS (pasien BPJS)',
            'Daftar obat lain yang sedang dikonsumsi', 'Catatan alergi obat (bila ada)',
        ],
        'faqs' => [
            ['q' => 'Bolehkah keluarga mengambilkan obat?', 'a' => 'Boleh, dengan membawa bukti pendaftaran pasien. Pastikan keluarga memahami penjelasan cara pakai dari petugas.'],
            ['q' => 'Bagaimana jika obat yang diresepkan sedang kosong?', 'a' => 'Apoteker akan berkoordinasi dengan dokter untuk penggantian obat yang setara, atau menginformasikan kapan obat tersedia.'],
        ],
        'related' => ['rawat-jalan', 'penunjang-medik', 'laboratorium'],
    ],

    'laboratorium' => [
        'title' => 'Laboratorium',
        'icon' => 'droplet-half',
        'tone' => 'rose',
        'summary' => 'Pemeriksaan darah, urine, dan cairan tubuh lain untuk membantu diagnosis.',
        'lead' => 'Laboratorium klinik melayani pemeriksaan untuk pasien rawat jalan, rawat inap, dan IGD dengan hasil yang divalidasi sebelum diserahkan.',
        'image' => null,
        'image_label' => 'Foto ruang laboratorium',
        'about' => [
            'Instalasi Laboratorium RSUD Eka Candrarini membantu dokter menegakkan diagnosis, memantau pengobatan, dan melakukan skrining kesehatan melalui pemeriksaan sampel darah, urine, feses, dan cairan tubuh lainnya.',
            'Laboratorium melayani 24 jam untuk kebutuhan IGD dan rawat inap. Hasil pemeriksaan diverifikasi petugas dan divalidasi sebelum dikirim ke dokter yang meminta.',
        ],
        'info' => [
            ['icon' => 'clock', 'label' => 'Jam layanan', 'value' => '24 jam untuk IGD & rawat inap'],
            ['icon' => 'cup-straw', 'label' => 'Puasa', 'value' => 'Ikuti instruksi dokter untuk pemeriksaan tertentu'],
            ['icon' => 'file-earmark-medical', 'label' => 'Hasil', 'value' => 'Dikirim ke dokter yang meminta'],
        ],
        'highlights' => [
            ['icon' => 'check2-circle', 'title' => 'Hasil tervalidasi', 'text' => 'Setiap hasil diverifikasi sebelum diserahkan.'],
            ['icon' => 'speedometer2', 'title' => 'Prioritas IGD', 'text' => 'Pemeriksaan cito untuk pasien gawat darurat diproses lebih dahulu.'],
            ['icon' => 'shield-check', 'title' => 'Pemantapan mutu', 'text' => 'Kontrol mutu alat dan reagen dilakukan berkala.'],
            ['icon' => 'person-hearts', 'title' => 'Ramah anak', 'text' => 'Pengambilan darah pada bayi dan anak dilakukan dengan teknik khusus.'],
        ],
        'units' => [
            ['icon' => 'droplet', 'name' => 'Hematologi', 'text' => 'Darah lengkap, golongan darah, faal pembekuan.'],
            ['icon' => 'eyedropper', 'name' => 'Kimia klinik', 'text' => 'Gula darah, kolesterol, fungsi hati dan ginjal.'],
            ['icon' => 'cup', 'name' => 'Urinalisis & feses', 'text' => 'Pemeriksaan urine dan feses rutin.'],
            ['icon' => 'virus', 'name' => 'Imunologi & serologi', 'text' => 'Pemeriksaan penanda infeksi dan skrining tertentu.'],
        ],
        'steps' => [
            ['title' => 'Bawa pengantar', 'text' => 'Serahkan formulir permintaan dari dokter di loket laboratorium.'],
            ['title' => 'Persiapan', 'text' => 'Pastikan sudah puasa bila diminta dokter untuk pemeriksaan tertentu.'],
            ['title' => 'Pengambilan sampel', 'text' => 'Petugas mengambil darah atau menerima sampel urine/feses.'],
            ['title' => 'Analisis & validasi', 'text' => 'Sampel dianalisis dan hasilnya divalidasi.'],
            ['title' => 'Hasil ke dokter', 'text' => 'Dokter membaca hasil dan menjelaskannya kepada Anda.'],
        ],
        'facilities' => [
            'Ruang pengambilan sampel', 'Ruang tunggu', 'Analyzer hematologi', 'Analyzer kimia klinik', 'Toilet pengambilan sampel urine',
        ],
        'bring' => [
            'Formulir permintaan pemeriksaan', 'Identitas / kartu berobat', 'Kartu BPJS Kesehatan / KIS (pasien BPJS)',
            'Informasi obat yang sedang dikonsumsi',
        ],
        'faqs' => [
            ['q' => 'Berapa lama saya harus puasa?', 'a' => 'Umumnya 8–12 jam untuk pemeriksaan gula darah puasa dan profil lemak. Minum air putih tetap diperbolehkan. Ikuti instruksi dokter Anda.'],
            ['q' => 'Bagaimana mengambil hasil laboratorium?', 'a' => 'Hasil dikirim ke dokter yang meminta. Untuk pasien umum atas permintaan sendiri, hasil diambil di loket laboratorium.'],
        ],
        'related' => ['radiologi', 'penunjang-medik', 'rawat-jalan'],
    ],

    'radiologi' => [
        'title' => 'Radiologi',
        'icon' => 'radioactive',
        'tone' => 'blue',
        'summary' => 'Pemeriksaan pencitraan: X-Ray, USG, CBCT, dan Dental Panoramic.',
        'lead' => 'Pemeriksaan pencitraan untuk membantu dokter melihat kondisi organ dan tulang, dilakukan oleh radiografer dan dibaca oleh dokter spesialis radiologi.',
        'image' => null,
        'image_label' => 'Foto ruang radiologi',
        'about' => [
            'Instalasi Radiologi RSUD Eka Candrarini menyediakan pemeriksaan X-Ray (rontgen), USG, CBCT, dan Dental Panoramic untuk pasien rawat jalan, rawat inap, dan IGD.',
            'Pemeriksaan dilakukan dengan prinsip proteksi radiasi: dosis serendah mungkin, ruangan berpelindung, dan perhatian khusus bagi ibu hamil serta anak-anak.',
        ],
        'info' => [
            ['icon' => 'clock', 'label' => 'Jam layanan', 'value' => '24 jam untuk IGD & rawat inap'],
            ['icon' => 'exclamation-triangle', 'label' => 'Ibu hamil', 'value' => 'Wajib memberi tahu petugas sebelum pemeriksaan'],
            ['icon' => 'file-earmark-image', 'label' => 'Hasil', 'value' => 'Dibaca dokter spesialis radiologi'],
        ],
        'highlights' => [
            ['icon' => 'shield-shaded', 'title' => 'Proteksi radiasi', 'text' => 'Ruangan berpelindung dan dosis radiasi seminimal mungkin.'],
            ['icon' => 'person-badge', 'title' => 'Dibaca spesialis', 'text' => 'Setiap hasil diinterpretasikan oleh dokter spesialis radiologi.'],
            ['icon' => 'tooth', 'title' => 'Pencitraan gigi', 'text' => 'CBCT dan Dental Panoramic mendukung klinik gigi dan bedah mulut.'],
            ['icon' => 'lightning-charge', 'title' => 'Siaga IGD', 'text' => 'Pemeriksaan cito untuk pasien gawat darurat.'],
        ],
        'units' => [
            ['icon' => 'person-bounding-box', 'name' => 'X-Ray / Rontgen', 'text' => 'Foto thorax, tulang, dan sendi.'],
            ['icon' => 'soundwave', 'name' => 'USG', 'text' => 'Ultrasonografi abdomen, kandungan, dan organ lain.'],
            ['icon' => 'box', 'name' => 'CBCT', 'text' => 'Pencitraan tiga dimensi gigi dan rahang.'],
            ['icon' => 'tooth', 'name' => 'Dental Panoramic', 'text' => 'Foto panoramik seluruh gigi dan rahang.'],
        ],
        'steps' => [
            ['title' => 'Bawa pengantar', 'text' => 'Serahkan formulir permintaan dari dokter di loket radiologi.'],
            ['title' => 'Persiapan', 'text' => 'Ikuti instruksi persiapan, misalnya puasa atau menahan kencing untuk USG tertentu.'],
            ['title' => 'Pemeriksaan', 'text' => 'Lepaskan perhiasan/logam, lalu radiografer melakukan pemeriksaan.'],
            ['title' => 'Ekspertise', 'text' => 'Dokter spesialis radiologi membaca dan menuliskan hasil.'],
            ['title' => 'Hasil ke dokter', 'text' => 'Hasil diserahkan ke dokter yang meminta untuk dijelaskan kepada Anda.'],
        ],
        'facilities' => [
            'Ruang X-Ray berpelindung', 'Ruang USG', 'Unit CBCT', 'Unit Dental Panoramic', 'Ruang ganti pasien', 'Apron pelindung radiasi',
        ],
        'bring' => [
            'Formulir permintaan pemeriksaan', 'Identitas / kartu berobat', 'Kartu BPJS Kesehatan / KIS (pasien BPJS)',
            'Hasil foto sebelumnya untuk perbandingan (bila ada)',
        ],
        'faqs' => [
            ['q' => 'Apakah rontgen aman untuk ibu hamil?', 'a' => 'Pemeriksaan sinar-X pada ibu hamil dihindari kecuali benar-benar diperlukan. Selalu beri tahu petugas jika Anda hamil atau mungkin hamil.'],
            ['q' => 'Apakah perlu puasa sebelum USG?', 'a' => 'Untuk USG perut bagian atas biasanya perlu puasa beberapa jam, sedangkan USG kandungan atau saluran kemih mungkin perlu kandung kemih penuh. Ikuti instruksi petugas.'],
        ],
        'related' => ['laboratorium', 'penunjang-medik', 'spesialis'],
    ],

];
