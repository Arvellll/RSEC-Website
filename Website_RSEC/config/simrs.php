<?php

/*
|--------------------------------------------------------------------------
| Sumber data dari sistem informasi rumah sakit (SIMRS)
|--------------------------------------------------------------------------
|
| Halaman yang datanya berasal dari database rumah sakit tidak membaca
| tabel secara langsung. Mereka memakai interface di app/Contracts/Simrs,
| dan implementasinya dipilih di sini:
|
|   demo     → app/Services/Simrs/Demo/*      data contoh, tanpa database RS
|   database → app/Services/Simrs/Database/*  query ke koneksi `simrs`
|
| Implementasi `database` masih kerangka (lihat docs/integrasi-simrs.md).
| Ganti satu per satu: setiap sumber bisa memakai driver sendiri, mis.
| SIMRS_DRIVER=demo tetapi SIMRS_ROOMS_DRIVER=database.
|
*/

return [

    'driver' => env('SIMRS_DRIVER', 'demo'),

    'drivers' => [
        'doctor_schedule' => env('SIMRS_DOCTOR_SCHEDULE_DRIVER'),
        'surgery_schedule' => env('SIMRS_SURGERY_DRIVER'),
        'rooms' => env('SIMRS_ROOMS_DRIVER'),
        'appointments' => env('SIMRS_APPOINTMENTS_DRIVER'),
        'registrations' => env('SIMRS_REGISTRATIONS_DRIVER'),
    ],

    // Nama koneksi di config/database.php untuk database SIMRS (read-only).
    'connection' => env('SIMRS_DB_CONNECTION', 'simrs'),

    // Store cache khusus data SIMRS (lihat config/cache.php). Default `file`
    // agar tidak bergantung pada tabel cache di database website.
    'cache_store' => env('SIMRS_CACHE_STORE', 'file'),

    // Lama data disimpan di cache (detik) agar halaman publik tidak
    // membebani database rumah sakit. 0 = tanpa cache.
    'cache_ttl' => [
        'doctor_schedule' => (int) env('SIMRS_CACHE_SCHEDULE', 900),
        'surgery_schedule' => (int) env('SIMRS_CACHE_SURGERY', 300),
        'rooms' => (int) env('SIMRS_CACHE_ROOMS', 120),
        'slots' => (int) env('SIMRS_CACHE_SLOTS', 60),
    ],

    'appointments' => [
        // Janji temu bisa dibuat mulai H+1 hingga H+14.
        'min_days_ahead' => 1,
        'max_days_ahead' => 14,
        // Panjang satu slot (menit) untuk data demo.
        'slot_minutes' => 30,

        // Libur nasional & cuti bersama: klinik rawat jalan tutup.
        // VERIFY: perbarui tiap tahun sesuai SKB 3 Menteri. Implementasi
        // database sebaiknya juga mengembalikan [] untuk tanggal libur/cuti dokter.
        'holidays' => [
            '2026-12-24', // cuti bersama Natal
            '2026-12-25', // Natal
            '2027-01-01', // Tahun Baru
        ],
    ],

];
