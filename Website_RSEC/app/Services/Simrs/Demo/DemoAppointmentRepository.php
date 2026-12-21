<?php

namespace App\Services\Simrs\Demo;

use App\Contracts\Simrs\AppointmentRepository;
use App\Contracts\Simrs\DoctorScheduleRepository;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * DEMO: dokter diambil dari jadwal dokter (asli), slot & kuotanya contoh.
 * ID dokter demo = "{slug-klinik}--{slug-nama}".
 */
class DemoAppointmentRepository implements AppointmentRepository
{
    public function __construct(private DoctorScheduleRepository $schedule) {}

    public function doctors(): array
    {
        $defaults = config('doctor_schedule.default_sessions');

        return collect($this->schedule->clinics())
            ->flatMap(function (array $clinic) use ($defaults) {
                $sessions = [...($clinic['sessions'] ?? $defaults), ...($clinic['extra_sessions'] ?? [])];
                $days = collect($sessions)->pluck('days')->flatten()->unique()->sort()->values()->all();

                return collect($clinic['doctors'])->map(fn (string $name) => [
                    'id' => $clinic['slug'].'--'.Str::slug($name),
                    'name' => $name,
                    'clinic_slug' => $clinic['slug'],
                    'clinic_name' => $clinic['name'],
                    'days' => $days,
                    'sessions' => $sessions,
                ]);
            })
            ->values()
            ->all();
    }

    public function slots(string $doctorId, CarbonInterface $date): array
    {
        $doctor = collect($this->doctors())->firstWhere('id', $doctorId);

        if (! $doctor) {
            return [];
        }

        $step = (int) config('simrs.appointments.slot_minutes', 30);
        $slots = [];

        foreach ($doctor['sessions'] as $session) {
            if (! in_array($date->dayOfWeekIso, $session['days'], true)) {
                continue;
            }

            $time = Carbon::parse($date->format('Y-m-d').' '.$session['start'], 'Asia/Jakarta');
            $end = Carbon::parse($date->format('Y-m-d').' '.$session['end'], 'Asia/Jakarta')->subMinutes($step);

            while ($time->lte($end)) {
                $key = $doctorId.$date->format('Ymd').$time->format('Hi');
                $slots[] = ['time' => $time->format('H:i'), 'remaining' => crc32($key) % 5];
                $time->addMinutes($step);
            }
        }

        return $slots;
    }
}
