<?php

namespace App\Services\Simrs\Demo;

use App\Contracts\Simrs\RegistrationGateway;
use App\Models\OnlineRegistration;
use Illuminate\Support\Facades\Log;

/**
 * DEMO: pendaftaran hanya disimpan di tabel website dan dicatat di log.
 * Petugas memprosesnya manual. Tidak ada data pribadi yang ditulis ke log.
 */
class LogRegistrationGateway implements RegistrationGateway
{
    public function submit(OnlineRegistration $registration): ?string
    {
        Log::info('Pendaftaran online baru (demo, belum diteruskan ke SIMRS).', [
            'code' => $registration->code,
            'type' => $registration->type,
            'visit_date' => $registration->visit_date?->toDateString(),
        ]);

        return null;
    }
}
