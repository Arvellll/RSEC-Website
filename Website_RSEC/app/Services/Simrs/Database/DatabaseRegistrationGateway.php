<?php

namespace App\Services\Simrs\Database;

use App\Contracts\Simrs\RegistrationGateway;
use App\Models\OnlineRegistration;

/**
 * Meneruskan pendaftaran ke SIMRS (tabel booking atau API bridging).
 * Satu-satunya bagian website yang menulis ke sistem rumah sakit.
 */
class DatabaseRegistrationGateway extends SimrsRepository implements RegistrationGateway
{
    public function submit(OnlineRegistration $registration): ?string
    {
        // TODO(backend): pilih sesuai $registration->type:
        //   janji-temu  → booking registrasi poli (doctor_id, visit_date, visit_time)
        //   mcu         → booking paket MCU (details['package'])
        //   hemodialisa → antrean unit HD (details['schedule'], details['shift'])
        //
        // NIK tersimpan terenkripsi; $registration->nik sudah terdekripsi otomatis.
        // Kembalikan nomor booking SIMRS agar tampil ke pasien, atau null.
        // Bila ada API bridging (mis. Mobile JKN / eHealth), panggil di sini
        // lewat Http::... alih-alih menulis langsung ke tabel.

        $this->notImplemented(__FUNCTION__);
    }
}
