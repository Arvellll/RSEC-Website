@php
    $contact = $hospital['contact'];
    $mapsQuery = urlencode($contact['maps_query']);
@endphp

<section class="section section--tinted contact" id="kontak" aria-labelledby="contact-title">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-5">
                <div class="contact__card">
                    <span class="eyebrow">Lokasi &amp; Kontak</span>
                    <h2 id="contact-title">Kunjungi dan hubungi kami</h2>
                    <p>Hubungi kanal resmi berikut untuk informasi pelayanan.</p>

                    <ul class="contact__list">
                        <li>
                            <span class="icon-tile icon-tile--sm" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                            <div>
                                <span class="label">Alamat</span>
                                <span class="value">{{ $contact['address'] }}, {{ $contact['city'] }}, {{ $contact['province'] }}</span>
                            </div>
                        </li>
                        <li>
                            <span class="icon-tile icon-tile--sm icon-tile--danger" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                            <div>
                                <span class="label">Telepon &amp; IGD 24 jam</span>
                                <span class="value"><a href="{{ $contact['phone_href'] }}">{{ $contact['phone'] }}</a></span>
                            </div>
                        </li>
                        <li>
                            <span class="icon-tile icon-tile--sm" aria-hidden="true"><i class="bi bi-whatsapp"></i></span>
                            <div>
                                <span class="label">WhatsApp info layanan</span>
                                <span class="value">
                                    <a href="{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener">
                                        {{ $contact['whatsapp'] }}<span class="visually-hidden"> (tab baru)</span>
                                    </a>
                                </span>
                            </div>
                        </li>
                        <li>
                            <span class="icon-tile icon-tile--sm" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                            <div>
                                <span class="label">Email</span>
                                <span class="value"><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></span>
                            </div>
                        </li>
                        <li>
                            <span class="icon-tile icon-tile--sm" aria-hidden="true"><i class="bi bi-clock"></i></span>
                            <div>
                                <span class="label">Jam operasional</span>
                                <span class="value">{{ $hospital['hours']['emergency'] }}</span>
                                <small>Rawat jalan: {{ $hospital['hours']['outpatient'][0]['days'] }} {{ $hospital['hours']['outpatient'][0]['time'] }}, {{ $hospital['hours']['outpatient'][1]['days'] }} {{ $hospital['hours']['outpatient'][1]['time'] }}</small>
                            </div>
                        </li>
                    </ul>

                    <div class="contact__actions">
                        <a href="https://www.google.com/maps/search/?api=1&amp;query={{ $mapsQuery }}"
                           target="_blank" rel="noopener" class="btn-rs btn-rs--primary">
                            <i class="bi bi-sign-turn-right" aria-hidden="true"></i>
                            Petunjuk arah
                            <span class="visually-hidden">(Google Maps, tab baru)</span>
                        </a>
                        <a href="{{ route('informasi.pengaduan') }}" class="btn-rs btn-rs--outline">
                            Kirim pengaduan
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact__map">
                    {{-- Tampil bila peta belum/gagal dimuat; tertutup iframe saat peta tampil --}}
                    <div class="contact__map-fallback">
                        <i class="bi bi-map" aria-hidden="true"></i>
                        <p>{{ $contact['address'] }}, {{ $contact['city'] }}</p>
                        <a href="https://www.google.com/maps/search/?api=1&amp;query={{ $mapsQuery }}" target="_blank" rel="noopener">
                            Buka di Google Maps<span class="visually-hidden"> (tab baru)</span>
                        </a>
                    </div>
                    <iframe src="https://www.google.com/maps?q={{ $mapsQuery }}&amp;output=embed"
                            title="Peta lokasi {{ $hospital['name'] }}"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
