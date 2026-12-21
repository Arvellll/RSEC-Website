<?php

namespace App\Support;

use Illuminate\Support\Facades\Request;

/**
 * Mengubah config/navigation.php menjadi item siap tampil:
 * URL lengkap dan status aktif sesuai route yang sedang dibuka.
 */
class Navigation
{
    /**
     * @return list<array{label: string, url: ?string, active: bool, children: list<array{label: string, url: string, active: bool}>}>
     */
    public static function main(): array
    {
        return once(fn () => array_map(
            fn (array $item) => self::resolve($item),
            config('navigation.main', []),
        ));
    }

    /** Daftar anak dari satu grup menu, berdasarkan label grup. */
    public static function group(string $label): array
    {
        foreach (self::main() as $item) {
            if ($item['label'] === $label) {
                return $item['children'];
            }
        }

        return [];
    }

    private static function resolve(array $item): array
    {
        $children = array_map(fn (array $child) => [
            'label' => $child['label'],
            'url' => route($child['route'], $child['params'] ?? []).(isset($child['fragment']) ? '#'.$child['fragment'] : ''),
            'active' => self::matches($child),
        ], $item['children'] ?? []);

        $active = isset($item['active'])
            ? Request::routeIs(...(array) $item['active'])
            : self::matches($item);

        return [
            'label' => $item['label'],
            'url' => isset($item['route']) ? route($item['route'], $item['params'] ?? []) : null,
            'active' => $active,
            'children' => $children,
        ];
    }

    private static function matches(array $item): bool
    {
        // Tautan ke bagian halaman (#fragment) tidak ditandai aktif; halaman induknya yang aktif.
        if (! isset($item['route']) || isset($item['fragment']) || ! Request::routeIs($item['route'])) {
            return false;
        }

        // Route ber-parameter (mis. pelayanan/{slug}) harus cocok parameternya juga.
        $params = $item['params'] ?? [];

        if ($params === []) {
            return true;
        }

        return array_values(Request::route()?->parameters() ?? []) === array_values($params);
    }
}
