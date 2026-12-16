<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Halaman "Tentang Rumah Sakit": profil singkat, visi, misi, motto,
 * nilai dasar, dan filosofi nama. Data diambil dari config/hospital.php
 * (dipindah ke tabel `settings` pada Phase 5/6).
 */
class AboutController extends Controller
{
    public function __invoke(): View
    {
        $hospital = config('hospital');

        // Tautan lanjutan ke halaman profil lain (diambil dari menu agar label selalu sama).
        $profileLinks = collect(config('navigation.main'))
            ->firstWhere('active', 'profil.*')['children'] ?? [];

        return view('pages.tentang.index', [
            'hospital' => $hospital,
            'profileLinks' => collect($profileLinks)
                ->reject(fn ($link) => in_array($link['route'], ['profil.tentang', 'profil.visi-misi'], true))
                ->values(),
        ]);
    }
}
