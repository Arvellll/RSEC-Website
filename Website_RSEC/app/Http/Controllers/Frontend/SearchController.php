<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\SearchIndexService;
use Illuminate\Http\JsonResponse;

/**
 * Indeks pencarian (JSON) untuk jendela pencarian. Dimuat sekali saat
 * jendela pertama kali dibuka, lalu pencarian berjalan di browser.
 */
class SearchController extends Controller
{
    public function __invoke(SearchIndexService $index): JsonResponse
    {
        return response()
            ->json(['items' => $index->items()])
            ->header('Cache-Control', 'public, max-age=600');
    }
}
