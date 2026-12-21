<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Providers\SimrsServiceProvider;
use App\Services\RoomAvailabilityService;
use Illuminate\Http\JsonResponse;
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

    /** JSON untuk penyegaran otomatis di halaman (dan aplikasi lain bila perlu). */
    public function json(RoomAvailabilityService $service): JsonResponse
    {
        $rooms = $service->rooms();

        return response()->json([
            'updated_at' => $service->updatedAt()->toIso8601String(),
            'totals' => $service->totals($rooms),
            'rooms' => collect($rooms)->map(fn ($r) => [
                'code' => $r['code'],
                'available' => $r['available'],
                'total' => $r['total'],
                'level' => $r['level'],
            ])->values(),
        ])->header('Cache-Control', 'public, max-age=60');
    }
}
