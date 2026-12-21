<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Providers\SimrsServiceProvider;
use App\Services\AppointmentService;
use App\Services\RegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function create(Request $request, AppointmentService $service): View
    {
        return view('pages.pendaftaran.janji-temu', [
            'hospital' => config('hospital'),
            'clinics' => $service->clinics(),
            'dates' => collect($service->bookableDates())->map(fn (Carbon $d) => [
                'value' => $d->toDateString(),
                'day' => $d->dayOfWeekIso,
                'label' => $d->locale('id')->translatedFormat('D'),
                'date' => $d->format('j'),
                'month' => $d->locale('id')->translatedFormat('M'),
                'long' => $d->locale('id')->translatedFormat('l, j F Y'),
            ])->all(),
            'guarantors' => config('pendaftaran.guarantors'),
            // Pra-pilih dari tautan, mis. ?klinik=anak
            'preset' => ['clinic' => $request->query('klinik'), 'doctor' => $request->query('dokter')],
            'isDemo' => SimrsServiceProvider::isDemo('appointments'),
        ]);
    }

    /** GET pendaftaran/janji-temu/slot?dokter=...&tanggal=YYYY-MM-DD */
    public function slots(Request $request, AppointmentService $service): JsonResponse
    {
        $data = $request->validate([
            'dokter' => ['required', 'string', 'max:100'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
        ]);

        $date = Carbon::createFromFormat('Y-m-d', $data['tanggal'], 'Asia/Jakarta');

        return response()->json([
            'date' => $date->toDateString(),
            'slots' => $service->slots($data['dokter'], $date),
        ]);
    }

    public function store(StoreAppointmentRequest $request, RegistrationService $registrations): RedirectResponse
    {
        $registration = $registrations->submit('janji-temu', $request->registrationData());

        return to_route('pendaftaran.terkirim')->with('registration_id', $registration->id);
    }
}
