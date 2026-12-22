<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Halaman Tanya Jawab: menghimpun FAQ dari halaman pendaftaran & pelayanan
 * (lihat config/faq.php) ditambah grup "Umum".
 */
class FaqController extends Controller
{
    public function __invoke(): View
    {
        $hospital = config('hospital');
        $contact = $hospital['contact'];

        $tokens = [
            ':jam_rawat_jalan' => collect($hospital['hours']['outpatient'])
                ->reject(fn (array $row) => $row['time'] === 'Tutup')
                ->map(fn (array $row) => "{$row['days']} pukul {$row['time']}")
                ->join(', ', ', serta '),
            ':telepon' => $contact['phone'],
            ':whatsapp' => $contact['whatsapp'],
            ':email' => $contact['email'],
        ];

        $groups = collect(config('faq.groups'))
            ->map(function (array $group, string $key) use ($tokens) {
                $items = collect($group['items'] ?? [])
                    ->merge(collect($group['from'] ?? [])->flatMap(fn (string $from) => $this->source($from, $group)))
                    ->map(fn (array $item, int $i) => [
                        'id' => "{$key}-".($i + 1),
                        'q' => $item['q'],
                        'a' => strtr($item['a'], $tokens),
                        'link' => isset($item['link']) ? [
                            'label' => $item['link']['label'],
                            'url' => route($item['link']['route'], $item['link']['params'] ?? []),
                        ] : null,
                        'search' => Str::lower(Str::ascii($item['q'].' '.$item['a'].' '.$group['label'])),
                    ])
                    ->values()
                    ->all();

                return [...$group, 'key' => $key, 'items' => $items];
            })
            ->filter(fn (array $group) => $group['items'] !== [])
            ->values()
            ->all();

        return view('pages.faq.index', [
            'hospital' => $hospital,
            'groups' => $groups,
            'total' => collect($groups)->sum(fn (array $g) => count($g['items'])),
        ]);
    }

    /**
     * FAQ dari sumber lain, masing-masing diberi tautan ke halaman asalnya.
     *
     * @return list<array{q: string, a: string, link: array}>
     */
    private function source(string $from, array $group): array
    {
        if ($from === 'alur_pendaftaran') {
            $faqs = config('alur_pendaftaran.faqs', []);
            $link = $group['link'];
        } else {
            $slug = Str::after($from, 'pelayanan:');
            $service = config("pelayanan.{$slug}", []);
            $faqs = $service['faqs'] ?? [];
            $link = ['label' => $service['title'] ?? 'Pelayanan', 'route' => 'pelayanan.show', 'params' => [$slug]];
        }

        return collect($faqs)->map(fn (array $faq) => [...$faq, 'link' => $link])->all();
    }
}
