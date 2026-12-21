<?php

namespace App\Services\Simrs\Database;

use App\Contracts\Simrs\AppointmentRepository;
use Carbon\CarbonInterface;

class DatabaseAppointmentRepository extends SimrsRepository implements AppointmentRepository
{
    public function doctors(): array
    {
        // TODO(backend): dokter yang menerima janji temu online, dengan
        // id (kd_dokter), name, clinic_slug, clinic_name, days[].
        $this->notImplemented(__FUNCTION__);
    }

    public function slots(string $doctorId, CarbonInterface $date): array
    {
        // TODO(backend): slot jam praktik dokter pada $date dan sisa kuotanya.
        // remaining = kuota slot - jumlah booking aktif pada slot itu.
        // Kembalikan [] bila dokter tidak praktik / cuti pada tanggal itu.
        $this->notImplemented(__FUNCTION__);
    }
}
