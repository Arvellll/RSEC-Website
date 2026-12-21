<?php

use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\AppointmentController;
use App\Http\Controllers\Frontend\ComingSoonController;
use App\Http\Controllers\Frontend\DoctorScheduleController;
use App\Http\Controllers\Frontend\HealthCalculatorController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\RegistrationController;
use App\Http\Controllers\Frontend\RegistrationFlowController;
use App\Http\Controllers\Frontend\RoomAvailabilityController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\SurgeryScheduleController;
use App\Http\Controllers\Frontend\TariffController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('cari/indeks.json', SearchController::class)->name('search.index');
Route::get('berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('berita/{slug}', [NewsController::class, 'show'])->name('berita.show')->where('slug', '[a-z0-9-]+');
Route::get('pelayanan', [ServiceController::class, 'index'])->name('pelayanan.index');
Route::get('pelayanan/{slug}', [ServiceController::class, 'show'])->name('pelayanan.show')
    ->whereIn('slug', array_keys(config('pelayanan')));

/*
|--------------------------------------------------------------------------
| Informasi pasien (data dari SIMRS lewat app/Contracts/Simrs)
|--------------------------------------------------------------------------
*/
Route::prefix('informasi')->name('informasi.')->group(function () {
    // URL lama; halaman pindah ke menu Pendaftaran.
    Route::redirect('alur-pendaftaran', '/pendaftaran/alur', 301)->name('alur-pendaftaran');
    Route::get('jadwal-dokter', DoctorScheduleController::class)->name('jadwal-dokter');
    Route::get('jadwal-operasi', SurgeryScheduleController::class)->name('jadwal-operasi');
    Route::get('ketersediaan-kamar', RoomAvailabilityController::class)->name('ketersediaan-kamar');
    Route::get('ketersediaan-kamar.json', [RoomAvailabilityController::class, 'json'])->name('ketersediaan-kamar.json');
    Route::get('tarif', TariffController::class)->name('tarif');
    Route::get('kalkulator-kesehatan', HealthCalculatorController::class)->name('kalkulator');
});

/*
|--------------------------------------------------------------------------
| Pendaftaran online (disimpan di tabel online_registrations)
|--------------------------------------------------------------------------
| POST dibatasi 5 kiriman per menit per IP agar tidak disalahgunakan.
*/
Route::prefix('pendaftaran')->name('pendaftaran.')->group(function () {
    Route::get('alur', RegistrationFlowController::class)->name('alur');
    Route::get('janji-temu', [AppointmentController::class, 'create'])->name('janji-temu');
    Route::get('janji-temu/slot', [AppointmentController::class, 'slots'])->name('janji-temu.slot')->middleware('throttle:60,1');
    Route::get('mcu', [RegistrationController::class, 'mcu'])->name('mcu');
    Route::get('hemodialisa', [RegistrationController::class, 'hemodialisa'])->name('hemodialisa');
    Route::get('terkirim', [RegistrationController::class, 'done'])->name('terkirim');

    Route::middleware('throttle:5,1')->group(function () {
        Route::post('janji-temu', [AppointmentController::class, 'store'])->name('janji-temu.store');
        Route::post('mcu', [RegistrationController::class, 'storeMcu'])->name('mcu.store');
        Route::post('hemodialisa', [RegistrationController::class, 'storeHemodialisa'])->name('hemodialisa.store');
    });
});

Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', AboutController::class)->name('tentang');
    // Visi, misi & nilai tampil di halaman Tentang; URL lama tetap berfungsi.
    Route::redirect('visi-misi', '/profil#visi-misi', 301)->name('visi-misi');
});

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
        Route::get('maklumat-pelayanan', 'show')->name('maklumat')->defaults('title', 'Maklumat Pelayanan');
        Route::get('akreditasi-mutu', 'show')->name('akreditasi')->defaults('title', 'Akreditasi & Mutu');
    });

    Route::get('fasilitas', 'show')->name('fasilitas.index')->defaults('title', 'Fasilitas Rumah Sakit');
    Route::get('dokter', 'show')->name('dokter.index')->defaults('title', 'Dokter Kami');

    Route::prefix('informasi')->name('informasi.')->group(function () {
        Route::get('indikator-mutu', 'show')->name('indikator-mutu')->defaults('title', 'Capaian Indikator Mutu');
        Route::get('pengaduan', 'show')->name('pengaduan')->defaults('title', 'Pengaduan');
        Route::get('faq', 'show')->name('faq')->defaults('title', 'Tanya Jawab (FAQ)');
    });

    Route::get('kontak', 'show')->name('kontak')->defaults('title', 'Kontak');
});
