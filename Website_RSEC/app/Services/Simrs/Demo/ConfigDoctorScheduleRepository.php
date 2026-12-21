<?php

namespace App\Services\Simrs\Demo;

use App\Contracts\Simrs\DoctorScheduleRepository;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Jadwal dokter dari config/doctor_schedule.php (disalin dari website lama).
 * Ini data asli yang diketik manual, bukan data acak.
 */
class ConfigDoctorScheduleRepository implements DoctorScheduleRepository
{
    public function clinics(): array
    {
        return config('doctor_schedule.clinics');
    }

    public function updatedAt(): CarbonInterface
    {
        return Carbon::parse(config('doctor_schedule.updated_at'), 'Asia/Jakarta');
    }
}
