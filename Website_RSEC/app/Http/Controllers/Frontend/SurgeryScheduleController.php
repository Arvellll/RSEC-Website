<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Providers\SimrsServiceProvider;
use App\Services\SurgeryScheduleService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class SurgeryScheduleController extends Controller
{
    public function __invoke(Request $request, SurgeryScheduleService $schedule): View
    {
        $days = $schedule->days();

        // ?tanggal=YYYY-MM-DD, hanya boleh salah satu dari 7 hari yang ditawarkan.
        $selected = collect($days)->first(
            fn (Carbon $d) => $d->toDateString() === $request->query('tanggal'),
            $days[0],
        );

        $items = $schedule->forDate($selected);

        return view('pages.jadwal-operasi.index', [
            'hospital' => config('hospital'),
            'days' => $days,
            'selected' => $selected,
            'items' => $items,
            'rooms' => collect($items)->groupBy('room')->all(),
            'summary' => $schedule->summary($items),
            'statuses' => SurgeryScheduleService::STATUSES,
            'updatedAt' => $schedule->updatedAt(),
            'isDemo' => SimrsServiceProvider::isDemo('surgery_schedule'),
        ]);
    }
}
