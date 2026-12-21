<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/** Halaman alur pendaftaran: cara mendaftar dan alur per jenis pasien. */
class RegistrationFlowController extends Controller
{
    public function __invoke(): View
    {
        $config = config('alur_pendaftaran');

        return view('pages.pendaftaran.alur', [
            'hospital' => config('hospital'),
            'channels' => collect($config['channels'])->map(fn (array $c) => [
                ...$c,
                'href' => $c['url'] ?? route($c['route'], $c['params'] ?? []),
            ])->all(),
            'flows' => $config['flows'],
            'faqs' => $config['faqs'],
            'hours' => config('pelayanan.rawat-jalan.info'),
        ]);
    }
}
