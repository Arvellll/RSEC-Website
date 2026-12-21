<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Providers\SimrsServiceProvider;
use App\Services\RoomAvailabilityService;
use Illuminate\View\View;

class RoomAvailabilityController extends Controller
{
    public function __invoke(RoomAvailabilityService $service): View
    {
        $rooms = $service->rooms();

        return view('pages.ketersediaan-kamar.index', [
            'hospital' => config('hospital'),
            'groups' => $service->grouped($rooms),
            'totals' => $service->totals($rooms),
            'updatedAt' => $service->updatedAt(),
            'isDemo' => SimrsServiceProvider::isDemo('rooms'),
        ]);
    }
}
