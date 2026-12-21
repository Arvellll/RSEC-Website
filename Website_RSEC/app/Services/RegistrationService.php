<?php

namespace App\Services;

use App\Contracts\Simrs\RegistrationGateway;
use App\Models\OnlineRegistration;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Menyimpan pendaftaran dari website lalu meneruskannya ke SIMRS.
 * Bila penerusan gagal, pendaftaran tetap tersimpan (status "gagal")
 * agar petugas bisa memprosesnya manual.
 */
class RegistrationService
{
    public function __construct(private RegistrationGateway $gateway) {}

    public function submit(string $type, array $data): OnlineRegistration
    {
        $registration = OnlineRegistration::create([
            ...$data,
            'type' => $type,
            'code' => OnlineRegistration::newCode($type),
            'status' => 'baru',
            'consented_at' => now(),
        ]);

        try {
            $ref = $this->gateway->submit($registration);
            $registration->update(['status' => $ref ? 'diteruskan' : 'baru', 'external_ref' => $ref]);
        } catch (Throwable $e) {
            report($e);
            Log::warning('Pendaftaran online gagal diteruskan ke SIMRS.', ['code' => $registration->code]);
            $registration->update(['status' => 'gagal', 'last_error' => $e->getMessage()]);
        }

        return $registration;
    }
}
