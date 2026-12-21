<?php

namespace App\Services;

use App\Contracts\Simrs\AppointmentRepository;
use App\Services\Simrs\RemembersSimrsData;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class AppointmentService
{
    use RemembersSimrsData;

    public function __construct(private AppointmentRepository $source) {}

    /** Dokter dikelompokkan per klinik: [slug => [name, doctors[]]]. */
    public function clinics(): array
    {
        return collect($this->doctors())
            ->groupBy('clinic_slug')
            ->map(fn ($doctors) => [
                'slug' => $doctors->first()['clinic_slug'],
                'name' => $doctors->first()['clinic_name'],
                'doctors' => $doctors->map(fn ($d) => [
                    'id' => $d['id'],
                    'name' => $d['name'],
                    'days' => array_values($d['days']),
                ])->values()->all(),
            ])
            ->sortBy('name')
            ->values()
            ->all();
    }

    public function doctors(): array
    {
        return $this->remember('appointment.doctors', 'doctor_schedule', fn () => $this->source->doctors());
    }

    public function doctor(string $id): ?array
    {
        return collect($this->doctors())->firstWhere('id', $id);
    }

    /** Tanggal yang boleh dipilih (tanpa Sabtu, Minggu, dan hari libur). */
    public function bookableDates(): array
    {
        $min = (int) config('simrs.appointments.min_days_ahead', 1);
        $max = (int) config('simrs.appointments.max_days_ahead', 14);
        $holidays = config('simrs.appointments.holidays', []);
        $today = Carbon::now('Asia/Jakarta')->startOfDay();

        return collect(range($min, $max))
            ->map(fn (int $i) => $today->copy()->addDays($i))
            ->reject(fn (Carbon $d) => $d->isWeekend() || in_array($d->toDateString(), $holidays, true))
            ->values()
            ->all();
    }

    public function isBookableDate(CarbonInterface $date): bool
    {
        return collect($this->bookableDates())->contains(fn (Carbon $d) => $d->isSameDay($date));
    }

    /** @return list<array{time: string, remaining: int}> */
    public function slots(string $doctorId, CarbonInterface $date): array
    {
        if (! $this->isBookableDate($date)) {
            return [];
        }

        return $this->remember(
            'slots.'.md5($doctorId).'.'.$date->format('Ymd'),
            'slots',
            fn () => $this->source->slots($doctorId, $date),
        );
    }

    public function slotAvailable(string $doctorId, CarbonInterface $date, string $time): bool
    {
        return collect($this->slots($doctorId, $date))
            ->contains(fn ($s) => $s['time'] === $time && $s['remaining'] > 0);
    }
}
