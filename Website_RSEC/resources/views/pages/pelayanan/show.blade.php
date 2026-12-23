@extends('layouts.app')

@php
    $isEmergency = $service['emergency'] ?? false;
    $contact = $hospital['contact'];
    $registration = $hospital['external']['registration'];
@endphp

@section('title', $service['title'])
@section('meta_description', "{$service['title']} {$hospital['name']}: {$service['summary']}")

@section('content')

    {{-- ===================================================== Header --}}
    <header @class(['page-header', 'page-hero', 'page-hero--danger' => $isEmergency])>
        <div class="page-hero__bg" aria-hidden="true">
            <x-photo :src="$service['image'] ?? 'images/hero/gedung.jpg'"
                     alt=""
                     :icon="$service['icon']"
                     sizes="100vw"
                     eager />
        </div>

        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb-rs">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('pelayanan.index') }}">Pelayanan</a></li>
                    <li aria-current="page">{{ $service['title'] }}</li>
                </ol>
            </nav>

            <div class="page-hero__grid">
                <div>
                    <p class="page-hero__eyebrow">{{ $isEmergency ? 'Siaga 24 jam, setiap hari' : 'Pelayanan '.$hospital['short_name'] }}</p>
                    <h1>{{ $service['title'] }}</h1>
                    <p class="page-hero__lead">{{ $service['lead'] }}</p>

                    <div class="page-hero__actions">
                        @if ($isEmergency)
                            <a href="{{ $contact['phone_href'] }}" class="btn-rs btn-rs--emergency btn-rs--lg">
                                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                                Telepon {{ $contact['phone'] }}
                            </a>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($contact['maps_query']) }}"
                               target="_blank" rel="noopener" class="btn-rs btn-rs--glass btn-rs--lg">
                                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                Petunjuk arah
                                <span class="visually-hidden">(tab baru)</span>
                            </a>
                        @else
                            <a href="{{ $registration['url'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--ehealth btn-rs--lg">
                                <img src="{{ asset('images/partners/logo-pemkot-surabaya.png') }}" class="btn-rs__logo" width="125" height="158" alt="">
                                Daftar Online
                                <span class="visually-hidden">(tab baru)</span>
                            </a>
                            <a href="{{ route('informasi.jadwal-dokter') }}" class="btn-rs btn-rs--glass btn-rs--lg">
                                <i class="bi bi-calendar-week" aria-hidden="true"></i>
                                Jadwal Dokter
                            </a>
                        @endif
                    </div>
                </div>

                <aside class="page-hero__panel" aria-label="Info singkat {{ $service['title'] }}">
                    <h2>Info singkat</h2>
                    <dl>
                        @foreach ($service['info'] as $item)
                            <div class="page-hero__row">
                                <i class="bi bi-{{ $item['icon'] }}" aria-hidden="true"></i>
                                <div>
                                    <dt>{{ $item['label'] }}</dt>
                                    <dd>{{ $item['value'] }}</dd>
                                </div>
                            </div>
                        @endforeach
                    </dl>
                </aside>
            </div>
        </div>
    </header>

    {{-- ===================================================== Kapan ke IGD (khusus IGD) --}}
    @isset($service['when'])
        <section class="svc-alert" aria-labelledby="svc-when-title">
            <div class="container">
                <div class="svc-alert__card">
                    <div class="svc-alert__head">
                        <span class="icon-tile icon-tile--lg icon-tile--danger" aria-hidden="true"><i class="bi bi-exclamation-octagon"></i></span>
                        <div>
                            <h2 id="svc-when-title">Segera ke IGD bila mengalami</h2>
                            <p>Jangan menunggu jam klinik buka. Hubungi rumah sakit atau langsung datang ke IGD.</p>
                        </div>
                    </div>
                    <ul class="svc-alert__list">
                        @foreach ($service['when'] as $sign)
                            <li><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>{{ $sign }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>
    @endisset

    {{-- ===================================================== Tentang layanan --}}
    <section class="section section--tight svc-intro" aria-labelledby="svc-about-title">
        <div class="container">
            <div class="row gy-5 gx-lg-8">
                <div class="col-lg-5">
                    <span class="eyebrow">Tentang layanan</span>
                    <h2 id="svc-about-title" class="svc-intro__title">{{ $service['summary'] }}</h2>
                </div>

                <div class="col-lg-7">
                    <div class="svc-intro__body">
                        @foreach ($service['about'] as $paragraph)
                            <p @class(['lead-rs' => $loop->first])>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <aside class="svc-ask" aria-labelledby="svc-info-title">
                        <span class="svc-ask__icon" aria-hidden="true"><i class="bi bi-headset"></i></span>
                        <div class="svc-ask__text">
                            <h3 id="svc-info-title">Ada pertanyaan tentang layanan ini?</h3>
                            <p>Petugas info layanan siap membantu pada jam kerja.</p>
                        </div>
                        <div class="svc-ask__actions">
                            <a href="{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--whatsapp">
                                <i class="bi bi-whatsapp" aria-hidden="true"></i>
                                WhatsApp
                                <span class="visually-hidden">{{ $contact['whatsapp'] }} (tab baru)</span>
                            </a>
                            <a href="{{ $contact['phone_href'] }}" class="btn-rs btn-rs--line">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                {{ $contact['phone'] }}
                            </a>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== Keunggulan --}}
    <section class="section section--tight svc-points" aria-labelledby="svc-highlights-title">
        <div class="container">
            <x-section-heading eyebrow="Keunggulan" title="Mengapa memilih layanan kami" id="svc-highlights-title" />

            <ul class="svc-points__grid">
                @foreach ($service['highlights'] as $item)
                    <li class="svc-point">
                        <span class="svc-point__num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="svc-index__icon" aria-hidden="true"><i class="bi bi-{{ $item['icon'] }}"></i></span>
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===================================================== Unit / jenis pemeriksaan --}}
    @isset($service['units'])
        <section class="section section--tight svc-units" aria-labelledby="svc-units-title">
            <div class="container">
                <x-section-heading eyebrow="Cakupan layanan" title="Unit & jenis pelayanan" id="svc-units-title" />

                <ul class="svc-index">
                    @foreach ($service['units'] as $unit)
                        <li>
                            @isset($unit['slug'])
                                <a href="{{ route('pelayanan.show', $unit['slug']) }}" class="svc-index__item">
                            @else
                                <div class="svc-index__item">
                            @endisset
                                <span class="svc-index__num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="svc-index__icon" aria-hidden="true"><i class="bi bi-{{ $unit['icon'] }}"></i></span>
                                <span class="svc-index__body">
                                    <span class="svc-index__title">{{ $unit['name'] }}</span>
                                    <span class="svc-index__text">{{ $unit['text'] }}</span>
                                </span>
                            @isset($unit['slug'])
                                    <i class="bi bi-arrow-up-right svc-index__arrow" aria-hidden="true"></i>
                                </a>
                            @else
                                </div>
                            @endisset
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endisset

    {{-- ===================================================== Daftar klinik (rawat jalan & spesialis) --}}
    @if ($floors)
        <section class="section section--tight svc-clinics" aria-labelledby="svc-clinics-title">
            <div class="container">
                <x-section-heading eyebrow="Klinik" title="Klinik yang tersedia" id="svc-clinics-title" align="split">
                    {{ collect($floors)->sum(fn ($f) => count($f['clinics'])) }} klinik di gedung utama. Pilih klinik untuk melihat dokter dan jam praktiknya.
                    <x-slot:action>
                        <a href="{{ route('informasi.jadwal-dokter') }}" class="link-arrow">
                            Lihat jadwal lengkap <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </x-slot:action>
                </x-section-heading>

                @foreach ($floors as $floor)
                    <div class="svc-floor">
                        <h3 class="svc-floor__title">
                            <i class="bi bi-building" aria-hidden="true"></i>
                            {{ $floor['label'] }}
                            <span>{{ count($floor['clinics']) }} klinik</span>
                        </h3>
                        <ul class="svc-clinic-grid">
                            @foreach ($floor['clinics'] as $clinic)
                                <li>
                                    <a href="{{ route('informasi.jadwal-dokter') }}#klinik-{{ $clinic['slug'] }}" class="svc-clinic">
                                        <span class="icon-tile icon-tile--sm" aria-hidden="true"><i class="bi bi-{{ $clinic['icon'] }}"></i></span>
                                        <span class="svc-clinic__text">
                                            <strong>{{ $clinic['name'] }}</strong>
                                            <small>
                                                @if (count($clinic['doctors']))
                                                    {{ count($clinic['doctors']) }} dokter
                                                @else
                                                    {{ $clinic['specialty'] }}
                                                @endif
                                                @if ($clinic['has_afternoon']) · ada sesi sore @endif
                                            </small>
                                        </span>
                                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ===================================================== Alur pelayanan --}}
    <section class="section section--tinted svc-steps" aria-labelledby="svc-steps-title">
        <div class="container">
            <x-section-heading eyebrow="Alur pelayanan" title="Langkah demi langkah" id="svc-steps-title" align="center">
                Gambaran proses yang akan Anda jalani agar kunjungan lebih tenang dan terencana.
            </x-section-heading>

            <ol class="svc-steps__list" style="--steps: {{ count($service['steps']) }}">
                @foreach ($service['steps'] as $step)
                    <li class="svc-step">
                        <span class="svc-step__num" aria-hidden="true">{{ $loop->iteration }}</span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ===================================================== Fasilitas & persiapan --}}
    <section class="section section--tight svc-prep svc-featured" aria-label="Fasilitas dan persiapan">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-md-6">
                    <article class="svc-panel">
                        <h2><span class="icon-tile icon-tile--sm" aria-hidden="true"><i class="bi bi-building-check"></i></span> Fasilitas</h2>
                        <ul class="svc-checklist">
                            @foreach ($service['facilities'] as $facility)
                                <li><i class="bi bi-check-lg" aria-hidden="true"></i>{{ $facility }}</li>
                            @endforeach
                        </ul>
                    </article>
                </div>
                <div class="col-md-6">
                    <article class="svc-panel">
                        <h2><span class="icon-tile icon-tile--sm icon-tile--yellow" aria-hidden="true"><i class="bi bi-bag-check"></i></span> Yang perlu dibawa</h2>
                        <ul class="svc-checklist">
                            @foreach ($service['bring'] as $item)
                                <li><i class="bi bi-check-lg" aria-hidden="true"></i>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== FAQ --}}
    @if (! empty($service['faqs']))
        <section class="section section--tight svc-faq" aria-labelledby="svc-faq-title">
            <div class="container">
                <div class="row gy-5 gx-lg-8">
                    <div class="col-lg-4">
                        <span class="eyebrow">Tanya jawab</span>
                        <h2 id="svc-faq-title">Pertanyaan yang sering diajukan</h2>
                        <p class="text-muted-rs">Belum menemukan jawaban? Tanyakan langsung kepada petugas info layanan kami.</p>
                        <a href="{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener" class="link-arrow">
                            Tanya via WhatsApp <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            <span class="visually-hidden">(tab baru)</span>
                        </a>
                    </div>
                    <div class="col-lg-8">
                        <div class="svc-faq__list">
                            @foreach ($service['faqs'] as $faq)
                                <details class="svc-faq__item" @if ($loop->first) open @endif>
                                    <summary>
                                        {{ $faq['q'] }}
                                        <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                    </summary>
                                    <p>{{ $faq['a'] }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ===================================================== Layanan terkait --}}
    @if ($related)
        <section class="section section--tight svc-related" aria-labelledby="svc-related-title">
            <div class="container">
                <x-section-heading eyebrow="Pelayanan lain" title="Layanan terkait" id="svc-related-title" align="split">
                    <x-slot:action>
                        <a href="{{ route('pelayanan.index') }}" class="link-arrow">
                            Semua pelayanan <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </x-slot:action>
                </x-section-heading>

                <ul class="svc-index svc-index--trio">
                    @foreach ($related as $key => $item)
                        <li>
                            <a href="{{ route('pelayanan.show', $key) }}" class="svc-index__item">
                                <span class="svc-index__icon" aria-hidden="true"><i class="bi bi-{{ $item['icon'] }}"></i></span>
                                <span class="svc-index__body">
                                    <span class="svc-index__title">{{ $item['title'] }}</span>
                                    <span class="svc-index__text">{{ $item['summary'] }}</span>
                                </span>
                                <i class="bi bi-arrow-up-right svc-index__arrow" aria-hidden="true"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ===================================================== CTA --}}
    @include('pages.pelayanan.partials.cta')

@endsection
