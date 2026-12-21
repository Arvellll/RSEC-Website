@extends('layouts.app')

@section('title', 'Janji Temu Dokter')
@section('meta_description', "Buat janji temu dengan dokter {$hospital['name']}: pilih klinik, dokter, tanggal, dan jam praktik secara online.")

@php
    $state = [
        'clinics' => $clinics,
        'dates' => $dates,
        'slotUrl' => route('pendaftaran.janji-temu.slot'),
        'old' => [
            'clinic' => $preset['clinic'],
            'doctor' => old('doctor_id', $preset['doctor']),
            'date' => old('visit_date'),
            'time' => old('visit_time'),
            'status' => old('patient_status', 'baru'),
        ],
    ];
@endphp

@section('content')

    <x-page-hero eyebrow="Pendaftaran online" title="Janji Temu Dokter"
                 lead="Pilih klinik, dokter, dan jam praktik yang masih tersedia. Datang 30 menit sebelum jam yang dipilih untuk verifikasi berkas."
                 :crumbs="['Pendaftaran' => null, 'Janji Temu Dokter' => null]"
                 image="images/hero/slide-pelayanan.jpg" icon="calendar2-check">
        <x-slot:panel label="Ringkasan layanan">
            <h2>Sebelum mendaftar</h2>
            <dl>
                <div class="page-hero__row">
                    <i class="bi bi-calendar-range" aria-hidden="true"></i>
                    <div><dt>Bisa dipilih</dt><dd>{{ $dates[0]['long'] ?? '' }} s.d. {{ end($dates)['long'] ?? '' }}</dd></div>
                </div>
                <div class="page-hero__row">
                    <i class="bi bi-shield-check" aria-hidden="true"></i>
                    <div><dt>Pasien BPJS</dt><dd>Bawa surat rujukan faskes tingkat pertama</dd></div>
                </div>
            </dl>
        </x-slot:panel>
    </x-page-hero>

    <section class="section section--tight">
        <div class="container">
            <div class="reg-layout" x-data="appointmentForm(@js($state))">
                <form class="reg-form" method="post" action="{{ route('pendaftaran.janji-temu.store') }}" novalidate>
                    @csrf

                    @if ($isDemo)
                        <x-demo-notice>Nama dokter diambil dari jadwal praktik, tetapi slot jam dan kuotanya masih contoh (DEMO) sampai terhubung ke sistem rumah sakit.</x-demo-notice>
                    @endif

                    <noscript>
                        <div class="form-errors"><i class="bi bi-info-circle" aria-hidden="true"></i>
                            <div><h2>JavaScript diperlukan</h2><ul><li>Aktifkan JavaScript untuk memilih jam praktik, atau daftar lewat eHealth Surabaya.</li></ul></div>
                        </div>
                    </noscript>

                    @include('pages.pendaftaran.partials.errors')

                    {{-- 1. Klinik & dokter --}}
                    <fieldset class="form-step">
                        <legend class="form-step__title"><span>1</span> Klinik &amp; dokter</legend>

                        <div class="form-grid">
                            <x-field for="clinic" label="Klinik" required class="form-grid__full">
                                <select id="clinic" class="input-rs" x-model="clinic" @change="pickClinic()" required>
                                    <option value="">Pilih klinik</option>
                                    <template x-for="c in clinics" :key="c.slug">
                                        <option :value="c.slug" x-text="c.name" :selected="c.slug === clinic"></option>
                                    </template>
                                </select>
                            </x-field>
                        </div>

                        <div class="choice-list mt-4" x-show="clinic" x-cloak role="radiogroup" aria-label="Dokter">
                            <template x-for="d in doctors" :key="d.id">
                                <label class="choice choice--row">
                                    <input type="radio" name="doctor_id" :value="d.id" x-model="doctor" @change="pickDoctor()" required>
                                    <span class="choice__body">
                                        <strong x-text="d.name"></strong>
                                        <span class="choice__text" x-text="'Praktik ' + dayNames(d.days)"></span>
                                    </span>
                                </label>
                            </template>
                        </div>
                        @error('doctor_id')<p class="field__error"><i class="bi bi-exclamation-circle" aria-hidden="true"></i>{{ $message }}</p>@enderror
                    </fieldset>

                    {{-- 2. Tanggal & jam --}}
                    <fieldset class="form-step" :disabled="!doctor">
                        <legend class="form-step__title"><span>2</span> Tanggal &amp; jam</legend>

                        <p class="form-step__hint" x-show="!doctor">Pilih dokter terlebih dahulu.</p>

                        <div x-show="doctor" x-cloak>
                            <p class="field__label">Tanggal</p>
                            <div class="date-strip" role="radiogroup" aria-label="Tanggal kunjungan">
                                <template x-for="d in dates" :key="d.value">
                                    <label class="date-strip__item" :class="{ 'is-off': !worksOn(d) }">
                                        <input type="radio" name="visit_date" :value="d.value" x-model="date" @change="loadSlots()" :disabled="!worksOn(d)">
                                        <span class="date-strip__day" x-text="d.label"></span>
                                        <span class="date-strip__date" x-text="d.date"></span>
                                        <span class="date-strip__month" x-text="d.month"></span>
                                    </label>
                                </template>
                            </div>
                            @error('visit_date')<p class="field__error"><i class="bi bi-exclamation-circle" aria-hidden="true"></i>{{ $message }}</p>@enderror

                            <div class="mt-4" x-show="date">
                                <p class="field__label">Jam <span class="field__optional" x-text="dateLong()"></span></p>

                                <p class="form-step__hint" x-show="loading" role="status">Memuat jam yang tersedia…</p>
                                <p class="form-step__hint" x-show="loadError" x-text="loadError" role="alert"></p>
                                <p class="form-step__hint" x-show="!loading && !loadError && slots.length === 0">Tidak ada jam praktik pada tanggal ini.</p>

                                <div class="slot-grid" x-show="!loading && slots.length" role="radiogroup" aria-label="Jam kunjungan">
                                    <template x-for="s in slots" :key="s.time">
                                        <label class="slot" :class="{ 'is-full': s.remaining === 0 }">
                                            <input type="radio" name="visit_time" :value="s.time" x-model="time" :disabled="s.remaining === 0">
                                            <span class="slot__time" x-text="s.time.replace(':', '.')"></span>
                                            <span class="slot__left" x-text="s.remaining === 0 ? 'Penuh' : 'Sisa ' + s.remaining"></span>
                                        </label>
                                    </template>
                                </div>
                                @error('visit_time')<p class="field__error"><i class="bi bi-exclamation-circle" aria-hidden="true"></i>{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </fieldset>

                    {{-- 3. Data pasien --}}
                    <fieldset class="form-step">
                        <legend class="form-step__title"><span>3</span> Data pasien</legend>

                        <div class="form-grid">
                            <fieldset class="field">
                                <legend class="field__label">Status pasien</legend>
                                <div class="segmented">
                                    <label class="segmented__option">
                                        <input type="radio" name="patient_status" value="baru" x-model="status" required>
                                        <span>Pasien baru</span>
                                    </label>
                                    <label class="segmented__option">
                                        <input type="radio" name="patient_status" value="lama" x-model="status">
                                        <span>Pernah berobat</span>
                                    </label>
                                </div>
                            </fieldset>

                            <x-field for="medical_record_no" label="Nomor rekam medis" hint="Tertera di kartu berobat." required x-show="status === 'lama'" x-cloak>
                                <input id="medical_record_no" name="medical_record_no" type="text" class="input-rs" value="{{ old('medical_record_no') }}"
                                       maxlength="20" autocomplete="off" :required="status === 'lama'"
                                       aria-describedby="medical_record_no-hint medical_record_no-error" @error('medical_record_no') aria-invalid="true" @enderror>
                            </x-field>
                        </div>

                        <div class="mt-4">
                            @include('pages.pendaftaran.partials.patient-fields', ['withRecordNo' => false])
                        </div>

                        <div class="form-grid mt-4">
                            <x-field for="complaint" label="Keluhan" class="form-grid__full">
                                <textarea id="complaint" name="complaint" class="input-rs" rows="3" maxlength="500"
                                          placeholder="Ceritakan singkat keluhan atau tujuan kontrol">{{ old('complaint') }}</textarea>
                            </x-field>
                        </div>
                    </fieldset>

                    @include('pages.pendaftaran.partials.submit', ['label' => 'Buat janji temu'])
                </form>

                <aside class="reg-aside" aria-label="Ringkasan janji temu">
                    <div class="reg-aside__block reg-summary" aria-live="polite">
                        <h2>Ringkasan janji temu</h2>
                        <dl>
                            <div><dt>Klinik</dt><dd x-text="clinicObj()?.name || '—'"></dd></div>
                            <div><dt>Dokter</dt><dd x-text="doctorObj()?.name || '—'"></dd></div>
                            <div><dt>Tanggal</dt><dd x-text="dateLong() || '—'"></dd></div>
                            <div><dt>Jam</dt><dd x-text="time ? time.replace(':', '.') + ' WIB' : '—'"></dd></div>
                        </dl>
                    </div>
                    @include('pages.pendaftaran.partials.help')
                </aside>
            </div>
        </div>
    </section>

@endsection
