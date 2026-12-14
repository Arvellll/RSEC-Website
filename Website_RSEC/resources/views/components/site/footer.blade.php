@props(['navigation'])
@php
    $hospital = config('hospital');
    $contact = $hospital['contact'];
    $groups = collect($navigation)->filter(fn ($item) => $item['children'])->values();
@endphp

<footer class="site-footer">
    {{-- Informasi darurat selalu tersedia di setiap halaman --}}
    <div class="site-footer__emergency">
        <div class="container site-footer__emergency-inner">
            <div class="site-footer__emergency-text">
                <span class="icon-tile icon-tile--lg icon-tile--inverse" aria-hidden="true">
                    <i class="bi bi-heart-pulse-fill"></i>
                </span>
                <div>
                    <h2>Dalam kondisi darurat?</h2>
                    <p>Datang langsung ke IGD kami. IGD &amp; ambulans siaga setiap hari, 24 jam.</p>
                </div>
            </div>
            <a href="{{ $contact['phone_href'] }}" class="btn-rs btn-rs--light btn-rs--lg">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                Hubungi {{ $contact['phone'] }}
            </a>
        </div>
    </div>

    <div class="container site-footer__main">
        <div class="row gy-5">
            <div class="col-lg-4">
                <div class="site-footer__brand">
                    <img src="{{ asset('images/brand/logo-rsec.webp') }}" width="114" height="160" alt="" loading="lazy">
                    <div>
                        <strong>{{ $hospital['name'] }}</strong>
                        <span>Rumah Sakit Umum Daerah · {{ $hospital['owner'] }}</span>
                    </div>
                </div>
                <p class="site-footer__about">{{ $hospital['tagline'] }}.</p>

                <ul class="site-footer__contact mb-5">
                    <li>
                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                        <span>{{ $contact['address'] }}, {{ $contact['city'] }}, {{ $contact['province'] }}</span>
                    </li>
                    <li>
                        <i class="bi bi-telephone" aria-hidden="true"></i>
                        <a href="{{ $contact['phone_href'] }}">{{ $contact['phone'] }}</a>
                    </li>
                    <li>
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>
                    </li>
                </ul>

                <div class="site-footer__social">
                    @foreach ($hospital['social'] as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener"
                           aria-label="{{ $social['label'] }} RSUD Eka Candrarini (tab baru)">
                            <i class="bi bi-{{ $social['icon'] }}" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            @foreach ($groups as $group)
                <nav class="col-6 col-md-3 col-lg-2" aria-label="{{ $group['label'] }}">
                    <h2 class="site-footer__title">{{ $group['label'] }}</h2>
                    <ul class="site-footer__links">
                        @foreach ($group['children'] as $child)
                            <li><a href="{{ $child['url'] }}">{{ $child['label'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach

            <div class="col-6 col-md-3 col-lg-2">
                <h2 class="site-footer__title">Layanan Online</h2>
                <ul class="site-footer__links">
                    @foreach ($hospital['external'] as $link)
                        <li>
                            <a href="{{ $link['url'] }}" target="_blank" rel="noopener">
                                {{ $link['label'] }} <span class="visually-hidden">(tab baru)</span>
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener">
                            WhatsApp Info Layanan <span class="visually-hidden">(tab baru)</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="site-footer__bottom">
        <div class="container site-footer__bottom-inner">
            <p>&copy; {{ now()->year }} {{ $hospital['name'] }} · {{ $hospital['owner'] }}</p>
            <ul>
                <li><a href="{{ route('kontak') }}">Kontak</a></li>
                <li><a href="{{ route('informasi.pengaduan') }}">Pengaduan</a></li>
                <li><a href="{{ route('informasi.faq') }}">FAQ</a></li>
            </ul>
        </div>
    </div>
</footer>
