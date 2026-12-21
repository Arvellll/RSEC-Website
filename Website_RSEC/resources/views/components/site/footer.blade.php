@props(['navigation' => []])
@php
    $hospital = config('hospital');
    $contact = $hospital['contact'];
    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($contact['maps_query']);

    // Tautan ringkas — menu lengkap tetap ada di navbar
    $links = [
        ['label' => 'Tentang Kami', 'url' => route('profil.tentang')],
        ['label' => 'Pelayanan', 'url' => route('pelayanan.index')],
        ['label' => 'Jadwal Dokter', 'url' => route('informasi.jadwal-dokter')],
        ['label' => 'Berita', 'url' => route('berita.index')],
        ['label' => 'Kontak', 'url' => route('kontak')],
    ];
@endphp

<footer class="site-footer">
    {{-- Panel kontak: kanal utama, termasuk IGD 24 jam di setiap halaman --}}
    <div class="site-footer__band">
        <div class="container">
            <h2 class="visually-hidden">Kontak {{ $hospital['name'] }}</h2>
            <ul class="site-footer__panel">
                <li class="site-footer__item">
                    <i class="bi bi-envelope" aria-hidden="true"></i>
                    <h3>Email</h3>
                    <a href="mailto:{{ $contact['email'] }}">{!! str_replace('@', '@<wbr>', e($contact['email'])) !!}</a>
                </li>
                <li class="site-footer__item site-footer__item--danger">
                    <i class="bi bi-telephone-inbound" aria-hidden="true"></i>
                    <h3>Telepon &amp; IGD</h3>
                    <p><a href="{{ $contact['phone_href'] }}">{{ $contact['phone'] }}</a> · Siaga 24 jam</p>
                </li>
                <li class="site-footer__item">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                    <h3>WhatsApp</h3>
                    <p>
                        <a href="{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener">
                            {{ $contact['whatsapp'] }}<span class="visually-hidden"> (tab baru)</span>
                        </a>
                        · Info layanan
                    </p>
                </li>
                <li class="site-footer__item">
                    <i class="bi bi-geo-alt" aria-hidden="true"></i>
                    <h3>Kunjungi kami</h3>
                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="btn-rs btn-rs--line">
                        Petunjuk arah
                        <span class="visually-hidden">(Google Maps, tab baru)</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="container site-footer__nav">
        <nav aria-label="Tautan footer">
            <ul class="site-footer__links">
                @foreach ($links as $link)
                    <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="site-footer__social">
            @foreach ($hospital['social'] as $social)
                <a href="{{ $social['url'] }}" target="_blank" rel="noopener"
                   aria-label="{{ $social['label'] }} {{ $hospital['name'] }} (tab baru)">
                    <i class="bi bi-{{ $social['icon'] }}" aria-hidden="true"></i>
                </a>
            @endforeach
        </div>
    </div>

    <div class="site-footer__bottom">
        <div class="container site-footer__bottom-inner">
            <p>&copy; {{ now()->year }} {{ $hospital['name'] }} · {{ $hospital['owner'] }}</p>
            <ul>
                <li><a href="{{ route('informasi.pengaduan') }}">Pengaduan</a></li>
                <li><a href="{{ route('informasi.faq') }}">FAQ</a></li>
                <li>
                    <a href="{{ $hospital['external']['complaint']['url'] }}" target="_blank" rel="noopener">
                        {{ $hospital['external']['complaint']['label'] }}<span class="visually-hidden"> (tab baru)</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</footer>
