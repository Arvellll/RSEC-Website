@props(['navigation'])
@php($registration = config('hospital.external.registration'))

<header class="site-navbar" data-site-navbar>
    <div class="container site-navbar__inner">
        <a href="{{ route('home') }}" class="site-navbar__brand">
            <img src="{{ asset('images/brand/logo-rsec.webp') }}"
                 srcset="{{ asset('images/brand/logo-rsec.webp') }} 1x, {{ asset('images/brand/logo-rsec@2x.webp') }} 2x"
                 width="114" height="160"
                 alt="">
            <span class="site-navbar__brand-text">
                <strong>RSUD Eka Candrarini</strong>
                <span>Kota Surabaya</span>
            </span>
        </a>

        {{-- Menu desktop (≥ 1200px) --}}
        <nav aria-label="Navigasi utama">
            <ul class="site-navbar__menu">
                @foreach ($navigation as $item)
                    @if ($item['children'])
                        <li class="dropdown">
                            <button type="button"
                                    @class(['site-navbar__link', 'dropdown-toggle', 'is-active' => $item['active']])
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                {{ $item['label'] }}
                                <i class="bi bi-chevron-down" aria-hidden="true"></i>
                            </button>
                            <ul class="dropdown-menu">
                                @foreach ($item['children'] as $child)
                                    <li>
                                        <a href="{{ $child['url'] }}"
                                           @class(['dropdown-item', 'active' => $child['active']])
                                           @if ($child['active']) aria-current="page" @endif>
                                            {{ $child['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li>
                            <a href="{{ $item['url'] }}"
                               @class(['site-navbar__link', 'is-active' => $item['active']])
                               @if ($item['active']) aria-current="page" @endif>
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>

        <div class="site-navbar__actions">
            

            <a href="{{ $registration['url'] }}" target="_blank" rel="noopener"
               class="btn-rs btn-rs--outline site-navbar__ehealth"
               aria-label="Daftar online melalui eHealth (tab baru)">
                <img src="{{ asset('images/partners/logo-pemkot-surabaya.png') }}"
                     class="site-navbar__ehealth-logo" width="125" height="158" alt="">
                <span class="site-navbar__ehealth-text">
                    <small>Daftar Online</small>
                    <strong>eHealth Surabaya</strong>
                </span>
                {{-- <i class="bi bi-box-arrow-up-right site-navbar__ehealth-ext" aria-hidden="true"></i> --}}
            </a>

            <a href="{{ route('informasi.jadwal-dokter') }}" class="btn-rs btn-rs--primary site-navbar__cta">
                <i class="bi bi-calendar2-week" aria-hidden="true"></i>
                <span class="site-navbar__cta-label">Jadwal Dokter</span>
            </a>

            <button type="button" class="site-navbar__search" x-data @click="$store.search.show($el)"
                    aria-haspopup="dialog" aria-label="Cari dokter, klinik, atau layanan">
                <i class="bi bi-search" aria-hidden="true"></i>
            </button>

            <button type="button"
                    class="site-navbar__toggler"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#mobileMenu"
                    aria-controls="mobileMenu"
                    aria-label="Buka menu navigasi">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>
