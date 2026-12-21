@extends('layouts.app')

@section('title', 'Jadwal Operasi')
@section('meta_description', "Jadwal operasi terencana di instalasi bedah sentral {$hospital['name']} untuk tujuh hari ke depan.")

@section('content')

    <x-page-hero eyebrow="Instalasi bedah sentral" title="Jadwal Operasi"
                 lead="Jadwal operasi terencana untuk tujuh hari ke depan. Jadwal dapat berubah bila ada operasi darurat."
                 :crumbs="['Informasi' => null, 'Jadwal Operasi' => null]"
                 image="images/hero/slide-tindakan.jpg" icon="heart-pulse">
        <x-slot:panel label="Ringkasan {{ $selected->translatedFormat('l, j F') }}">
            <h2>{{ $selected->isToday() ? 'Hari ini' : $selected->translatedFormat('l') }}, {{ $selected->translatedFormat('j F Y') }}</h2>
            <dl class="page-hero__stats">
                <div><dt>Operasi</dt><dd>{{ $summary['total'] }}</dd></div>
                <div><dt>Kamar operasi</dt><dd>{{ $summary['rooms'] }}</dd></div>
                <div><dt>Selesai</dt><dd>{{ $summary['done'] }}</dd></div>
                <div><dt>Sedang berjalan</dt><dd>{{ $summary['ongoing'] }}</dd></div>
            </dl>
        </x-slot:panel>
    </x-page-hero>

    <section class="section section--tight surgery">
        <div class="container">
            <nav class="day-tabs" aria-label="Pilih tanggal">
                @foreach ($days as $day)
                    <a href="{{ route('informasi.jadwal-operasi', ['tanggal' => $day->toDateString()]) }}"
                       @class(['day-tabs__item', 'is-active' => $day->isSameDay($selected)])
                       @if ($day->isSameDay($selected)) aria-current="date" @endif>
                        <span>{{ $day->isToday() ? 'Hari ini' : $day->locale('id')->translatedFormat('D') }}</span>
                        <strong>{{ $day->format('j') }}</strong>
                        <span>{{ $day->locale('id')->translatedFormat('M') }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="info-notes">
                @if ($isDemo)
                    <x-demo-notice>Jadwal di bawah ini contoh (DEMO) sampai terhubung ke sistem informasi rumah sakit.</x-demo-notice>
                @endif
                <p class="info-notes__privacy">
                    <i class="bi bi-shield-lock" aria-hidden="true"></i>
                    Nama dan data pasien tidak ditampilkan untuk menjaga privasi. Keluarga pasien dapat menanyakan jadwal ke petugas ruang tunggu bedah.
                </p>
            </div>

            @forelse ($rooms as $room => $operations)
                <div class="surgery-room">
                    <h2 class="surgery-room__title">
                        <i class="bi bi-door-closed" aria-hidden="true"></i>{{ $room }}
                        <span>{{ count($operations) }} operasi</span>
                    </h2>

                    <ol class="surgery-list">
                        @foreach ($operations as $op)
                            <li @class(['surgery-item', 'is-'.$op['status_key']])>
                                <span class="surgery-item__time">{{ $op['time_label'] }}</span>
                                <span class="surgery-item__body">
                                    <strong>{{ $op['procedure'] }}</strong>
                                    <span>{{ $op['specialty'] }} · {{ $op['surgeon'] }}</span>
                                </span>
                                <span class="status-pill status-pill--{{ $op['status_tone'] }}">{{ $op['status_label'] }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @empty
                <div class="empty-state">
                    <i class="bi bi-calendar-x" aria-hidden="true"></i>
                    <h2>Tidak ada operasi terencana</h2>
                    <p>Belum ada jadwal operasi elektif pada tanggal ini. Operasi darurat tetap dilayani 24 jam.</p>
                </div>
            @endforelse

            <p class="info-updated">
                <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                Diperbarui {{ $updatedAt->translatedFormat('l, j F Y \p\u\k\u\l H.i') }} WIB
            </p>
        </div>
    </section>

@endsection
