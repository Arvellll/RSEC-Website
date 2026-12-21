<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Indeks pencarian situs untuk jendela "Anda cari apa?".
 * Disusun dari sumber data yang sudah ada (jadwal dokter, pelayanan,
 * berita), jadi tidak ada data ganda yang perlu dirawat.
 */
class SearchIndexService
{
    public function __construct(
        private DoctorScheduleService $schedule,
        private NewsService $news,
    ) {}

    /**
     * @return list<array{type: string, title: string, subtitle: string, url: string, icon: string, keywords: string}>
     */
    public function items(): array
    {
        $items = [];
        $schedule = route('informasi.jadwal-dokter');

        foreach ($this->schedule->clinics() as $clinic) {
            $url = $schedule.'#klinik-'.$clinic['slug'];

            $items[] = $this->item('klinik', $clinic['name'], $clinic['specialty'].' · '.$clinic['floor_label'], $url, $clinic['icon'],
                [$clinic['specialty']]);

            foreach ($clinic['doctors'] as $doctor) {
                $items[] = $this->item('dokter', $doctor['name'], $clinic['name'].' · '.$clinic['floor_label'], $url, 'person-badge',
                    [$clinic['name'], $clinic['specialty']]);
            }
        }

        foreach (config('pelayanan') as $slug => $service) {
            $items[] = $this->item('layanan', $service['title'], $service['summary'], route('pelayanan.show', $slug), $service['icon']);
        }

        foreach ($this->news->all() as $post) {
            $items[] = $this->item('berita', $post['title'],
                $post['category'].' · '.$post['date']->locale('id')->translatedFormat('j F Y'),
                $post['url'], 'newspaper');
        }

        return $items;
    }

    /** @param list<string> $extra */
    private function item(string $type, string $title, string $subtitle, string $url, string $icon, array $extra = []): array
    {
        return [
            'type' => $type,
            'title' => $title,
            'subtitle' => $subtitle,
            'url' => $url,
            'icon' => $icon,
            // Huruf kecil tanpa aksen agar "jantung" cocok dengan "Jantung"
            'keywords' => Str::lower(Str::ascii(implode(' ', [$title, $subtitle, ...$extra]))),
        ];
    }
}
