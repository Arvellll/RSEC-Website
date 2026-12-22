<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/** Halaman Maklumat Pelayanan (config/maklumat.php). */
class ServicePledgeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.maklumat.index', [
            'hospital' => config('hospital'),
            'maklumat' => config('maklumat'),
            'related' => [
                ['title' => 'Standar Pelayanan Publik', 'text' => 'Baca dokumen standar pelayanan rumah sakit', 'icon' => 'file-earmark-text', 'url' => route('informasi.ebook').'#dokumen-pelayanan-publik'],
                ['title' => 'Capaian Indikator Mutu', 'text' => 'Lihat hasil pengukuran mutu setiap bulan', 'icon' => 'graph-up-arrow', 'url' => route('informasi.indikator-mutu')],
                ['title' => 'Pengaduan', 'text' => 'Laporkan pelayanan yang tidak sesuai standar', 'icon' => 'megaphone', 'url' => route('informasi.pengaduan')],
            ],
        ]);
    }
}
