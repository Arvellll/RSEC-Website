@extends('layouts.app')

@section('title', 'Kontak')
@section('meta_description', "Alamat, telepon, WhatsApp, email, jam layanan, dan peta lokasi {$hospital['name']}, {$contact['city']}.")

@section('content')

    <x-page-hero eyebrow="Hubungi kami" title="Kontak"
                 lead="Kanal resmi {{ $hospital['name'] }} untuk informasi pelayanan, pendaftaran, dan keadaan darurat."
                 :crumbs="['Kontak' => null]"
                 image="images/hero/gedung.jpg" icon="geo-alt">
        <div class="page-hero__actions">
            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="btn-rs btn-rs--glass btn-rs--lg">
                <i class="bi bi-sign-turn-right" aria-hidden="true"></i> Petunjuk arah
                <span class="visually-hidden">(Google Maps, tab baru)</span>
            </a>
        </div>
        <x-slot:panel label="Keadaan darurat">
            <h2>Gawat darurat?</h2>
            <p class="contact-hero__text">IGD dan ambulans siap 24 jam setiap hari, termasuk hari libur.</p>
            <a href="{{ $contact['phone_href'] }}" class="btn-rs btn-rs--emergency btn-rs--block">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i> {{ $contact['phone'] }}
            </a>
        </x-slot:panel>
    </x-page-hero>

    {{-- ===================================================== Kanal resmi --}}
    <section class="section section--tight" aria-labelledby="channels-title">
        <div class="container">
            <x-section-heading eyebrow="Kanal resmi" title="Pilih cara menghubungi kami" id="channels-title" align="split">
                Gunakan hanya nomor dan akun resmi di bawah ini. Rumah sakit tidak pernah meminta transfer biaya melalui nomor pribadi.
            </x-section-heading>

            <ul class="contact-channels">
                @foreach ($channels as $channel)
                    <li class="card-rs card-rs--interactive contact-channel">
                        <span class="icon-tile contact-channel__icon contact-channel__icon--{{ $channel['tone'] }}" aria-hidden="true">
                            <i class="bi bi-{{ $channel['icon'] }}"></i>
                        </span>
                        <span class="contact-channel__label">{{ $channel['label'] }}</span>
                        <a href="{{ $channel['href'] }}" class="contact-channel__value stretched-link"
                           @if (! empty($channel['external'])) target="_blank" rel="noopener" @endif>
                            {{ $channel['value'] }}
                            @if (! empty($channel['external']))<span class="visually-hidden">(tab baru)</span>@endif
                        </a>
                        <span class="contact-channel__note">{{ $channel['note'] }}</span>
                        <span class="contact-channel__action" aria-hidden="true">
                            {{ $channel['action'] }} <i class="bi bi-arrow-right"></i>
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===================================================== Lokasi & jam --}}
    <section class="section section--tinted" aria-labelledby="location-title">
        <div class="container">
            <div class="contact-location">
                <div class="contact-location__info">
                    <span class="eyebrow">Lokasi</span>
                    <h2 id="location-title">Kunjungi kami</h2>

                    <address class="contact-location__address">
                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                        <span>
                            <strong>{{ $hospital['name'] }}</strong><br>
                            {{ $contact['address'] }},<br>
                            {{ $contact['city'] }}, {{ $contact['province'] }}
                        </span>
                    </address>

                    <h3 class="contact-location__subtitle">Jam layanan</h3>
                    <dl class="contact-hours">
                        <div class="contact-hours__row contact-hours__row--emergency">
                            <dt><i class="bi bi-heart-pulse" aria-hidden="true"></i> IGD &amp; Ambulans</dt>
                            <dd>24 jam</dd>
                        </div>
                        @foreach ($hospital['hours']['outpatient'] as $row)
                            <div class="contact-hours__row">
                                <dt>Rawat jalan · {{ $row['days'] }}</dt>
                                <dd @class(['is-closed' => $row['time'] === 'Tutup'])>{{ $row['time'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <p class="contact-location__note">{{ $hospital['hours']['outpatient_note'] }}</p>

                    <div class="contact-location__actions">
                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="btn-rs btn-rs--primary">
                            <i class="bi bi-sign-turn-right" aria-hidden="true"></i> Petunjuk arah
                            <span class="visually-hidden">(Google Maps, tab baru)</span>
                        </a>
                        <a href="{{ route('informasi.jadwal-dokter') }}" class="btn-rs btn-rs--line">Jadwal dokter</a>
                    </div>
                </div>

                <x-map-embed :query="$contact['maps_query']" :title="'Peta lokasi '.$hospital['name']"
                             :address="$contact['address'].', '.$contact['city']" fill />
            </div>
        </div>
    </section>

    {{-- ===================================================== Keperluan lain --}}
    <section class="section section--tight" aria-labelledby="shortcuts-title">
        <div class="container">
            <x-section-heading eyebrow="Keperluan lain" title="Mungkin Anda mencari" id="shortcuts-title" />

            <ul class="contact-shortcuts">
                @foreach ($shortcuts as $item)
                    <li>
                        <a href="{{ $item['url'] }}" class="contact-shortcut"
                           @if (! empty($item['external'])) target="_blank" rel="noopener" @endif>
                            <span class="icon-tile icon-tile--rose" aria-hidden="true"><i class="bi bi-{{ $item['icon'] }}"></i></span>
                            <span class="contact-shortcut__body">
                                <span class="contact-shortcut__title">{{ $item['title'] }}</span>
                                <span class="contact-shortcut__text">{{ $item['text'] }}</span>
                            </span>
                            <i class="bi {{ empty($item['external']) ? 'bi-arrow-right' : 'bi-arrow-up-right' }} contact-shortcut__arrow" aria-hidden="true"></i>
                            @if (! empty($item['external']))<span class="visually-hidden">(tab baru)</span>@endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

@endsection
