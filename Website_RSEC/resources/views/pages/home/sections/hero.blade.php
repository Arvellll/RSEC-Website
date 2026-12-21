{{--
    Hero beranda: setinggi layar, beberapa foto berganti perlahan (crossfade)
    di balik gradasi gelap, judul tipis besar, dan pencarian dokter. Panel
    akses cepat menyembul separuh di bagian bawah layar.

    Foto: public/images/hero/{nama}.jpg (3200px) + versi -960/-1600/-2400 untuk srcset.
    Slideshow berhenti otomatis bila pengguna memilih "kurangi animasi".
--}}
@php
    $slides = [
        ['src' => 'images/hero/gedung.jpg', 'label' => 'Foto gedung rumah sakit', 'position' => 'center 35%'],
        ['src' => 'images/hero/pelayanan.jpg', 'label' => 'Foto pelayanan pasien', 'position' => '70% 40%'],
        ['src' => 'images/hero/bangsal.jpg', 'label' => 'Foto ruang tindakan', 'position' => 'center 45%'],
    ];
@endphp

<section class="hero" aria-labelledby="hero-title"
         x-data="{
            i: 0,
            n: {{ count($slides) }},
            paused: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            timer: null,
            start() {
                clearInterval(this.timer);
                this.timer = setInterval(() => { if (!this.paused && !document.hidden) this.i = (this.i + 1) % this.n }, 6500);
            },
            go(k) { this.i = k; this.start() },
         }"
         x-init="start()"
         :class="{ 'is-paused': paused }">
    <div class="hero__bg" aria-hidden="true">
        @foreach ($slides as $k => $slide)
            <div @class(['hero__slide', 'is-active' => $k === 0])
                 :class="{ 'is-active': i === {{ $k }} }"
                 style="--slide-position: {{ $slide['position'] }}">
                <x-photo :src="$slide['src']"
                         alt=""
                         :label="$slide['label']"
                         icon="building"
                         sizes="100vw"
                         :eager="$k === 0" />
            </div>
        @endforeach
    </div>

    <div class="container">
        <div class="hero__content">
            <p class="hero__welcome">Selamat datang di {{ $hospital['name'] }}</p>

            {{-- Tiap kata dibungkus agar bisa naik satu per satu (lihat base/_motion.scss) --}}
            @php
                $titleParts = [
                    ['Pelayanan kesehatan', false],
                    ['ibu, anak, dan keluarga', true],
                    ['yang bermutu', false],
                ];
                $w = 0;
            @endphp
            <h1 id="hero-title" class="hero__title">
                @foreach ($titleParts as [$text, $accent])
                    @if ($accent)<em>@endif
                    @foreach (explode(' ', $text) as $word)
                        <span class="hero__word"><span style="--w: {{ $w++ }}">{{ $word }}</span></span>
                    @endforeach
                    @if ($accent)</em>@endif
                @endforeach
            </h1>

            <p class="hero__lead">
                Rumah sakit umum daerah {{ $hospital['owner'] }} dengan
                {{ $hospital['stats'][1]['value'] }} klinik rawat jalan, layanan unggulan
                ibu dan anak, serta IGD yang siaga 24 jam.
            </p>

            {{-- Membuka jendela pencarian (dokter, klinik, layanan, berita) --}}
            <button type="button" class="hero__search" @click="$store.search.show($el)" aria-haspopup="dialog">
                <i class="bi bi-search" aria-hidden="true"></i>
                <span class="hero__search-placeholder">Cari dokter, klinik, atau layanan</span>
                <kbd class="hero__search-kbd" aria-hidden="true">Cari</kbd>
            </button>

            <ul class="hero__facts">
                <li>
                    <i class="bi bi-telephone" aria-hidden="true"></i>
                    <span>Darurat 24 jam</span>
                    <a href="{{ $hospital['contact']['phone_href'] }}" class="hero__emergency-link">{{ $hospital['contact']['phone'] }}</a>
                </li>
                <li>
                    <i class="bi bi-phone" aria-hidden="true"></i>
                    <span>Daftar online via</span>
                    <a href="{{ $hospital['external']['registration']['url'] }}" target="_blank" rel="noopener" class="hero__ehealth-link">
                        eHealth Surabaya<span class="visually-hidden"> (tab baru)</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    {{-- Indikator foto + tombol jeda (WCAG 2.2.2: gerakan otomatis bisa dihentikan) --}}
    @if (count($slides) > 1)
        <div class="hero__controls">
            <div class="container hero__controls-inner">
                <div class="hero__dots">
                    @foreach ($slides as $k => $slide)
                        <button type="button"
                                @class(['hero__dot', 'is-active' => $k === 0])
                                :class="{ 'is-active': i === {{ $k }} }"
                                :aria-current="i === {{ $k }} ? 'true' : 'false'"
                                @click="go({{ $k }})">
                            <span class="visually-hidden">Tampilkan foto {{ $k + 1 }}: {{ $slide['label'] }}</span>
                        </button>
                    @endforeach
                </div>
                <button type="button" class="hero__pause" @click="paused = !paused"
                        :aria-label="paused ? 'Putar slideshow foto' : 'Jeda slideshow foto'"
                        aria-label="Jeda slideshow foto">
                    <i class="bi bi-pause-fill" :class="{ 'bi-play-fill': paused, 'bi-pause-fill': !paused }" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    @endif
</section>
