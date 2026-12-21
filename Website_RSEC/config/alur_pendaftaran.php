<?php

/*
|--------------------------------------------------------------------------
| Alur pendaftaran pasien
|--------------------------------------------------------------------------
|
| VERIFY: alur di bawah disusun dari praktik umum RSUD dan halaman
| pelayanan (config/pelayanan.php), belum dari SOP resmi RSEC. Minta
| bagian rekam medis / pendaftaran memeriksa sebelum dipublikasikan.
|
| 'channels' = cara mendaftar; 'flows' = alur per jenis pasien.
| 'route' memakai nama route Laravel, 'url' untuk tautan luar.
|
*/

return [

    'channels' => [
        [
            'icon' => 'pc-display',
            'title' => 'eHealth Surabaya',
            'text' => 'Pendaftaran online resmi Pemerintah Kota Surabaya untuk pasien umum dan BPJS. Ambil nomor antrean dari rumah.',
            'url' => 'https://ehealth.surabaya.go.id/pendaftaranv2/',
            'external' => true,
        ],
        [
            'icon' => 'calendar2-check',
            'title' => 'Janji temu dokter',
            'text' => 'Pilih klinik, dokter, dan jam praktik langsung dari website ini.',
            'route' => 'pendaftaran.janji-temu',
        ],
        [
            'icon' => 'clipboard2-pulse',
            'title' => 'Medical check up & hemodialisa',
            'text' => 'Formulir khusus untuk pemeriksaan kesehatan dan cuci darah.',
            'route' => 'pendaftaran.mcu',
        ],
        [
            'icon' => 'person-vcard',
            'title' => 'Datang langsung ke loket',
            'text' => 'Loket pendaftaran rawat jalan buka pada jam pelayanan rawat jalan. Datang 30 menit lebih awal.',
            'route' => 'pelayanan.show',
            'params' => ['rawat-jalan'],
        ],
    ],

    'flows' => [
        'umum' => [
            'label' => 'Pasien Umum',
            'icon' => 'person',
            'lead' => 'Untuk pasien yang membayar sendiri atau memakai asuransi swasta. Tidak memerlukan surat rujukan.',
            'steps' => [
                ['title' => 'Daftar', 'text' => 'Daftar online lewat eHealth Surabaya atau janji temu di website, atau datang langsung ke loket pendaftaran.'],
                ['title' => 'Verifikasi di loket', 'text' => 'Datang 30 menit sebelum jam praktik. Tunjukkan KTP dan kode pendaftaran; pasien baru dibuatkan kartu berobat.'],
                ['title' => 'Menunggu di klinik', 'text' => 'Perawat memeriksa tanda vital dan keluhan awal sebelum Anda dipanggil dokter.'],
                ['title' => 'Konsultasi dokter', 'text' => 'Dokter memeriksa, menjelaskan diagnosis, dan memberi resep atau pemeriksaan penunjang bila perlu.'],
                ['title' => 'Pembayaran', 'text' => 'Bayar di kasir sesuai tindakan dan pemeriksaan yang dilakukan.'],
                ['title' => 'Ambil obat & pulang', 'text' => 'Ambil obat di farmasi rawat jalan dan catat jadwal kontrol berikutnya.'],
            ],
            'bring' => ['KTP atau kartu identitas', 'Kartu berobat (pasien lama)', 'Kode pendaftaran online (bila daftar online)', 'Kartu asuransi swasta (bila ada)'],
            'note' => null,
        ],
        'bpjs' => [
            'label' => 'Pasien BPJS',
            'icon' => 'shield-check',
            'lead' => 'Untuk peserta JKN-KIS. Pelayanan rawat jalan di rumah sakit memerlukan rujukan dari fasilitas kesehatan tingkat pertama.',
            'steps' => [
                ['title' => 'Minta rujukan di faskes tingkat pertama', 'text' => 'Berobat dulu ke puskesmas, klinik pratama, atau dokter keluarga yang tertera di kartu BPJS untuk mendapatkan surat rujukan.'],
                ['title' => 'Daftar', 'text' => 'Daftar online lewat eHealth Surabaya, atau datang ke loket pendaftaran BPJS dengan membawa rujukan.'],
                ['title' => 'Verifikasi & penerbitan SEP', 'text' => 'Petugas memeriksa kartu dan rujukan, lalu menerbitkan Surat Eligibilitas Peserta (SEP).'],
                ['title' => 'Pemeriksaan di klinik', 'text' => 'Tanda vital oleh perawat, lalu konsultasi dengan dokter spesialis sesuai rujukan.'],
                ['title' => 'Penunjang & obat', 'text' => 'Laboratorium, radiologi, dan obat yang dijamin JKN diberikan tanpa biaya tambahan.'],
                ['title' => 'Kontrol atau rujuk balik', 'text' => 'Bila perlu kontrol, minta surat kontrol sebelum pulang. Bila kondisi stabil, Anda dirujuk balik ke faskes pertama.'],
            ],
            'bring' => ['Kartu BPJS Kesehatan / KIS atau KTP (NIK aktif)', 'Surat rujukan faskes tingkat pertama yang masih berlaku', 'Surat kontrol (untuk kunjungan kontrol)', 'Kartu berobat (pasien lama)'],
            'note' => 'Rujukan faskes pertama berlaku 90 hari. Status kepesertaan BPJS harus aktif (iuran tidak menunggak).',
        ],
        'igd' => [
            'label' => 'Gawat Darurat',
            'icon' => 'heart-pulse',
            'lead' => 'IGD buka 24 jam setiap hari. Tidak perlu daftar online dan tidak perlu surat rujukan, termasuk untuk peserta BPJS dalam kondisi gawat darurat.',
            'steps' => [
                ['title' => 'Datang ke IGD', 'text' => 'Datang langsung atau dengan ambulans. Hubungi rumah sakit bila perlu penjemputan.'],
                ['title' => 'Triase', 'text' => 'Petugas menilai tingkat kegawatan; pasien paling kritis ditangani lebih dulu, bukan berdasarkan urutan datang.'],
                ['title' => 'Penanganan', 'text' => 'Dokter jaga melakukan stabilisasi, pemeriksaan, dan tindakan kegawatdaruratan.'],
                ['title' => 'Pendaftaran oleh keluarga', 'text' => 'Sambil pasien ditangani, keluarga mendaftar di admisi IGD dengan identitas dan kartu jaminan pasien.'],
                ['title' => 'Keputusan lanjutan', 'text' => 'Pasien pulang, dirawat inap, dioperasi, masuk ICU, atau dirujuk ke rumah sakit lain sesuai kondisi.'],
            ],
            'bring' => ['KTP pasien (bisa menyusul)', 'Kartu BPJS / asuransi (bisa menyusul)', 'Daftar obat yang sedang diminum', 'Hasil pemeriksaan sebelumnya bila ada'],
            'note' => 'Jangan menunda penanganan karena berkas belum lengkap. Dokumen bisa dilengkapi keluarga setelah pasien ditangani.',
        ],
        'rawat-inap' => [
            'label' => 'Rawat Inap',
            'icon' => 'hospital',
            'lead' => 'Penerimaan rawat inap melalui IGD atau klinik rawat jalan, berdasarkan surat perintah rawat inap dari dokter.',
            'steps' => [
                ['title' => 'Surat perintah rawat inap', 'text' => 'Dokter di klinik atau IGD memutuskan pasien perlu dirawat dan menerbitkan surat perintah rawat inap.'],
                ['title' => 'Admisi', 'text' => 'Keluarga ke bagian admisi untuk memilih kamar sesuai hak kelas BPJS atau pilihan pasien umum, menyesuaikan ketersediaan.'],
                ['title' => 'Persetujuan & berkas', 'text' => 'Menandatangani persetujuan umum (general consent) dan melengkapi berkas jaminan.'],
                ['title' => 'Perawatan', 'text' => 'Pasien diantar ke ruang rawat. Patuhi jam besuk dan aturan penunggu pasien.'],
                ['title' => 'Pulang', 'text' => 'Dokter menyatakan boleh pulang. Selesaikan administrasi, ambil obat pulang, resume medis, dan surat kontrol.'],
            ],
            'bring' => ['KTP pasien dan penanggung jawab', 'Kartu BPJS / asuransi', 'Surat perintah rawat inap', 'Perlengkapan pribadi secukupnya'],
            'note' => 'Naik kelas perawatan bagi peserta BPJS dikenakan selisih biaya sesuai ketentuan.',
            'link' => ['label' => 'Lihat ketersediaan kamar', 'route' => 'informasi.ketersediaan-kamar'],
        ],
    ],

    'faqs' => [
        ['q' => 'Apakah saya wajib daftar online?', 'a' => 'Tidak wajib, tetapi sangat disarankan agar mendapat nomor antrean lebih awal dan tidak menunggu lama di loket.'],
        ['q' => 'Saya pasien BPJS tanpa rujukan, bisa berobat?', 'a' => 'Untuk rawat jalan, rujukan dari faskes tingkat pertama diperlukan. Tanpa rujukan Anda dapat berobat sebagai pasien umum. Dalam kondisi gawat darurat, langsung ke IGD tanpa rujukan.'],
        ['q' => 'Bagaimana jika terlambat dari jam yang dipilih?', 'a' => 'Segera lapor ke loket. Anda tetap dilayani sesuai urutan dan ketersediaan kuota dokter pada hari itu.'],
        ['q' => 'Bisakah keluarga mendaftarkan pasien?', 'a' => 'Bisa. Siapkan identitas dan kartu jaminan pasien. Pasien tetap perlu hadir untuk diperiksa dokter.'],
    ],

];
