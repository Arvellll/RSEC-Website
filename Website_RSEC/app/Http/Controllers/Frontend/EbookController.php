<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Daftar e-book & dokumen publik (lihat / unduh PDF). */
class EbookController extends Controller
{
    public function __invoke(): View
    {
        $config = config('ebook');
        $link = fn (string $pattern, int $id) => str_replace('{id}', (string) $id, $pattern);

        $documents = collect($config['documents'])->map(fn (array $doc) => [
            ...$doc,
            'date' => Carbon::parse($doc['date'])->locale('id'),
            'view_url' => $link($config['source']['view'], $doc['id']),
            'download_url' => $link($config['source']['download'], $doc['id']),
            'search' => Str::lower(Str::ascii($doc['title'].' '.$config['categories'][$doc['category']]['label'])),
        ]);

        $groups = collect($config['categories'])
            ->map(fn (array $cat, string $key) => [
                ...$cat,
                'key' => $key,
                'documents' => $documents->where('category', $key)->values()->all(),
            ])
            ->filter(fn (array $group) => $group['documents'] !== [])
            ->values()
            ->all();

        return view('pages.ebook.index', [
            'hospital' => config('hospital'),
            'groups' => $groups,
            'total' => $documents->count(),
        ]);
    }
}
