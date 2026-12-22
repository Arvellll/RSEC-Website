<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Capaian indikator mutu per bulan (config/indikator_mutu.php).
 * Status memenuhi/tidak memenuhi standar dihitung di sini, bukan ditulis
 * manual, agar selalu konsisten dengan angkanya.
 */
class QualityIndicatorController extends Controller
{
    private const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    private const MONTHS_FULL = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    public function __invoke(): View
    {
        $config = config('indikator_mutu');

        // Bulan terakhir yang sudah ada datanya (di grup mana pun)
        $lastMonth = collect($config['groups'])
            ->flatMap(fn (array $g) => $g['indicators'])
            ->map(fn (array $i) => collect($i['values'])->filter(fn ($v) => $v !== null)->keys()->max() ?? -1)
            ->max();

        $groups = collect($config['groups'])->map(fn (array $group, string $key) => [
            ...$group,
            'key' => $key,
            'indicators' => collect($group['indicators'])->map(fn (array $ind) => $this->indicator($ind, $lastMonth))->all(),
        ])->values();

        $all = $groups->flatMap(fn (array $g) => $g['indicators']);
        $reported = $all->filter(fn (array $i) => $i['latest'] !== null);

        return view('pages.indikator-mutu.index', [
            'hospital' => config('hospital'),
            'year' => $config['year'],
            'updatedAt' => Carbon::parse($config['updated_at'])->locale('id'),
            'groups' => $groups->all(),
            'months' => array_slice(self::MONTHS, 0, $lastMonth + 1),
            'monthsFull' => self::MONTHS_FULL,
            'period' => self::MONTHS_FULL[0].($lastMonth > 0 ? ' – '.self::MONTHS_FULL[$lastMonth] : '')." {$config['year']}",
            'latestMonth' => self::MONTHS_FULL[$lastMonth] ?? null,
            'summary' => [
                'total' => $all->count(),
                'met' => $reported->where('latest_met', true)->count(),
                'reported' => $reported->count(),
            ],
        ]);
    }

    private function indicator(array $ind, int $lastMonth): array
    {
        $cells = collect(array_slice($ind['values'], 0, $lastMonth + 1))
            ->map(fn (?float $v) => [
                'value' => $v,
                'label' => $v === null ? null : $this->percent($v),
                'met' => $v === null ? null : $this->meets($v, $ind['op'], $ind['target']),
            ])->all();

        $latest = collect($cells)->filter(fn (array $c) => $c['value'] !== null)->last();
        $filled = collect($cells)->filter(fn (array $c) => $c['value'] !== null);

        return [
            'name' => $ind['name'],
            'standard' => ($ind['op'] === '<=' ? '≤ ' : ($ind['target'] < 100 ? '≥ ' : '')).$this->percent($ind['target']),
            'lower_is_better' => $ind['op'] === '<=',
            'cells' => $cells,
            'latest' => $latest['label'] ?? null,
            'latest_met' => $latest['met'] ?? null,
            'missed' => $filled->where('met', false)->count(),
        ];
    }

    private function meets(float $value, string $op, float $target): bool
    {
        return $op === '<=' ? $value <= $target : $value >= $target;
    }

    private function percent(float $n): string
    {
        return str_replace('.', ',', rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.')).'%';
    }
}
