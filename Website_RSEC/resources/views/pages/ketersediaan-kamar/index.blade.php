@extends('layouts.app')

@section('title', 'Ketersediaan Kamar')
@section('meta_description', "Ketersediaan tempat tidur rawat inap {$hospital['name']} per kelas perawatan, diperbarui berkala.")

@php
    $levels = ['ok' => 'Tersedia', 'low' => 'Hampir penuh', 'full' => 'Penuh'];
@endphp

@section('content')

    <x-page-hero eyebrow="Rawat inap" title="Ketersediaan Kamar"
                 lead="Jumlah tempat tidur kosong per kelas perawatan. Ketersediaan bisa berubah cepat; hubungi rumah sakit sebelum datang."
                 :crumbs="['Informasi' => null, 'Ketersediaan Kamar' => null]"
                 image="images/pelayanan-rsec2.jpeg" icon="hospital">
        <x-slot:panel label="Ringkasan tempat tidur">
            <h2>Seluruh rumah sakit</h2>
            <dl class="page-hero__stats">
                <div><dt>Tempat tidur kosong</dt><dd>{{ $totals['available'] }}</dd></div>
                <div><dt>Total tempat tidur</dt><dd>{{ $totals['total'] }}</dd></div>
            </dl>
            <div class="bed-meter bed-meter--glass" role="img" aria-label="Keterisian {{ $totals['occupancy'] }} persen">
                <span style="width: {{ $totals['occupancy'] }}%"></span>
            </div>
            <p class="bed-meter__caption">Keterisian {{ $totals['occupancy'] }}%</p>
        </x-slot:panel>
    </x-page-hero>

    <section class="section section--tight rooms">
        <div class="container">
            <div class="info-notes">
                @if ($isDemo)
                    <x-demo-notice>Nama ruangan dan jumlah tempat tidur di bawah ini contoh (DEMO), bukan data rumah sakit.</x-demo-notice>
                @endif
                <ul class="rooms-legend" aria-label="Keterangan warna">
                    @foreach ($levels as $key => $label)
                        <li class="is-{{ $key }}"><span aria-hidden="true"></span>{{ $label }}</li>
                    @endforeach
                </ul>
            </div>

            @foreach ($groups as $group)
                <div class="rooms-group">
                    <h2 class="rooms-group__title">
                        {{ $group['label'] }}
                        <span><strong>{{ $group['available'] }}</strong> kosong dari {{ $group['total'] }}</span>
                    </h2>

                    <ul class="rooms-list">
                        @foreach ($group['rooms'] as $room)
                            <li class="room-row is-{{ $room['level'] }}">
                                <span class="room-row__name">
                                    <strong>{{ $room['name'] }}</strong>
                                    <span>{{ $room['unit'] }} · {{ $room['gender_label'] }}</span>
                                </span>
                                <span class="room-row__meter">
                                    <span class="bed-meter" aria-hidden="true"><span style="width: {{ $room['occupancy'] }}%"></span></span>
                                    <span class="room-row__level">{{ $levels[$room['level']] }}</span>
                                </span>
                                <span class="room-row__count">
                                    <strong>{{ $room['available'] }}</strong>
                                    <span>dari {{ $room['total'] }} kosong</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div class="rooms-cta">
                <p>
                    <strong>Perlu rawat inap?</strong>
                    Penerimaan pasien rawat inap melalui IGD atau poliklinik dengan surat perintah rawat inap dari dokter.
                </p>
                <a href="{{ $hospital['contact']['phone_href'] }}" class="btn-rs btn-rs--line">
                    <i class="bi bi-telephone" aria-hidden="true"></i> Tanya {{ $hospital['contact']['phone'] }}
                </a>
            </div>

            <p class="info-updated">
                <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                Diperbarui {{ $updatedAt->translatedFormat('l, j F Y \p\u\k\u\l H.i') }} WIB
            </p>
        </div>
    </section>

@endsection
