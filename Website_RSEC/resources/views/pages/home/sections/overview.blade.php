<section class="section overview" id="tentang" aria-labelledby="overview-title">
    <div class="container">
        <div class="row align-items-center gy-6 gx-lg-8">
            <div class="col-lg-6">
                <div class="overview__media">
                    <x-photo class="photo--main"
                             src="images/pelayanan-rsec2.jpeg"
                             alt="Tampak depan gedung RSUD Eka Candrarini"
                             label="Foto tampak depan gedung"
                             icon="building"
                             sizes="(min-width: 992px) 40vw, 100vw" />

                    <div class="overview__media-secondary">
                        <x-photo src="images/pelayanan-rsec.jpeg"
                                 alt="Petugas RSUD melayani pasien"
                                 label="Foto petugas melayani pasien"
                                 icon="people"
                                 sizes="20vw" />
                    </div>

                    <div class="overview__badge">
                        <strong>Kelas {{ $hospital['class'] }}</strong>
                        <span>Rumah Sakit Umum Daerah<br>{{ $hospital['owner'] }}</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 overview__content">
                <span class="eyebrow">Tentang Kami</span>
                <h2 id="overview-title">Rumah sakit daerah untuk warga Surabaya timur</h2>
                <p class="lead-rs">
                    {{ $hospital['name'] }} adalah rumah sakit umum daerah kelas {{ $hospital['class'] }}
                    milik {{ $hospital['owner'] }} yang berlokasi di Rungkut.
                </p>
                <p>
                    Rumah sakit ini menyediakan {{ $hospital['stats'][1]['value'] }} klinik rawat jalan,
                    IGD 24 jam, dan {{ $hospital['stats'][0]['value'] }} tempat tidur rawat inap,
                    dengan layanan unggulan kesehatan ibu dan anak.
                </p>

                <h3 class="visually-hidden">Nilai dasar RSEC</h3>
                <ul class="overview__values">
                    @foreach ($hospital['values'] as $value)
                        <li>
                            <span class="letter" aria-hidden="true">{{ $value['letter'] }}</span>
                            <span>
                                <strong>{{ $value['name'] }}</strong>
                                <span>{{ $value['text'] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ route('profil.tentang') }}" class="link-arrow">
                    Selengkapnya tentang kami
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>
