<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\DoctorScheduleService;
use Illuminate\View\View;

class DoctorScheduleController extends Controller
{
    public function __invoke(DoctorScheduleService $schedule): View
    {
        $clinics = $schedule->clinics();

        return view('pages.jadwal-dokter.index', [
            'hospital' => config('hospital'),
            'clinics' => $clinics,
            'floors' => $schedule->groupedByFloor($clinics),
            'stats' => $schedule->stats($clinics),
            'notes' => config('doctor_schedule.notes'),
            'updatedAt' => $schedule->updatedAt(),
            'now' => $schedule->now(),
            'days' => DoctorScheduleService::DAY_NAMES,
            'daysShort' => DoctorScheduleService::DAY_SHORT,
            // Indeks ringan untuk filter di sisi klien (Alpine)
            'filterIndex' => collect($clinics)->map(fn ($c) => [
                'slug' => $c['slug'],
                'floor' => $c['floor'],
                'days' => $c['open_days'],
                'afternoon' => $c['has_afternoon'],
                'search' => $c['search'],
                'sessions' => $c['sessions'],
            ])->values(),
        ]);
    }
}
