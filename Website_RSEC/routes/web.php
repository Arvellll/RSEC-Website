<?php

use App\Http\Controllers\Frontend\ComingSoonController;
use App\Http\Controllers\Frontend\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

/*
|--------------------------------------------------------------------------
| Halaman yang belum dibangun (Phase 4b)
|--------------------------------------------------------------------------
|
| Route sudah didaftarkan dengan nama final agar navigasi berfungsi dan
| URL tidak berubah. Sementara itu semuanya menampilkan halaman
| "sedang disiapkan". Ganti controller per route saat halamannya dibuat.
|
*/

Route::controller(ComingSoonController::class)->group(function () {
    Route::prefix('profil')->name('profil.')->group(function () {
        Route::get('/', 'show')->name('tentang')->defaults('title', 'Tentang Rumah Sakit');
        Route::get('sejarah', 'show')->name('sejarah')->defaults('title', 'Sejarah');
        Route::get('visi-misi', 'show')->name('visi-misi')->defaults('title', 'Visi, Misi & Nilai');
        Route::get('struktur-organisasi', 'show')->name('struktur')->defaults('title', 'Struktur Organisasi');
        Route::get('direktur', 'show')->name('direktur')->defaults('title', 'Direktur');
        Route::get('maklumat-pelayanan', 'show')->name('maklumat')->defaults('title', 'Maklumat Pelayanan');
        Route::get('akreditasi-mutu', 'show')->name('akreditasi')->defaults('title', 'Akreditasi & Mutu');
    });

    Route::get('pelayanan', 'show')->name('pelayanan.index')->defaults('title', 'Pelayanan');
    Route::get('pelayanan/{slug}', 'show')->name('pelayanan.show')
        ->whereIn('slug', [
            'spesialis', 'rawat-jalan', 'rawat-inap', 'igd',
            'penunjang-medik', 'farmasi', 'laboratorium', 'radiologi',
        ])
        ->defaults('title', 'Pelayanan');

    Route::get('fasilitas', 'show')->name('fasilitas.index')->defaults('title', 'Fasilitas Rumah Sakit');
    Route::get('dokter', 'show')->name('dokter.index')->defaults('title', 'Dokter Kami');

    Route::prefix('informasi')->name('informasi.')->group(function () {
        Route::get('jadwal-dokter', 'show')->name('jadwal-dokter')->defaults('title', 'Jadwal Dokter');
        Route::get('ketersediaan-kamar', 'show')->name('ketersediaan-kamar')->defaults('title', 'Ketersediaan Kamar');
        Route::get('indikator-mutu', 'show')->name('indikator-mutu')->defaults('title', 'Capaian Indikator Mutu');
        Route::get('alur-pendaftaran', 'show')->name('alur-pendaftaran')->defaults('title', 'Alur Pendaftaran');
        Route::get('pengaduan', 'show')->name('pengaduan')->defaults('title', 'Pengaduan');
        Route::get('faq', 'show')->name('faq')->defaults('title', 'Tanya Jawab (FAQ)');
    });

    Route::get('berita', 'show')->name('berita.index')->defaults('title', 'Berita & Artikel');
    Route::get('kontak', 'show')->name('kontak')->defaults('title', 'Kontak');
});
