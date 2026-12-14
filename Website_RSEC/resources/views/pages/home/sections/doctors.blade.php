<section class="section section--tinted doctors" aria-labelledby="doctors-title">
    <div class="container">
        <div class="row gy-6 gx-lg-6">
            <div class="col-lg-4">
                <div class="doctors__intro">
                    <span class="eyebrow">Dokter &amp; Jadwal</span>
                    <h2 id="doctors-title">Temukan dokter dan jadwal praktik</h2>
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
                        <a href="{{ route('informasi.jadwal-dokter') }}" class="btn-rs btn-rs--primary">
                            Lihat Jadwal Lengkap
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('dokter.index') }}" class="btn-rs btn-rs--ghost">Semua dokter</a>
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

                <div class="row g-4">
                    @foreach ($doctors as $doctor)
                        <div class="col-md-6">
                            <x-doctor-card :doctor="$doctor" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
