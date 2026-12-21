<?php

namespace App\Providers;

use App\Contracts\Simrs\AppointmentRepository;
use App\Contracts\Simrs\DoctorScheduleRepository;
use App\Contracts\Simrs\RegistrationGateway;
use App\Contracts\Simrs\RoomAvailabilityRepository;
use App\Contracts\Simrs\SurgeryScheduleRepository;
use App\Services\Simrs\Database;
use App\Services\Simrs\Demo;
use Illuminate\Support\ServiceProvider;

/**
 * Memilih implementasi data SIMRS (demo atau database) sesuai config/simrs.php.
 */
class SimrsServiceProvider extends ServiceProvider
{
    /** [interface, kunci driver, implementasi demo, implementasi database] */
    private const BINDINGS = [
        [DoctorScheduleRepository::class, 'doctor_schedule', Demo\ConfigDoctorScheduleRepository::class, Database\DatabaseDoctorScheduleRepository::class],
        [SurgeryScheduleRepository::class, 'surgery_schedule', Demo\DemoSurgeryScheduleRepository::class, Database\DatabaseSurgeryScheduleRepository::class],
        [RoomAvailabilityRepository::class, 'rooms', Demo\DemoRoomAvailabilityRepository::class, Database\DatabaseRoomAvailabilityRepository::class],
        [AppointmentRepository::class, 'appointments', Demo\DemoAppointmentRepository::class, Database\DatabaseAppointmentRepository::class],
        [RegistrationGateway::class, 'registrations', Demo\LogRegistrationGateway::class, Database\DatabaseRegistrationGateway::class],
    ];

    public function register(): void
    {
        foreach (self::BINDINGS as [$contract, $key, $demo, $database]) {
            $this->app->singleton($contract, function ($app) use ($key, $demo, $database) {
                $driver = config("simrs.drivers.{$key}") ?: config('simrs.driver', 'demo');

                return $app->make($driver === 'database' ? $database : $demo);
            });
        }
    }

    /** Apakah sumber data ini masih memakai data contoh. */
    public static function isDemo(string $key): bool
    {
        return (config("simrs.drivers.{$key}") ?: config('simrs.driver', 'demo')) !== 'database';
    }
}
