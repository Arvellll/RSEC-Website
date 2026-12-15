@php
    $quickLinks = [
        ['title' => 'Jadwal Dokter', 'desc' => 'Cari dokter & jam praktik', 'icon' => 'calendar2-week', 'url' => route('informasi.jadwal-dokter')],
        ['title' => 'Pelayanan Spesialis', 'desc' => '31 klinik rawat jalan', 'icon' => 'clipboard2-pulse', 'url' => route('pelayanan.show', 'spesialis')],
        ['title' => 'Ketersediaan Kamar', 'desc' => 'Info tempat tidur rawat inap', 'icon' => 'hospital', 'url' => route('informasi.ketersediaan-kamar')],
        ['title' => 'IGD 24 Jam', 'desc' => 'Layanan gawat darurat', 'icon' => 'heart-pulse', 'url' => route('pelayanan.show', 'igd'), 'emergency' => true],
        ['title' => 'Pengaduan', 'desc' => 'Saran & keluhan layanan', 'icon' => 'chat-square-text', 'url' => route('informasi.pengaduan')],
        ['title' => 'Kontak', 'desc' => 'Alamat, telepon & email', 'icon' => 'geo-alt', 'url' => route('kontak')],
    ];
@endphp

<section class="quick-access" aria-labelledby="quick-access-title">
    <div class="container">
        <h2 id="quick-access-title" class="visually-hidden">Akses cepat</h2>
        <ul class="quick-access__panel">
            @foreach ($quickLinks as $link)
                @php($emergency = $link['emergency'] ?? false)
                <li>
                    <a  href="{{ $link['url'] }}" @class(['quick-access__item', 'quick-access__item--emergency', 'igd' => $emergency])>
                        <span class="igd" @class(['icon-tile', 'icon-tile--danger' => $emergency]) aria-hidden="true">
                            <i class="bi bi-{{ $link['icon'] }}"></i>
                        </span>
                        <span>
                            <span class="quick-access__title">{{ $link['title'] }}</span>
                            <span class="quick-access__desc">{{ $link['desc'] }}</span>
                        </span>
                        <i class="bi bi-arrow-up-right quick-access__arrow" aria-hidden="true"></i>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
