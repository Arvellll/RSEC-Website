<section class="hero" aria-labelledby="hero-title">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <p class="hero__eyebrow">
                    <span class="dot" aria-hidden="true"><i class="bi bi-hospital"></i></span>
                    RSUD Kelas {{ $hospital['class'] }} · {{ $hospital['owner'] }}
                </p>

                <h1 id="hero-title">
                    Pelayanan kesehatan <em>ibu, anak, dan keluarga</em> yang bermutu.
                </h1>

                <p class="hero__lead">
                    {{ $hospital['name'] }} melayani warga Surabaya dengan
                    {{ $hospital['stats'][1]['value'] }} klinik rawat jalan, layanan unggulan
                    ibu dan anak, serta IGD yang siaga 24 jam.
                </p>

                <div class="hero__actions">
                    <a href="{{ route('informasi.jadwal-dokter') }}" class="btn-rs btn-rs--primary btn-rs--lg">
                        Lihat Jadwal Dokter
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="#layanan" class="btn-rs btn-rs--outline btn-rs--lg">
                        Jelajahi Layanan
                    </a>
                </div>

                <ul class="hero__facts">
                    <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> IGD &amp; ambulans 24 jam</li>
                    <li>
                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                        <span>
                            Daftar online via
                            <a href="{{ $hospital['external']['registration']['url'] }}" target="_blank" rel="noopener">
                                eHealth Surabaya<span class="visually-hidden"> (tab baru)</span>
                            </a>
                        </span>
                    </li>
                </ul>
            </div>

            <div class="col-lg-6">
                <div class="hero__visual">
                    <x-photo src="images/gedung-rsec.jpg"
                             alt="Gedung RSUD Eka Candrarini"
                             label="Foto gedung atau area pelayanan RSUD"
                             icon="building"
                             sizes="(min-width: 992px) 50vw, 100vw"
                             eager />

                    <div class="hero__chip">
                        <span class="icon-tile icon-tile--sm" aria-hidden="true"><i class="bi bi-phone"></i></span>
                        <div>
                            <strong>Pendaftaran online</strong>
                            Melalui eHealth Surabaya
                        </div>
                    </div>

                    <div class="hero__emergency">
                        <span class="icon-tile icon-tile--danger" aria-hidden="true">
                            <i class="bi bi-truck-front-fill"></i>
                        </span>
                        <div>
                            <strong>IGD &amp; Ambulans 24 Jam</strong>
                            <p>Setiap hari, termasuk hari libur</p>
                            <a href="{{ $hospital['contact']['phone_href'] }}">{{ $hospital['contact']['phone'] }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
