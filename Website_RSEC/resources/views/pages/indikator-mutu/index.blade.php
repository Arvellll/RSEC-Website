@extends('layouts.app')

@section('title', 'Capaian Indikator Mutu')
@section('meta_description', "Hasil capaian indikator mutu {$hospital['name']} tahun {$year}: indikator mutu pasien, indikator prioritas, dan capaian unit pelayanan per bulan.")

@section('content')

    <x-page-hero eyebrow="Informasi" title="Capaian Indikator Mutu"
                 lead="Kami mengukur dan membuka hasil mutu pelayanan setiap bulan sebagai bentuk tanggung jawab kepada masyarakat. Angka di bawah dibandingkan dengan standar yang berlaku."
                 :crumbs="['Informasi' => null, 'Capaian Indikator Mutu' => null]"
                 image="images/hero/bangsal.jpg" icon="graph-up-arrow">
        <x-slot:panel label="Kelompok indikator">
            <h2>Tahun {{ $year }}</h2>
            <ul class="tariff-hero-cats">
                @foreach ($groups as $group)
                    <li><a href="#mutu-{{ $group['key'] }}"><i class="bi bi-{{ $group['icon'] }}" aria-hidden="true"></i>{{ $group['label'] }}</a></li>
                @endforeach
            </ul>
        </x-slot:panel>
    </x-page-hero>

    {{-- ===================================================== Ringkasan --}}
    <section class="section section--tight" aria-labelledby="mutu-summary-title">
        <div class="container">
            <h2 id="mutu-summary-title" class="visually-hidden">Ringkasan capaian</h2>
            <div class="mutu-stats">
                <div class="mutu-stat">
                    <span class="mutu-stat__value">{{ $summary['met'] }}<span>/{{ $summary['reported'] }}</span></span>
                    <span class="mutu-stat__label">indikator memenuhi standar pada {{ $latestMonth }} {{ $year }}</span>
                </div>
                <div class="mutu-stat">
                    <span class="mutu-stat__value">{{ $summary['total'] }}</span>
                    <span class="mutu-stat__label">indikator dipantau dalam {{ count($groups) }} kelompok</span>
                </div>
                <div class="mutu-stat">
                    <span class="mutu-stat__value">{{ count($months) }}</span>
                    <span class="mutu-stat__label">bulan dilaporkan, periode {{ $period }}</span>
                </div>
            </div>

            <div class="mutu-legend" aria-label="Keterangan">
                <span><span class="mutu-dot mutu-dot--met" aria-hidden="true"><i class="bi bi-check-lg"></i></span>Memenuhi standar</span>
                <span><span class="mutu-dot mutu-dot--missed" aria-hidden="true"><i class="bi bi-arrow-down-short"></i></span>Belum mencapai standar</span>
                <span><span class="mutu-dot mutu-dot--empty" aria-hidden="true">–</span>Belum dilaporkan</span>
            </div>
        </div>
    </section>

    {{-- ===================================================== Tabel per kelompok --}}
    @foreach ($groups as $group)
        <section @class(['section section--tight mutu-group', 'section--tinted' => $loop->even])
                 id="mutu-{{ $group['key'] }}" aria-labelledby="mutu-{{ $group['key'] }}-title">
            <div class="container">
                <div class="mutu-group__head">
                    <span class="icon-tile icon-tile--rose" aria-hidden="true"><i class="bi bi-{{ $group['icon'] }}"></i></span>
                    <div>
                        <h2 id="mutu-{{ $group['key'] }}-title">{{ $group['label'] }}</h2>
                        <p>{{ $group['description'] }}</p>
                    </div>
                </div>

                <div class="mutu-table-wrap" tabindex="0" role="region" aria-label="Tabel {{ $group['label'] }}, dapat digulir ke samping">
                    <table class="mutu-table">
                        <caption class="visually-hidden">{{ $group['label'] }} tahun {{ $year }}, capaian per bulan dibandingkan standar</caption>
                        <thead>
                            <tr>
                                <th scope="col" class="mutu-table__name">Indikator</th>
                                <th scope="col">Standar</th>
                                @foreach ($months as $i => $month)
                                    <th scope="col"><abbr title="{{ $monthsFull[$i] }}">{{ $month }}</abbr></th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($group['indicators'] as $ind)
                                <tr>
                                    <th scope="row" class="mutu-table__name">
                                        {{ $ind['name'] }}
                                        @if ($ind['lower_is_better'])
                                            <span class="mutu-table__hint">Semakin rendah semakin baik</span>
                                        @endif
                                    </th>
                                    <td class="mutu-table__std">{{ $ind['standard'] }}</td>
                                    @foreach ($ind['cells'] as $cell)
                                        @if ($cell['value'] === null)
                                            <td class="mutu-cell mutu-cell--empty">–<span class="visually-hidden">belum dilaporkan</span></td>
                                        @elseif ($cell['met'])
                                            <td class="mutu-cell">{{ $cell['label'] }}</td>
                                        @else
                                            <td class="mutu-cell mutu-cell--missed">
                                                <i class="bi {{ $ind['lower_is_better'] ? 'bi-arrow-up-short' : 'bi-arrow-down-short' }}" aria-hidden="true"></i>{{ $cell['label'] }}<span class="visually-hidden">, belum mencapai standar</span>
                                            </td>
                                        @endif
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endforeach

    {{-- ===================================================== Catatan --}}
    <section class="section section--tight" aria-labelledby="mutu-notes-title">
        <div class="container">
            <div class="tariff-notes">
                <h2 id="mutu-notes-title">Catatan</h2>
                <ul>
                    <li>Capaian dihitung dan divalidasi oleh Komite Mutu rumah sakit setiap bulan.</li>
                    <li>Tanda <strong>–</strong> berarti data bulan tersebut belum dilaporkan atau indikator belum mulai diukur.</li>
                    <li>Dokumen program peningkatan mutu (PMKP) dapat dibaca di halaman <a href="{{ route('informasi.ebook') }}#dokumen-mutu">E-Book &amp; Dokumen</a>.</li>
                </ul>
                <p>Diperbarui {{ $updatedAt->translatedFormat('j F Y') }}.</p>
            </div>
        </div>
    </section>

@endsection
