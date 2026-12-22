@extends('layouts.app')

@section('title', 'Fasilitas Rumah Sakit')
@section('meta_description', "Fasilitas {$hospital['name']}: IGD & ambulans 24 jam, kamar operasi, ICU/NICU/PICU, laboratorium, radiologi, farmasi, bank darah, instalasi gizi, dan fasilitas pendukung pasien.")

@section('content')

    <x-page-hero eyebrow="Pelayanan" title="Fasilitas Rumah Sakit"
                 lead="Sarana medis dan fasilitas pendukung di satu gedung, untuk penanganan yang cepat dan kenyamanan pasien serta keluarga."
                 :crumbs="['Pelayanan' => route('pelayanan.index'), 'Fasilitas Rumah Sakit' => null]"
                 image="images/hero/bangsal.jpg" icon="building-check">
        <div class="page-hero__actions">
            <a href="#fasilitas-medis" class="btn-rs btn-rs--primary btn-rs--lg">Lihat fasilitas</a>
            <a href="{{ route('informasi.ketersediaan-kamar') }}" class="btn-rs btn-rs--glass btn-rs--lg">Ketersediaan kamar</a>
        </div>
        <x-slot:panel label="Fasilitas dalam angka">
            <h2>Dalam angka</h2>
            <dl class="page-hero__stats">
                @if ($beds)<div><dt>Tempat tidur</dt><dd>{{ $beds }}</dd></div>@endif
                @if ($clinics)<div><dt>Klinik rawat jalan</dt><dd>{{ $clinics }}</dd></div>@endif
                <div><dt>Fasilitas medis utama</dt><dd>{{ count($medical) }}</dd></div>
                <div><dt>IGD &amp; ambulans</dt><dd>24<small>jam</small></dd></div>
            </dl>
        </x-slot:panel>
    </x-page-hero>

    {{-- ===================================================== Fasilitas medis --}}
    <section class="section" id="fasilitas-medis" aria-labelledby="facility-medical-title">
        <div class="container">
            <x-section-heading eyebrow="Penunjang medik" title="Fasilitas medis" id="facility-medical-title" align="split">
                Fasilitas penunjang diagnosis dan perawatan yang mendukung seluruh unit pelayanan, termasuk penanganan gawat darurat.
            </x-section-heading>

            <ul class="facility-grid">
                @foreach ($medical as $item)
                    <li @class(['card-rs facility-card', 'card-rs--interactive' => $item['url']])>
                        <span class="icon-tile icon-tile--lg icon-tile--rose" aria-hidden="true"><i class="bi bi-{{ $item['icon'] }}"></i></span>
                        <h3 class="facility-card__title">
                            @if ($item['url'])
                                <a href="{{ $item['url'] }}" class="stretched-link">{{ $item['name'] }}</a>
                            @else
                                {{ $item['name'] }}
                            @endif
                        </h3>
                        <p class="facility-card__text">{{ $item['text'] }}</p>
                        @if ($item['url'])
                            <span class="facility-card__more" aria-hidden="true">Lihat layanan <i class="bi bi-arrow-right"></i></span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===================================================== Fasilitas pendukung --}}
    <section class="section section--tinted section--tight" aria-labelledby="facility-amenities-title">
        <div class="container">
            <x-section-heading eyebrow="Kenyamanan pasien" title="Fasilitas pendukung" id="facility-amenities-title" align="split">
                Fasilitas umum untuk pasien, pendamping, dan pengunjung selama berada di rumah sakit.
            </x-section-heading>

            <ul class="amenity-grid">
                @foreach ($amenities as $item)
                    <li class="amenity">
                        <i class="bi bi-{{ $item['icon'] }}" aria-hidden="true"></i>
                        <span>{{ $item['name'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===================================================== Ajakan --}}
    <section class="section section--tight" aria-labelledby="facility-cta-title">
        <div class="container">
            <div class="faq-cta">
                <span class="icon-tile icon-tile--lg icon-tile--rose" aria-hidden="true"><i class="bi bi-hospital"></i></span>
                <div class="faq-cta__body">
                    <h2 id="facility-cta-title">Rencana rawat inap?</h2>
                    <p>Cek kamar yang tersedia hari ini, atau datang langsung ke {{ $hospital['contact']['address'] }}, {{ $hospital['contact']['city'] }}.</p>
                </div>
                <div class="faq-cta__actions">
                    <a href="{{ route('informasi.ketersediaan-kamar') }}" class="btn-rs btn-rs--primary btn-rs--lg">
                        <i class="bi bi-door-open" aria-hidden="true"></i> Ketersediaan kamar
                    </a>
                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="btn-rs btn-rs--line btn-rs--lg">
                        <i class="bi bi-sign-turn-right" aria-hidden="true"></i> Petunjuk arah
                        <span class="visually-hidden">(Google Maps, tab baru)</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
