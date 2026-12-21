@props(['navigation'])
@php
    $contact = config('hospital.contact');
    $registration = config('hospital.external.registration');
@endphp

<div class="offcanvas offcanvas-end mobile-menu" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuTitle">
    <div class="offcanvas-header">
        <h2 class="visually-hidden" id="mobileMenuTitle">Menu navigasi</h2>
        <a href="{{ route('home') }}" class="site-navbar__brand">
            <img src="{{ asset('images/brand/logo-rsec.webp') }}" width="114" height="160" alt="">
            <span class="site-navbar__brand-text">
                <strong>RSUD Eka Candrarini</strong>
                <span>Kota Surabaya</span>
            </span>
        </a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
    </div>

    <div class="offcanvas-body">
        <nav aria-label="Navigasi utama (mobile)">
            <ul class="mobile-menu__nav">
                @foreach ($navigation as $index => $item)
                    <li>
                        @if ($item['children'])
                            <button type="button"
                                    @class(['mobile-menu__link', 'is-active' => $item['active']])
                                    data-bs-toggle="collapse"
                                    data-bs-target="#mobileSub{{ $index }}"
                                    aria-expanded="{{ $item['active'] ? 'true' : 'false' }}"
                                    aria-controls="mobileSub{{ $index }}">
                                {{ $item['label'] }}
                                <i class="bi bi-chevron-down" aria-hidden="true"></i>
                            </button>
                            <ul @class(['collapse', 'mobile-menu__sub', 'show' => $item['active']]) id="mobileSub{{ $index }}">
                                @foreach ($item['children'] as $child)
                                    <li>
                                        <a href="{{ $child['url'] }}"
                                           @class(['is-active' => $child['active']])
                                           @if ($child['active']) aria-current="page" @endif>
                                            {{ $child['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <a href="{{ $item['url'] }}"
                               @class(['mobile-menu__link', 'is-active' => $item['active']])
                               @if ($item['active']) aria-current="page" @endif>
                                {{ $item['label'] }}
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="mobile-menu__actions">
            <a href="{{ route('informasi.jadwal-dokter') }}" class="btn-rs btn-rs--primary btn-rs--block">
                <i class="bi bi-calendar2-week" aria-hidden="true"></i>
                Jadwal Dokter
            </a>
            <a href="{{ $registration['url'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--ehealth btn-rs--block">
                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                Daftar Online (eHealth)
                <span class="visually-hidden">(tab baru)</span>
            </a>
            <a href="{{ $contact['phone_href'] }}" class="btn-rs btn-rs--emergency btn-rs--block">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                IGD 24 Jam · {{ $contact['phone'] }}
            </a>
        </div>

        <div>
            <p class="mobile-menu__group-title">Tampilan</p>
            <x-a11y-controls variant="light" />
        </div>

        <div>
            <p class="mobile-menu__group-title">Kontak</p>
            <ul class="mobile-menu__contact">
                <li><i class="bi bi-geo-alt" aria-hidden="true"></i><span>{{ $contact['address'] }}, {{ $contact['city'] }}</span></li>
                <li><i class="bi bi-whatsapp" aria-hidden="true"></i><a href="{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener">{{ $contact['whatsapp'] }} <span class="visually-hidden">(WhatsApp, tab baru)</span></a></li>
                <li><i class="bi bi-envelope" aria-hidden="true"></i><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></li>
            </ul>
        </div>
    </div>
</div>
