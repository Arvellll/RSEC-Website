<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHemodialysisRegistrationRequest;
use App\Http\Requests\StoreMcuRegistrationRequest;
use App\Models\OnlineRegistration;
use App\Providers\SimrsServiceProvider;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Pendaftaran MCU dan hemodialisa, serta halaman bukti pendaftaran. */
class RegistrationController extends Controller
{
    public function mcu(): View
    {
        return view('pages.pendaftaran.mcu', [
            'hospital' => config('hospital'),
            'mcu' => config('pendaftaran.mcu'),
            'guarantors' => config('pendaftaran.guarantors'),
        ]);
    }

    public function storeMcu(StoreMcuRegistrationRequest $request, RegistrationService $registrations): RedirectResponse
    {
        $registration = $registrations->submit('mcu', $request->registrationData());

        return to_route('pendaftaran.terkirim')->with('registration_id', $registration->id);
    }

    public function hemodialisa(): View
    {
        return view('pages.pendaftaran.hemodialisa', [
            'hospital' => config('hospital'),
            'hd' => config('pendaftaran.hemodialisa'),
            'guarantors' => config('pendaftaran.guarantors'),
        ]);
    }

    public function storeHemodialisa(StoreHemodialysisRegistrationRequest $request, RegistrationService $registrations): RedirectResponse
    {
        $registration = $registrations->submit('hemodialisa', $request->registrationData());

        return to_route('pendaftaran.terkirim')->with('registration_id', $registration->id);
    }

    /**
     * Bukti pendaftaran. Hanya bisa dibuka sekali tepat setelah mengirim
     * (ID dari session flash), supaya data pasien tidak bisa ditebak lewat URL.
     */
    public function done(Request $request): View|RedirectResponse
    {
        $registration = OnlineRegistration::find($request->session()->get('registration_id'));

        if (! $registration) {
            return to_route('home');
        }

        return view('pages.pendaftaran.terkirim', [
            'hospital' => config('hospital'),
            'registration' => $registration,
            'package' => config('pendaftaran.mcu.packages.'.($registration->details['package'] ?? ''), null),
            'isDemo' => SimrsServiceProvider::isDemo('registrations'),
        ]);
    }
}
