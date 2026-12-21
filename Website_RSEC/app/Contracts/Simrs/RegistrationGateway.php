<?php

namespace App\Contracts\Simrs;

use App\Models\OnlineRegistration;

/**
 * Meneruskan pendaftaran dari website (janji temu, MCU, hemodialisa)
 * ke SIMRS setelah tersimpan di tabel online_registrations.
 *
 * Kembalikan nomor booking/antrean dari SIMRS bila ada, atau null bila
 * pendaftaran akan diproses manual oleh petugas. Lempar exception bila
 * gagal; data tetap aman di tabel website dan bisa dikirim ulang.
 */
interface RegistrationGateway
{
    public function submit(OnlineRegistration $registration): ?string;
}
