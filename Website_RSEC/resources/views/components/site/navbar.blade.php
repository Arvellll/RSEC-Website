@props(['navigation'])
@php($contact = config('hospital.contact'))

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
            <a href="{{ $contact['phone_href'] }}"
               class="btn-rs btn-rs--emergency-outline site-navbar__emergency"
               aria-label="IGD 24 Jam, telepon {{ $contact['phone'] }}">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                <span class="btn-rs__text">IGD 24 Jam</span>
            </a>

            <a href="{{ route('informasi.jadwal-dokter') }}" class="btn-rs btn-rs--primary site-navbar__cta">
                <i class="bi bi-calendar2-week" aria-hidden="true"></i>
                Jadwal Dokter
            </a>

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
