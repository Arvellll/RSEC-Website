@extends('layouts.app')

@section('title', 'Pelayanan')
@section('meta_description', "Daftar pelayanan {$hospital['name']}: pelayanan spesialis, rawat jalan, rawat inap, IGD 24 jam, penunjang medik, farmasi, laboratorium, dan radiologi.")

@php
    $emergency = collect($services)->filter(fn ($s) => $s['emergency'] ?? false);
    $regular = collect($services)->reject(fn ($s) => $s['emergency'] ?? false);
@endphp

@section('content')

    {{-- ===================================================== Header --}}
    <header class="page-header page-hero">
        <div class="page-hero__bg" aria-hidden="true">
            <x-photo src="images/gedung-rsec.jpg" alt="" icon="building" sizes="100vw" eager />
        </div>

        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb-rs">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li aria-current="page">Pelayanan</li>
                </ol>
            </nav>

            <div class="page-hero__grid">
                <div>
                    <p class="page-hero__eyebrow">Pelayanan kami</p>
                    <h1>Layanan kesehatan lengkap untuk keluarga Surabaya</h1>
                    <p class="page-hero__lead">
                        Dari konsultasi dokter spesialis, perawatan menginap, hingga IGD 24 jam, semua tersedia
                        di satu gedung {{ $hospital['name'] }}, dengan layanan unggulan kesehatan ibu dan anak.
                    </p>
                    <div class="page-hero__actions">
                        <a href="#svc-list-title" class="btn-rs btn-rs--primary btn-rs--lg">Lihat semua layanan</a>
                        <a href="{{ route('informasi.jadwal-dokter') }}" class="btn-rs btn-rs--glass btn-rs--lg">Jadwal Dokter</a>
                    </div>
                </div>

                <aside class="page-hero__panel" aria-label="Pelayanan dalam angka">
                    <h2>Dalam angka</h2>
                    <dl class="page-hero__stats">
                        <div><dt>Klinik rawat jalan</dt><dd>{{ $clinicCount }}</dd></div>
                        <div><dt>Tempat tidur</dt><dd>{{ $hospital['stats'][0]['value'] }}</dd></div>
                        <div><dt>Dokter spesialis</dt><dd>{{ $hospital['stats'][2]['value'] }}</dd></div>
                        <div><dt>IGD &amp; ambulans</dt><dd>24<small>jam</small></dd></div>
                    </dl>
                </aside>
            </div>
        </div>
    </header>

    {{-- ===================================================== IGD banner --}}
    @foreach ($emergency as $key => $item)
        <section class="svc-alert" aria-label="{{ $item['title'] }}">
            <div class="container">
                <a href="{{ route('pelayanan.show', $key) }}" class="svc-emergency">
                    <span class="svc-emergency__pulse" aria-hidden="true"><i class="bi bi-{{ $item['icon'] }}"></i></span>
                    <span class="svc-emergency__text">
                        <strong>{{ $item['title'] }}</strong>
                        <span>{{ $item['summary'] }} Telepon {{ $hospital['contact']['phone'] }}.</span>
                    </span>
                    <span class="svc-emergency__more">Lihat layanan IGD <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                </a>
            </div>
        </section>
    @endforeach

    {{-- ===================================================== Semua layanan --}}
    @php
        $index = $regular->map(fn ($item, $key) => [
            'title' => $item['title'], 'text' => $item['summary'], 'icon' => $item['icon'],
            'url' => route('pelayanan.show', $key),
        ])->values()->push([
            'title' => 'Fasilitas Rumah Sakit', 'text' => 'Sarana dan prasarana pendukung kenyamanan pasien dan keluarga.',
            'icon' => 'building-check', 'url' => route('fasilitas.index'),
        ]);
    @endphp
    <section class="section svc-list" aria-labelledby="svc-list-title">
        <div class="container">
            <x-section-heading eyebrow="Pilih layanan" title="Semua pelayanan" id="svc-list-title" align="split">
                Pilih layanan untuk melihat penjelasan, alur, fasilitas, dan persiapan yang perlu Anda bawa.
            </x-section-heading>

            <ol class="svc-index">
                @foreach ($index as $i => $row)
                    <li>
                        <a href="{{ $row['url'] }}" class="svc-index__item">
                            <span class="svc-index__num" aria-hidden="true">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="svc-index__icon" aria-hidden="true"><i class="bi bi-{{ $row['icon'] }}"></i></span>
                            <span class="svc-index__body">
                                <span class="svc-index__title">{{ $row['title'] }}</span>
                                <span class="svc-index__text">{{ $row['text'] }}</span>
                            </span>
                            <i class="bi bi-arrow-up-right svc-index__arrow" aria-hidden="true"></i>
                        </a>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ===================================================== Unggulan --}}
    <section class="section section--tight section--tinted svc-featured" aria-labelledby="svc-featured-title">
        <div class="container">
            <div class="row gy-5 gx-lg-8 align-items-center">
                <div class="col-lg-5">
                    <span class="eyebrow">Layanan unggulan</span>
                    <h2 id="svc-featured-title">Kesehatan ibu dan anak</h2>
                    <p class="lead-rs">
                        Pendampingan keluarga sejak persiapan kehamilan, persalinan, menyusui, hingga tumbuh kembang anak.
                    </p>
                    <a href="{{ route('pelayanan.show', 'spesialis') }}" class="btn-rs btn-rs--primary">
                        Lihat klinik spesialis <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        @foreach (['ibu' => ['person-hearts', 'rose'], 'anak' => ['balloon-heart', 'yellow']] as $key => [$icon, $color])
                            @php($featured = $hospital['featured_services'][$key])
                            <div class="col-md-6">
                                <div class="svc-panel h-100">
                                    <h3><span class="icon-tile icon-tile--sm icon-tile--{{ $color }}" aria-hidden="true"><i class="bi bi-{{ $icon }}"></i></span> {{ $featured['title'] }}</h3>
                                    <ul class="svc-checklist">
                                        @foreach ($featured['items'] as $line)
                                            <li><i class="bi bi-check-lg" aria-hidden="true"></i>{{ $line }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== Jam layanan --}}
    <section class="section section--tight svc-hours" aria-labelledby="svc-hours-title">
        <div class="container">
            <div class="svc-hours__band">
                <div class="svc-hours__col">
                    <h2 id="svc-hours-title" class="svc-hours__title"><i class="bi bi-clock" aria-hidden="true"></i> Jam rawat jalan</h2>
                    <dl class="svc-hours__table">
                        @foreach ($hospital['hours']['outpatient'] as $row)
                            <div><dt>{{ $row['days'] }}</dt><dd>{{ $row['time'] }}</dd></div>
                        @endforeach
                    </dl>
                    <p class="svc-hours__note">{{ $hospital['hours']['outpatient_note'] }}</p>
                </div>
                <div class="svc-hours__col svc-hours__col--danger">
                    <h2 class="svc-hours__title"><i class="bi bi-truck-front" aria-hidden="true"></i> Gawat darurat</h2>
                    <p class="svc-hours__big">24 jam <small>setiap hari, termasuk hari libur</small></p>
                    <p class="svc-hours__note">{{ $hospital['hours']['emergency'] }}. Tidak perlu rujukan untuk kondisi gawat darurat.</p>
                    <a href="{{ $hospital['contact']['phone_href'] }}" class="btn-rs btn-rs--emergency">
                        <i class="bi bi-telephone-fill" aria-hidden="true"></i> {{ $hospital['contact']['phone'] }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('pages.pelayanan.partials.cta')

@endsection
