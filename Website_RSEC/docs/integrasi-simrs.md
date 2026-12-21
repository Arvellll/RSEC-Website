# Integrasi SIMRS — panduan backend

Frontend fitur layanan pasien sudah jadi dan berjalan dengan **data demo**.
Tugas backend: mengisi kelas di `app/Services/Simrs/Database/` agar data
diambil dari database rumah sakit, lalu mengganti driver di `.env`.

## Cara kerjanya

```
Controller → Service (olah, cache) → Interface (app/Contracts/Simrs)
                                         ├─ Demo\*      data contoh (sekarang)
                                         └─ Database\*  query SIMRS (TODO)
```

`app/Providers/SimrsServiceProvider.php` memilih implementasi sesuai
`config/simrs.php`. Halaman dan service **tidak perlu diubah**; cukup
kembalikan data dengan bentuk yang tertulis di docblock tiap interface.

| Interface | Dipakai di | Implementasi yang diisi |
|---|---|---|
| `DoctorScheduleRepository` | `/informasi/jadwal-dokter`, beranda, pencarian | `DatabaseDoctorScheduleRepository` |
| `SurgeryScheduleRepository` | `/informasi/jadwal-operasi` | `DatabaseSurgeryScheduleRepository` |
| `RoomAvailabilityRepository` | `/informasi/ketersediaan-kamar` (+ `.json`) | `DatabaseRoomAvailabilityRepository` |
| `AppointmentRepository` | `/pendaftaran/janji-temu` (dokter & slot) | `DatabaseAppointmentRepository` |
| `RegistrationGateway` | kirim janji temu, MCU, hemodialisa ke SIMRS | `DatabaseRegistrationGateway` |

Setiap method `Database*` sekarang melempar `LogicException` dan berisi
contoh query. Nama tabel di contoh hanya ilustrasi; sesuaikan dengan SIMRS.

## Langkah

1. Isi koneksi di `.env` (pakai akun **read-only**):
   ```
   SIMRS_DB_DRIVER=mysql
   SIMRS_DB_HOST=…
   SIMRS_DB_DATABASE=…
   SIMRS_DB_USERNAME=…
   SIMRS_DB_PASSWORD=…
   ```
2. Implementasikan satu repository, lalu aktifkan **hanya yang itu**:
   ```
   SIMRS_DRIVER=demo
   SIMRS_ROOMS_DRIVER=database
   ```
   Kunci per sumber: `SIMRS_DOCTOR_SCHEDULE_DRIVER`, `SIMRS_SURGERY_DRIVER`,
   `SIMRS_ROOMS_DRIVER`, `SIMRS_APPOINTMENTS_DRIVER`, `SIMRS_REGISTRATIONS_DRIVER`.
   Setelah semuanya selesai, cukup `SIMRS_DRIVER=database`.
3. Label "DEMO" di halaman hilang otomatis untuk sumber yang sudah `database`
   (`SimrsServiceProvider::isDemo()`).
4. Bersihkan cache setelah mengganti driver: `php artisan cache:clear`
   (store `SIMRS_CACHE_STORE`, default `file`).

## Pendaftaran online

Formulir janji temu, MCU, dan hemodialisa disimpan dulu di tabel website
`online_registrations` (migrasi `2026_12_21_000000_…`), lalu
`RegistrationService` memanggil `RegistrationGateway::submit()`.

- Kembalikan nomor booking SIMRS (tampil ke pasien) atau `null`.
- Bila gateway melempar exception, data **tetap tersimpan** dengan status
  `gagal` dan pesan di `last_error`, untuk dikirim ulang/diproses manual.
- Kolom `nik` terenkripsi (cast `encrypted`, kunci `APP_KEY`). Jangan
  mengganti `APP_KEY` di server produksi atau NIK lama tidak bisa dibaca.
- Isian khusus tiap jenis ada di kolom JSON `details`
  (lihat `registrationData()` di `app/Http/Requests/*`).
- Belum ada panel admin untuk melihat pendaftaran; itu pekerjaan berikutnya.

## Aturan yang wajib dijaga

- **Privasi jadwal operasi**: jangan kembalikan nama pasien, No. RM, NIK,
  atau diagnosis. Halamannya publik (UU 27/2022 tentang Pelindungan Data Pribadi).
- **Jangan menulis ke database SIMRS** selain lewat `RegistrationGateway`.
- Hari: ISO-8601 (`1` = Senin … `7` = Minggu). Jam: `"HH:MM"` 24 jam, WIB.
- Hari libur janji temu: `config/simrs.php` → `appointments.holidays`
  (perbarui tiap tahun), atau kembalikan slot kosong dari SIMRS.

## Tes

```
php artisan test
```

Tes memakai SQLite di memori. Bila muncul `could not find driver`, aktifkan
`extension=pdo_sqlite` di `php.ini`, atau jalankan
`php -d extension=pdo_sqlite vendor/bin/phpunit`.

Tes utama: `tests/Feature/OnlineRegistrationTest.php` dan
`tests/Feature/PatientToolsTest.php`. Saat menulis implementasi database,
tambahkan tes yang memakai koneksi uji, bukan database produksi.
