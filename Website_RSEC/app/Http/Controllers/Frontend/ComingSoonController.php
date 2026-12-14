<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Placeholder sementara untuk halaman yang dijadwalkan pada Phase 4b.
 * Menampilkan status "sedang disiapkan" secara jujur, beserta kanal
 * informasi resmi, sehingga tidak ada tautan menu yang mati.
 */
class ComingSoonController extends Controller
{
    public function show(Request $request, ?string $slug = null): View
    {
        $route = $request->route();

        return view('pages.coming-soon', [
            'title' => $this->labelFromNavigation($route->getName(), $slug)
                ?? $route->defaults['title']
                ?? 'Halaman',
            'hospital' => config('hospital'),
        ]);
    }

    /** Ambil label menu agar judul halaman sama persis dengan navigasi. */
    private function labelFromNavigation(?string $routeName, ?string $slug): ?string
    {
        foreach (config('navigation.main') as $item) {
            foreach ([$item, ...($item['children'] ?? [])] as $link) {
                if (($link['route'] ?? null) === $routeName
                    && ($link['params'][0] ?? null) === $slug) {
                    return $link['label'];
                }
            }
        }

        return null;
    }
}
