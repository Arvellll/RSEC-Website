@extends('layouts.app')

@section('title', 'Jadwal Dokter')
@section('meta_description', "Jadwal praktik dokter rawat jalan {$hospital['name']}: {$stats['clinics']} klinik, {$stats['doctors']} dokter, lengkap dengan hari, jam praktik, dan lokasi lantai.")

@php
    $today = $now->isoWeekday();
@endphp

@section('content')
<div x-data="doctorSchedule(@js($filterIndex))">

    {{-- ===================================================== Header --}}
    <header class="page-header page-hero">
        <div class="page-hero__bg" aria-hidden="true">
            <x-photo src="images/hero/gedung.jpg" alt="" icon="building" sizes="100vw" eager />
        </div>

        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb-rs">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li>Informasi</li>
                    <li aria-current="page">Jadwal Dokter</li>
                </ol>
            </nav>

            <div class="page-hero__grid">
                <div>
                    <p class="page-hero__eyebrow">Rawat jalan</p>
                    <h1>Jadwal Praktik Dokter</h1>
                    <p class="page-hero__lead">
                        Cari dokter atau klinik, pilih hari kunjungan, dan lihat jam praktik serta lokasinya
                        sebelum berangkat ke rumah sakit.
                    </p>

                    <div class="page-hero__actions">
                        <a href="{{ $hospital['external']['registration']['url'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--ehealth btn-rs--lg">
                            <img src="{{ asset('images/partners/logo-pemkot-surabaya.png') }}" class="btn-rs__logo" width="125" height="158" alt="">
                            Daftar Online eHealth
                            <span class="visually-hidden">(tab baru)</span>
                        </a>
                        <a href="{{ $hospital['contact']['whatsapp_href'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--whatsapp btn-rs--lg">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i>
                            Tanya via WhatsApp
                            <span class="visually-hidden">(tab baru)</span>
                        </a>
                    </div>

                    <p class="schedule-updated">
                        <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                        Diperbarui {{ $updatedAt->translatedFormat('l, j F Y') }} pukul {{ $updatedAt->format('H.i') }} WIB
                    </p>
                </div>

                <aside class="page-hero__panel schedule-today" aria-label="Ringkasan hari ini">
                    <div class="schedule-today__head">
                        <i class="bi bi-calendar-check" aria-hidden="true"></i>
                        <div>
                            <p class="schedule-today__label">Hari ini</p>
                            <p class="schedule-today__date">{{ $now->translatedFormat('l, j F Y') }}</p>
                        </div>
                    </div>

                    <p class="schedule-today__status" x-cloak>
                        <span class="status-dot" :class="openNowCount ? 'status-dot--open' : 'status-dot--closed'" aria-hidden="true"></span>
                        <span x-text="openNowCount ? `${openNowCount} klinik sedang buka` : 'Klinik rawat jalan sedang tutup'"></span>
                    </p>

                    <dl class="schedule-today__stats">
                        <div><dt>Klinik</dt><dd>{{ $stats['clinics'] }}</dd></div>
                        <div><dt>Dokter</dt><dd>{{ $stats['doctors'] }}</dd></div>
                        <div><dt>Sesi sore</dt><dd>{{ $stats['afternoon'] }}</dd></div>
                    </dl>

                    <p class="schedule-today__emergency">
                        <i class="bi bi-truck-front" aria-hidden="true"></i>
                        <span><strong>IGD &amp; ambulans 24 jam</strong> tetap melayani di luar jam klinik.</span>
                    </p>
                </aside>
            </div>
        </div>
    </header>

    {{-- ===================================================== Filter --}}
    <div class="schedule-filter" x-cloak>
        <div class="container">
            <form class="schedule-filter__inner" role="search" aria-label="Filter jadwal dokter" @submit.prevent>
                <div class="schedule-search">
                    <label for="schedule-q" class="visually-hidden">Cari nama dokter atau klinik</label>
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input id="schedule-q" type="search" x-model.debounce.150ms="q" autocomplete="off"
                           placeholder="Cari nama dokter, klinik, atau keluhan (mis. anak, mata, jantung)">
                    <button type="button" class="schedule-search__clear" x-show="q" @click="q = ''; $nextTick(() => $el.previousElementSibling.focus())" aria-label="Hapus pencarian">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="schedule-filter__row">
                    <fieldset class="chip-group">
                        <legend class="chip-group__label">Lantai</legend>
                        <button type="button" class="chip" :class="{ 'is-active': floor === 'all' }" :aria-pressed="floor === 'all'" @click="floor = 'all'">
                            Semua <span class="chip__count" x-text="count()"></span>
                        </button>
                        @foreach ($floors as $f)
                            <button type="button" class="chip" :class="{ 'is-active': floor === '{{ $f['key'] }}' }" :aria-pressed="floor === '{{ $f['key'] }}'" @click="floor = '{{ $f['key'] }}'">
                                {{ $f['label'] }} <span class="chip__count" x-text="count('{{ $f['key'] }}')"></span>
                            </button>
                        @endforeach
                    </fieldset>

                    <fieldset class="chip-group">
                        <legend class="chip-group__label">Hari</legend>
                        @foreach ($daysShort as $num => $short)
                            <button type="button" class="chip chip--day"
                                    :class="{ 'is-active': day === {{ $num }}, 'is-today': today === {{ $num }} }"
                                    :aria-pressed="day === {{ $num }}"
                                    @click="setDay({{ $num }})"
                                    aria-label="{{ $days[$num] }}{{ $num === $today ? ' (hari ini)' : '' }}">
                                <span aria-hidden="true">{{ $short }}</span>
                            </button>
                        @endforeach
                    </fieldset>

                    <label class="toggle">
                        <input type="checkbox" x-model="afternoon">
                        <span class="toggle__track" aria-hidden="true"></span>
                        <span><i class="bi bi-moon-stars" aria-hidden="true"></i> Hanya sesi sore</span>
                    </label>
                </div>

                <div class="schedule-filter__result">
                    <p aria-live="polite">
                        Menampilkan <strong x-text="total"></strong> dari {{ $stats['clinics'] }} klinik
                        <template x-if="day"><span>· hari <strong x-text="@js($days)[day]"></strong></span></template>
                    </p>
                    <button type="button" class="btn-link-rs" x-show="isFiltered" @click="reset()">
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> Atur ulang filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===================================================== Daftar klinik --}}
    <section class="section section--tight schedule-list" aria-label="Daftar jadwal klinik">
        <div class="container">
            @foreach ($floors as $f)
                <section class="schedule-floor" id="{{ $f['key'] }}" x-show="floorVisible('{{ $f['key'] }}')" aria-labelledby="floor-{{ $f['key'] }}">
                    <header class="schedule-floor__head">
                        <h2 id="floor-{{ $f['key'] }}">{{ $f['label'] }}</h2>
                        <span class="schedule-floor__count">
                            <span x-text="count('{{ $f['key'] }}')">{{ count($f['clinics']) }}</span> klinik
                        </span>
                    </header>

                    <ul class="sched-list">
                        @foreach ($f['clinics'] as $clinic)
                            <li x-show="matches('{{ $clinic['slug'] }}')" x-transition.opacity.duration.200ms>
                                @include('pages.jadwal-dokter.partials.clinic-card', ['clinic' => $clinic, 'today' => $today])
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach

            {{-- Kosong --}}
            <div class="schedule-empty" x-show="total === 0" x-cloak>
                <span class="icon-tile icon-tile--lg" aria-hidden="true"><i class="bi bi-search-heart"></i></span>
                <h2>Jadwal tidak ditemukan</h2>
                <p x-show="day >= 6">Klinik rawat jalan tutup pada hari Sabtu dan Minggu. Untuk kondisi darurat, IGD melayani 24 jam.</p>
                <p x-show="day < 6">Coba kata kunci lain atau atur ulang filter. Anda juga dapat menanyakan jadwal ke info layanan.</p>
                <div class="schedule-empty__actions">
                    <button type="button" class="btn-rs btn-rs--primary" @click="reset()">Atur ulang filter</button>
                    <a href="{{ $hospital['contact']['whatsapp_href'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--whatsapp">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i> Tanya via WhatsApp
                        <span class="visually-hidden">(tab baru)</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== Catatan --}}
    <section class="section section--tight section--tinted schedule-info" aria-labelledby="schedule-info-title">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="schedule-notes">
                        <h2 id="schedule-info-title"><i class="bi bi-info-circle" aria-hidden="true"></i> Sebelum berkunjung</h2>
                        <ul>
                            @foreach ($notes as $note)
                                <li>{{ $note }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="schedule-contact">
                        <h2>Butuh bantuan?</h2>
                        <p>Tim info layanan siap membantu menjawab pertanyaan seputar jadwal dan pendaftaran.</p>
                        <ul>
                            <li>
                                <a href="{{ $hospital['contact']['whatsapp_href'] }}" target="_blank" rel="noopener">
                                    <span class="icon-tile icon-tile--sm" aria-hidden="true"><i class="bi bi-whatsapp"></i></span>
                                    <span><small>WhatsApp</small>{{ $hospital['contact']['whatsapp'] }}</span>
                                    <span class="visually-hidden">(tab baru)</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ $hospital['contact']['phone_href'] }}">
                                    <span class="icon-tile icon-tile--sm" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                                    <span><small>Telepon</small>{{ $hospital['contact']['phone'] }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
