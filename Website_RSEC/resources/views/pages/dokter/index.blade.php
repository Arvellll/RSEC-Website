@extends('layouts.app')

@section('title', 'Dokter Kami')
@section('meta_description', "Daftar dokter {$hospital['name']}: dokter spesialis dan dokter gigi beserta klinik, hari, dan jam praktiknya.")

@section('content')

    <x-page-hero eyebrow="Pelayanan" title="Dokter Kami"
                 lead="Kenali dokter yang melayani di rumah sakit kami. Cari berdasarkan nama atau klinik, lalu lihat jadwal praktiknya."
                 :crumbs="['Dokter Kami' => null]"
                 image="images/hero/pelayanan.jpg" icon="person-badge">
        <div class="page-hero__actions">
            <a href="{{ route('informasi.jadwal-dokter') }}" class="btn-rs btn-rs--primary btn-rs--lg">
                <i class="bi bi-calendar2-week" aria-hidden="true"></i> Jadwal Dokter
            </a>
            <a href="{{ route('pendaftaran.janji-temu') }}" class="btn-rs btn-rs--glass btn-rs--lg">Buat janji temu</a>
        </div>
        <x-slot:panel label="Dokter dalam angka">
            <h2>Dalam angka</h2>
            <dl class="page-hero__stats">
                <div><dt>Dokter praktik</dt><dd>{{ count($doctors) }}</dd></div>
                <div><dt>Klinik</dt><dd>{{ $clinicCount }}</dd></div>
            </dl>
        </x-slot:panel>
    </x-page-hero>

    @php($cards = collect($doctors)->map(fn ($d) => ['search' => $d['search'], 'clinics' => $d['clinic_slugs']])->all())
    <section class="section section--tight doctor-directory"
             x-data="{ q: '', clinic: '', cards: @js($cards),
                       show(i) { const c = this.cards[i];
                                 return (!this.clinic || c.clinics.includes(this.clinic))
                                     && (!this.q.trim() || c.search.includes(this.q.toLowerCase().trim())) },
                       get count() { return this.cards.filter((_, i) => this.show(i)).length } }">
        <div class="container">
            <div class="doctor-directory__tools">
                <div class="tariff-search">
                    <label for="doctor-q" class="visually-hidden">Cari dokter</label>
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input id="doctor-q" type="search" class="input-rs" x-model="q"
                           placeholder="Cari nama dokter atau spesialisasi" autocomplete="off">
                </div>
                <div class="doctor-directory__filter">
                    <label for="doctor-clinic" class="visually-hidden">Pilih klinik</label>
                    <select id="doctor-clinic" class="input-rs" x-model="clinic">
                        <option value="">Semua klinik</option>
                        @foreach ($clinicOptions as $option)
                            <option value="{{ $option['slug'] }}">{{ $option['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <p class="doctor-directory__count" role="status" aria-live="polite">
                    Menampilkan <strong x-text="count">{{ count($doctors) }}</strong> dari {{ count($doctors) }} dokter
                </p>
            </div>

            <ul class="doctor-grid">
                @foreach ($doctors as $i => $doctor)
                    <li x-show="show({{ $i }})">
                        <x-doctor-card :doctor="$doctor" />
                    </li>
                @endforeach
            </ul>

            <p class="tariff-empty" x-show="count === 0" x-cloak>
                Dokter tidak ditemukan. Coba kata kunci lain atau pilih "Semua klinik".
            </p>

            <p class="doctor-directory__note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Hari dan jam yang tercantum adalah jadwal praktik klinik. Jadwal dapat berubah sewaktu-waktu;
                lihat <a href="{{ route('informasi.jadwal-dokter') }}">Jadwal Dokter</a> atau hubungi info layanan sebelum berkunjung.
                Diperbarui {{ $updatedAt->translatedFormat('j F Y') }}.
            </p>
        </div>
    </section>

@endsection
