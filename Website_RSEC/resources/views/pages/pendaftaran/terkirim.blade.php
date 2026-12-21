@extends('layouts.app')

@section('title', 'Pendaftaran Terkirim')

@push('head')
    <meta name="robots" content="noindex, nofollow">
@endpush

@php
    $r = $registration;
    $d = $r->details ?? [];
    $hd = config('pendaftaran.hemodialisa');
    $rows = array_filter([
        'Layanan' => $r->typeLabel(),
        'Dokter' => $r->doctor_name,
        'Paket' => $package['name'] ?? null,
        'Jadwal' => isset($d['schedule']) ? ($hd['schedules'][$d['schedule']] ?? null).' · '.($hd['shifts'][$d['shift']] ?? '') : null,
        'Tanggal' => $r->visit_date?->locale('id')->translatedFormat('l, j F Y'),
        'Jam' => $r->visit_time ? str_replace(':', '.', $r->visit_time).' WIB' : null,
        'Nama pasien' => $r->patient_name,
        'Penjamin' => config('pendaftaran.guarantors.'.$r->guarantor),
    ]);
@endphp

@section('content')

    <section class="section reg-done">
        <div class="container">
            <div class="reg-done__card">
                <span class="reg-done__icon" aria-hidden="true"><i class="bi bi-check2"></i></span>
                <p class="eyebrow">Pendaftaran terkirim</p>
                <h1>Terima kasih, {{ \Illuminate\Support\Str::of($r->patient_name)->explode(' ')->first() }}</h1>
                <p class="reg-done__lead">
                    Pendaftaran Anda sudah kami terima. Petugas akan mengonfirmasi lewat WhatsApp ke nomor
                    yang Anda isi pada jam kerja. Simpan kode di bawah ini.
                </p>

                <div class="reg-done__code">
                    <span>Kode pendaftaran</span>
                    <strong>{{ $r->code }}</strong>
                    @if ($r->external_ref)
                        <small>Nomor booking rumah sakit: {{ $r->external_ref }}</small>
                    @endif
                </div>

                <dl class="reg-done__rows">
                    @foreach ($rows as $label => $value)
                        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                    @endforeach
                </dl>

                <div class="reg-done__next">
                    <h2>Langkah berikutnya</h2>
                    <ol>
                        <li>Tunggu konfirmasi jadwal dari petugas. Pendaftaran belum final sebelum dikonfirmasi.</li>
                        <li>Datang 30 menit lebih awal dan tunjukkan kode pendaftaran di loket.</li>
                        <li>Bawa KTP{{ $r->guarantor === 'bpjs' ? ', kartu BPJS, dan surat rujukan' : '' }}.</li>
                    </ol>
                </div>

                @if ($isDemo)
                    <x-demo-notice>Mode DEMO: pendaftaran tersimpan di website tetapi belum diteruskan ke sistem rumah sakit.</x-demo-notice>
                @endif

                <div class="reg-done__actions">
                    <button type="button" class="btn-rs btn-rs--line" onclick="window.print()">
                        <i class="bi bi-printer" aria-hidden="true"></i> Cetak / simpan PDF
                    </button>
                    <a href="{{ route('home') }}" class="btn-rs btn-rs--primary">Kembali ke beranda</a>
                </div>
            </div>
        </div>
    </section>

@endsection
