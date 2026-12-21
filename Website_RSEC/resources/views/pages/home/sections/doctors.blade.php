{{--
    Dokter & jadwal: judul di kiri, kartu dokter dapat digeser (carousel
    scroll-snap) di kanan. Tombol panah hanya pelengkap; kartu tetap bisa
    digeser dengan sentuhan, trackpad, atau tombol Tab.
--}}
<section class="section section--tinted doctors" aria-labelledby="doctors-title"
         x-data="{
            prev() { this.$refs.track.scrollBy({ left: -this.step(), behavior: 'smooth' }) },
            next() { this.$refs.track.scrollBy({ left: this.step(), behavior: 'smooth' }) },
            step() { const card = this.$refs.track.querySelector('li'); return card ? card.offsetWidth + 24 : 320 },
         }">
    <div class="container">
        <div class="row gy-6 gx-lg-7">
            <div class="col-lg-4">
                <div class="doctors__intro">
                    <span class="eyebrow">Dokter &amp; Jadwal</span>
                    <h2 id="doctors-title">Temukan dokter dan jadwal praktik</h2>
                    <hr class="doctors__rule">
                    <p>
                        Didukung {{ $hospital['stats'][2]['value'] }} dokter spesialis. Cari dokter berdasarkan
                        spesialisasi dan hari praktik sebelum berkunjung.
                    </p>

                    <div class="hours-box">
                        <h3><i class="bi bi-clock" aria-hidden="true"></i> Jam pelayanan rawat jalan</h3>
                        <dl>
                            @foreach ($hospital['hours']['outpatient'] as $row)
                                <div>
                                    <dt>{{ $row['days'] }}</dt>
                                    <dd>{{ $row['time'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                        <p>{{ $hospital['hours']['outpatient_note'] }}</p>
                    </div>

                    <div class="doctors__actions">
                        <a href="{{ route('informasi.jadwal-dokter') }}" class="btn-rs btn-rs--primary btn-rs--lg">
                            Lihat Jadwal Lengkap
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                @if (collect($doctors)->contains('is_demo', true))
                    <x-demo-notice>
                        Nama dan jadwal dokter di bawah ini adalah <strong>contoh tata letak (DEMO)</strong>,
                        bukan jadwal resmi. Data asli akan dikelola melalui dashboard admin.
                    </x-demo-notice>
                @endif

                <ul class="doctors__track" x-ref="track" aria-label="Dokter unggulan">
                    @foreach ($doctors as $doctor)
                        <li>
                            <x-doctor-card :doctor="$doctor" />
                        </li>
                    @endforeach
                </ul>

                <div class="doctors__nav">
                    <button type="button" class="carousel-btn" @click="prev()" aria-label="Dokter sebelumnya">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <a href="{{ route('dokter.index') }}" class="link-arrow">
                        Semua dokter <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    <button type="button" class="carousel-btn" @click="next()" aria-label="Dokter berikutnya">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
