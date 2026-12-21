@extends('layouts.app')

@section('title', 'Pendaftaran Hemodialisa')
@section('meta_description', "Daftar layanan hemodialisa (cuci darah) di {$hospital['name']}: pasien baru, rutin, maupun traveling.")

@php
    $minDate = now('Asia/Jakarta')->addDay()->toDateString();
    $maxDate = now('Asia/Jakarta')->addDays(30)->toDateString();
@endphp

@section('content')

    <x-page-hero eyebrow="Pendaftaran online" title="Hemodialisa"
                 lead="Ajukan jadwal cuci darah untuk pasien baru, pasien rutin, atau pasien dari luar kota. Petugas unit hemodialisa akan menghubungi Anda untuk konfirmasi."
                 :crumbs="['Pendaftaran' => null, 'Hemodialisa' => null]"
                 image="images/pelayanan-rsec2.jpeg" icon="droplet-half">
        <x-slot:panel label="Info unit hemodialisa">
            <h2>Info unit</h2>
            <dl>
                @foreach ($hd['shifts'] as $label)
                    <div class="page-hero__row">
                        <i class="bi bi-clock" aria-hidden="true"></i>
                        <div><dt>Sesi</dt><dd>{{ $label }}</dd></div>
                    </div>
                @endforeach
                <div class="page-hero__row">
                    <i class="bi bi-shield-check" aria-hidden="true"></i>
                    <div><dt>Penjamin</dt><dd>BPJS Kesehatan &amp; umum</dd></div>
                </div>
            </dl>
        </x-slot:panel>
    </x-page-hero>

    <section class="section section--tight">
        <div class="container">
            <div class="reg-layout">
                <form class="reg-form" method="post" action="{{ route('pendaftaran.hemodialisa.store') }}" novalidate>
                    @csrf

                    @if ($hd['demo'])
                        <x-demo-notice>Jadwal dan sesi unit hemodialisa di halaman ini contoh (DEMO) dan perlu dikonfirmasi rumah sakit.</x-demo-notice>
                    @endif

                    @include('pages.pendaftaran.partials.errors')

                    {{-- 1. Jenis pasien --}}
                    <fieldset class="form-step">
                        <legend class="form-step__title"><span>1</span> Jenis pasien &amp; rujukan</legend>

                        <div class="choice-list">
                            @foreach ($hd['patient_types'] as $value => $label)
                                <label class="choice choice--row">
                                    <input type="radio" name="patient_type" value="{{ $value }}" @checked(old('patient_type', 'baru') === $value) required>
                                    <span class="choice__body"><strong>{{ $label }}</strong></span>
                                </label>
                            @endforeach
                        </div>
                        @error('patient_type')<p class="field__error"><i class="bi bi-exclamation-circle" aria-hidden="true"></i>{{ $message }}</p>@enderror

                        <div class="form-grid mt-4">
                            <x-field for="referrer" label="Asal rujukan" hint="Nama dokter / rumah sakit / unit HD yang merujuk." required class="form-grid__full">
                                <input id="referrer" name="referrer" type="text" class="input-rs" value="{{ old('referrer') }}" maxlength="150" required
                                       aria-describedby="referrer-hint referrer-error" @error('referrer') aria-invalid="true" @enderror>
                            </x-field>
                        </div>
                    </fieldset>

                    {{-- 2. Jadwal --}}
                    <fieldset class="form-step">
                        <legend class="form-step__title"><span>2</span> Jadwal yang diinginkan</legend>

                        <div class="form-grid">
                            <fieldset class="field form-grid__full @error('schedule') field--invalid @enderror">
                                <legend class="field__label">Hari cuci darah</legend>
                                <div class="segmented">
                                    @foreach ($hd['schedules'] as $value => $label)
                                        <label class="segmented__option">
                                            <input type="radio" name="schedule" value="{{ $value }}" @checked(old('schedule') === $value) required>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('schedule')<p class="field__error"><i class="bi bi-exclamation-circle" aria-hidden="true"></i>{{ $message }}</p>@enderror
                            </fieldset>

                            <fieldset class="field @error('shift') field--invalid @enderror">
                                <legend class="field__label">Sesi</legend>
                                <div class="segmented">
                                    @foreach ($hd['shifts'] as $value => $label)
                                        <label class="segmented__option">
                                            <input type="radio" name="shift" value="{{ $value }}" @checked(old('shift') === $value) required>
                                            <span>{{ \Illuminate\Support\Str::before($label, ' (') }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('shift')<p class="field__error"><i class="bi bi-exclamation-circle" aria-hidden="true"></i>{{ $message }}</p>@enderror
                            </fieldset>

                            <x-field for="visit_date" label="Mulai tanggal" hint="Paling cepat besok." required>
                                <input id="visit_date" name="visit_date" type="date" class="input-rs" value="{{ old('visit_date') }}"
                                       min="{{ $minDate }}" max="{{ $maxDate }}" required
                                       aria-describedby="visit_date-hint visit_date-error" @error('visit_date') aria-invalid="true" @enderror>
                            </x-field>

                            <x-field for="notes" label="Catatan" class="form-grid__full">
                                <textarea id="notes" name="notes" class="input-rs" rows="3" maxlength="500"
                                          placeholder="Mis. akses vaskular (AV shunt / CDL), riwayat HD sebelumnya">{{ old('notes') }}</textarea>
                            </x-field>
                        </div>
                    </fieldset>

                    {{-- 3. Data pasien --}}
                    <fieldset class="form-step">
                        <legend class="form-step__title"><span>3</span> Data pasien</legend>
                        @include('pages.pendaftaran.partials.patient-fields')
                    </fieldset>

                    @include('pages.pendaftaran.partials.submit', ['label' => 'Kirim pendaftaran hemodialisa'])
                </form>

                <aside class="reg-aside" aria-label="Persyaratan dan bantuan">
                    <div class="reg-aside__block">
                        <h2>Dokumen yang disiapkan</h2>
                        <ul class="reg-aside__list">
                            @foreach ($hd['requirements'] as $item)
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
