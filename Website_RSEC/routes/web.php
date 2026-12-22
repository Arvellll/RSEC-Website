<?php

use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\AppointmentController;
use App\Http\Controllers\Frontend\ComplaintController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\DoctorDirectoryController;
use App\Http\Controllers\Frontend\DoctorScheduleController;
use App\Http\Controllers\Frontend\FacilityController;
use App\Http\Controllers\Frontend\EbookController;
use App\Http\Controllers\Frontend\FaqController;
use App\Http\Controllers\Frontend\HealthCalculatorController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\QualityIndicatorController;
use App\Http\Controllers\Frontend\RegistrationController;
use App\Http\Controllers\Frontend\RegistrationFlowController;
use App\Http\Controllers\Frontend\RoomAvailabilityController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\ServicePledgeController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\SurgeryScheduleController;
use App\Http\Controllers\Frontend\TariffController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('cari/indeks.json', SearchController::class)->name('search.index');
Route::get('kontak', ContactController::class)->name('kontak');
Route::get('berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('berita/{slug}', [NewsController::class, 'show'])->name('berita.show')->where('slug', '[a-z0-9-]+');
Route::get('fasilitas', FacilityController::class)->name('fasilitas.index');
Route::get('dokter', DoctorDirectoryController::class)->name('dokter.index');
Route::get('pelayanan', [ServiceController::class, 'index'])->name('pelayanan.index');
Route::get('pelayanan/{slug}', [ServiceController::class, 'show'])->name('pelayanan.show')
    ->whereIn('slug', array_keys(config('pelayanan')));

/*
|--------------------------------------------------------------------------
| Informasi pasien (data dari SIMRS lewat app/Contracts/Simrs)
|--------------------------------------------------------------------------
*/
Route::prefix('informasi')->name('informasi.')->group(function () {
    Route::get('jadwal-dokter', DoctorScheduleController::class)->name('jadwal-dokter');
    Route::get('jadwal-operasi', SurgeryScheduleController::class)->name('jadwal-operasi');
    Route::get('ketersediaan-kamar', RoomAvailabilityController::class)->name('ketersediaan-kamar');
    Route::get('tarif', TariffController::class)->name('tarif');
    Route::get('kalkulator-kesehatan', HealthCalculatorController::class)->name('kalkulator');
    Route::get('pengaduan', ComplaintController::class)->name('pengaduan');
    Route::get('ebook', EbookController::class)->name('ebook');
    Route::get('faq', FaqController::class)->name('faq');
    Route::get('indikator-mutu', QualityIndicatorController::class)->name('indikator-mutu');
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
    Route::get('maklumat-pelayanan', ServicePledgeController::class)->name('maklumat');
});
