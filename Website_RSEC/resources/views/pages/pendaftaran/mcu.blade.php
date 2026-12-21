@extends('layouts.app')

@section('title', 'Pendaftaran Medical Check Up')
@section('meta_description', "Daftar medical check up (MCU) online di {$hospital['name']}: pilih paket, tanggal pemeriksaan, dan isi data diri.")

@php
    $rupiah = fn (int $n) => 'Rp'.number_format($n, 0, ',', '.');
    $minDate = now('Asia/Jakarta')->addDay()->toDateString();
    $maxDate = now('Asia/Jakarta')->addDays(30)->toDateString();
@endphp

@section('content')

    <x-page-hero eyebrow="Pendaftaran online" title="Medical Check Up"
                 lead="Pilih paket pemeriksaan dan tanggal kedatangan. Petugas akan mengonfirmasi jadwal Anda lewat WhatsApp."
                 :crumbs="['Pendaftaran' => null, 'Medical Check Up' => null]"
                 image="images/pelayanan-rsec.jpeg" icon="clipboard2-pulse">
        <x-slot:panel label="Info layanan MCU">
            <h2>Info layanan</h2>
            <dl>
                <div class="page-hero__row">
                    <i class="bi bi-geo-alt" aria-hidden="true"></i>
                    <div><dt>Lokasi</dt><dd>Klinik MCU, Lantai 2</dd></div>
                </div>
                <div class="page-hero__row">
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    {{-- VERIFY: jam penerimaan pasien MCU --}}
                    <div><dt>Penerimaan pasien</dt><dd>Senin – Jumat, 07.00 – 09.00</dd></div>
                </div>
                <div class="page-hero__row">
                    <i class="bi bi-file-earmark-medical" aria-hidden="true"></i>
                    {{-- VERIFY: lama hasil MCU --}}
                    <div><dt>Hasil pemeriksaan</dt><dd>1 – 3 hari kerja</dd></div>
                </div>
            </dl>
        </x-slot:panel>
    </x-page-hero>

    <section class="section section--tight">
        <div class="container">
            <div class="reg-layout">
                <form class="reg-form" method="post" action="{{ route('pendaftaran.mcu.store') }}" novalidate>
                    @csrf

                    @if ($mcu['demo'])
                        <x-demo-notice>Paket dan harga di bawah ini contoh (DEMO), belum tarif resmi rumah sakit.</x-demo-notice>
                    @endif

                    @include('pages.pendaftaran.partials.errors')

                    {{-- 1. Paket --}}
                    <fieldset class="form-step">
                        <legend class="form-step__title"><span>1</span> Pilih paket</legend>
                        @error('package')<p class="field__error"><i class="bi bi-exclamation-circle" aria-hidden="true"></i>{{ $message }}</p>@enderror

                        <div class="choice-grid">
                            @foreach ($mcu['packages'] as $key => $package)
                                <label class="choice">
                                    <input type="radio" name="package" value="{{ $key }}" @checked(old('package', 'dasar') === $key) required>
                                    <span class="choice__body">
                                        <span class="choice__head">
                                            <strong>{{ $package['name'] }}</strong>
                                            <span class="choice__price">{{ $rupiah($package['price']) }}</span>
                                        </span>
                                        <span class="choice__text">{{ $package['for'] }}</span>
                                        <ul class="choice__list">
                                            @foreach ($package['items'] as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    {{-- 2. Jadwal --}}
                    <fieldset class="form-step">
                        <legend class="form-step__title"><span>2</span> Tanggal pemeriksaan</legend>
                        <div class="form-grid">
                            <x-field for="visit_date" label="Tanggal datang" hint="Senin – Jumat, paling cepat besok." required>
                                <input id="visit_date" name="visit_date" type="date" class="input-rs" value="{{ old('visit_date') }}"
                                       min="{{ $minDate }}" max="{{ $maxDate }}" required
                                       aria-describedby="visit_date-hint visit_date-error" @error('visit_date') aria-invalid="true" @enderror>
                            </x-field>

                            <x-field for="company" label="Instansi / perusahaan" hint="Bila MCU untuk keperluan kerja atau sekolah.">
                                <input id="company" name="company" type="text" class="input-rs" value="{{ old('company') }}" maxlength="150"
                                       aria-describedby="company-hint company-error">
                            </x-field>

                            <x-field for="notes" label="Catatan" class="form-grid__full">
                                <textarea id="notes" name="notes" class="input-rs" rows="3" maxlength="500"
                                          placeholder="Mis. riwayat penyakit, obat rutin, atau kebutuhan khusus">{{ old('notes') }}</textarea>
                            </x-field>
                        </div>
                    </fieldset>

                    {{-- 3. Data pasien --}}
                    <fieldset class="form-step">
                        <legend class="form-step__title"><span>3</span> Data pasien</legend>
                        @include('pages.pendaftaran.partials.patient-fields')
                    </fieldset>

                    @include('pages.pendaftaran.partials.submit', ['label' => 'Kirim pendaftaran MCU'])
                </form>

                <aside class="reg-aside" aria-label="Persiapan dan bantuan">
                    <div class="reg-aside__block">
                        <h2>Persiapan sebelum datang</h2>
                        <ul class="reg-aside__list">
                            @foreach ($mcu['preparation'] as $item)
                                <li><i class="bi bi-check-lg" aria-hidden="true"></i>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @include('pages.pendaftaran.partials.help')
                </aside>
            </div>
        </div>
    </section>

@endsection
