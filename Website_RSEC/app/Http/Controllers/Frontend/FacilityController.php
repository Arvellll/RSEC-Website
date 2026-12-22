<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/** Halaman Fasilitas Rumah Sakit (config/fasilitas.php + angka dari config/hospital.php). */
class FacilityController extends Controller
{
    public function __invoke(): View
    {
        $hospital = config('hospital');
        $stats = collect($hospital['stats'])->keyBy('label');

        return view('pages.fasilitas.index', [
            'hospital' => $hospital,
            'medical' => collect(config('fasilitas.medical'))->map(fn (array $f) => [
                ...$f,
                'url' => $f['slug'] ? route('pelayanan.show', $f['slug']) : null,
            ])->all(),
            'amenities' => config('fasilitas.amenities'),
            'beds' => $stats['Tempat tidur']['value'] ?? null,
            'clinics' => $stats['Klinik rawat jalan']['value'] ?? null,
            'mapsUrl' => 'https://www.google.com/maps/search/?api=1&query='.urlencode($hospital['contact']['maps_query']),
        ]);
    }
}
