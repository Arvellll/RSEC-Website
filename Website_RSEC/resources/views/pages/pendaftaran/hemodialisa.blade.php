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
                 image="images/hero/pelayanan.jpg" icon="droplet-half">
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
                <form class="reg-form" method="post" action="{{ route('pendaftaran.hemodialisa.store') }}" novalidate
                      x-data="hdBeds(@js([
                          'taken' => $hd['beds_taken'],
                          'zones' => collect($hd['beds'])->flatMap(fn ($ids, $zone) => array_fill_keys($ids, $zone)),
                          'schedules' => $hd['schedules'],
                          'shifts' => collect($hd['shifts'])->map(fn ($l) => \Illuminate\Support\Str::before($l, ' (')),
                          'old' => ['schedule' => old('schedule'), 'shift' => old('shift'), 'bed' => old('bed')],
                      ]))">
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
                                            <input type="radio" name="schedule" value="{{ $value }}" x-model="schedule" @checked(old('schedule') === $value) required>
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
                                            <input type="radio" name="shift" value="{{ $value }}" x-model="shift" @checked(old('shift') === $value) required>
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

                    {{-- 3. Bed --}}
                    <fieldset class="form-step" aria-describedby="bed-hint">
                        <legend class="form-step__title"><span>3</span> Pilih bed</legend>
                        <p class="field__hint" id="bed-hint">
                            Pilih posisi bed yang Anda inginkan. Bed yang terisi tidak bisa dipilih; posisi final dikonfirmasi petugas unit.
                        </p>

                        <div class="bed-map" :class="{ 'bed-map--idle': !key }">
                            <ul class="bed-map__legend" aria-hidden="true">
                                <li><span class="bed-map__swatch"></span>Kosong</li>
                                <li><span class="bed-map__swatch bed-map__swatch--selected"></span>Dipilih</li>
                                <li><span class="bed-map__swatch bed-map__swatch--taken"></span>Terisi</li>
                                <li><span class="bed-map__swatch bed-map__swatch--isolasi"></span>Isolasi</li>
                            </ul>

                            <p class="bed-map__prompt" x-show="!key" x-cloak>
                                <i class="bi bi-calendar2-week" aria-hidden="true"></i>
                                Pilih hari dan sesi di langkah 2 untuk melihat bed yang masih kosong.
                            </p>

                            <div class="bed-map__rooms">
                                @foreach ($hd['beds'] as $zone => $beds)
                                    <section class="bed-room bed-room--{{ $zone }}" aria-label="{{ $zone === 'isolasi' ? 'Ruang isolasi' : 'Ruang reguler' }}">
                                        <header class="bed-room__head">
                                            <h3>{{ $zone === 'isolasi' ? 'Ruang isolasi' : 'Ruang reguler' }}</h3>
                                            <span class="bed-room__count" x-show="key" x-cloak x-text="`${freeIn(@js($beds))} kosong`"></span>
                                        </header>
                                        @if ($zone === 'isolasi')
                                            <p class="bed-room__note">Khusus pasien HBsAg / anti-HCV positif.</p>
                                        @endif

                                        @foreach ($zone === 'isolasi' ? [$beds] : array_chunk($beds, (int) ceil(count($beds) / 2)) as $row => $ids)
                                            @if ($row === 1)
                                                <p class="bed-room__aisle"><i class="bi bi-person-badge" aria-hidden="true"></i> Lorong &amp; nurse station</p>
                                            @endif
                                            <div class="bed-room__row @if ($row === 1) bed-room__row--flip @endif">
                                                @foreach ($ids as $id)
                                                    <label class="bed bed--{{ $zone }}">
                                                        <input type="radio" name="bed" value="{{ $id }}" x-model="bed"
                                                               :disabled="isTaken('{{ $id }}')" @checked(old('bed') === $id)>
                                                        <span class="bed__body">
                                                            <svg class="bed__icon" viewBox="0 0 20 30" aria-hidden="true">
                                                                <rect x="1" y="1" width="18" height="3" rx="1.5" fill="currentColor"/>
                                                                <rect x="2.5" y="3" width="15" height="26" rx="3" fill="currentColor" opacity=".25"/>
                                                                <rect x="5" y="5.5" width="10" height="5" rx="2" fill="currentColor"/>
                                                            </svg>
                                                            <strong>{{ $id }}</strong>
                                                            <small x-text="isTaken('{{ $id }}') ? 'Terisi' : (bed === '{{ $id }}' ? 'Dipilih' : 'Kosong')"></small>
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </section>
                                @endforeach
                            </div>
                        </div>

                        <div class="bed-pick" aria-live="polite">
                            <span class="bed-pick__icon" aria-hidden="true"><i class="bi" :class="bed ? 'bi-check2' : 'bi-hand-index'"></i></span>
                            <p x-show="!bed">Belum ada bed dipilih.</p>
                            <p x-show="bed" x-cloak>
                                <strong x-text="`Bed ${bed}`"></strong>
                                <span x-text="summary"></span>
                            </p>
                        </div>
                    </fieldset>

                    {{-- 4. Data pasien --}}
                    <fieldset class="form-step">
                        <legend class="form-step__title"><span>4</span> Data pasien</legend>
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
