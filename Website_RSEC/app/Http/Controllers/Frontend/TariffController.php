<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TariffController extends Controller
{
    public function __invoke(): View
    {
        $tarif = config('tarif');

        $categories = collect($tarif['categories'])
            ->map(fn (array $cat, string $key) => [
                ...$cat,
                'key' => $key,
                'items' => collect($cat['items'])->map(fn (array $item) => [
                    ...$item,
                    'search' => Str::lower(Str::ascii($item['name'].' '.$cat['label'])),
                ])->all(),
            ])
            ->values()
            ->all();

        return view('pages.tarif.index', [
            'hospital' => config('hospital'),
            'tarif' => $tarif,
            'categories' => $categories,
            'updatedAt' => Carbon::parse($tarif['updated_at'])->locale('id'),
        ]);
    }
}
