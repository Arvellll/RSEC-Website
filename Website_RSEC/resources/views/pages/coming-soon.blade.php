@extends('layouts.app')

@section('title', $title)
@section('meta_description', "{$title} — {$hospital['name']}. Halaman ini sedang disiapkan.")

@push('head')
    {{-- Halaman sementara tidak perlu diindeks mesin pencari --}}
    <meta name="robots" content="noindex, follow">
@endpush

@section('content')
    <header class="page-header">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb-rs">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li aria-current="page">{{ $title }}</li>
                </ol>
            </nav>
            <h1>{{ $title }}</h1>
        </div>
    </header>

    <section class="section coming-soon">
        <div class="container">
            <div class="coming-soon__card">
                <span class="icon-tile icon-tile--lg" aria-hidden="true"><i class="bi bi-tools"></i></span>
                <div>
                    <h2>Halaman ini sedang disiapkan</h2>
                    <p>
                        Informasi <strong>{{ $title }}</strong> sedang kami siapkan dalam tampilan baru.
                        Untuk sementara, silakan hubungi kanal resmi rumah sakit di bawah ini.
                    </p>
                </div>
                <div class="coming-soon__actions">
                    <a href="{{ $hospital['contact']['whatsapp_href'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--whatsapp">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i>
                        WhatsApp Info Layanan
                        <span class="visually-hidden">(tab baru)</span>
                    </a>
                    <a href="{{ $hospital['contact']['phone_href'] }}" class="btn-rs btn-rs--outline">
                        <i class="bi bi-telephone" aria-hidden="true"></i>
                        {{ $hospital['contact']['phone'] }}
                    </a>
                    <a href="{{ route('home') }}" class="btn-rs btn-rs--ghost">Kembali ke beranda</a>
                </div>
            </div>
        </div>
    </section>
@endsection
