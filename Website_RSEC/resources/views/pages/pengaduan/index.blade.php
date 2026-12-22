@extends('layouts.app')

@section('title', 'Pengaduan')
@section('meta_description', "Informasi dan kanal pengaduan resmi layanan {$hospital['name']}.")

@php($contact = $hospital['contact'])
@php($complaint = $hospital['external']['complaint'])

@section('content')

    <x-page-hero eyebrow="Informasi" title="Informasi & Pengaduan"
                 lead="Jika Anda memerlukan informasi lebih lanjut atau ingin menyampaikan pengaduan, silakan hubungi kami melalui saluran resmi yang tersedia. Kami berkomitmen untuk memberikan pelayanan terbaik bagi Anda."
                 :crumbs="['Informasi' => null, 'Pengaduan' => null]"
                 image="images/hero/pelayanan.jpg" icon="chat-square-text" />

    <section class="section complaint" aria-labelledby="complaint-title">
        <div class="container">
            <x-section-heading eyebrow="Saluran resmi" title="Hubungi kami" id="complaint-title" align="center" />

            <div class="complaint__grid">
                <article class="card-rs card-rs--interactive complaint-channel">
                    <span class="icon-tile icon-tile--lg icon-tile--rose" aria-hidden="true">
                        <i class="bi bi-megaphone"></i>
                    </span>
                    <h3 class="complaint-channel__title">Pengaduan</h3>
                    <p class="complaint-channel__text">
                        Sampaikan keluhan, kritik, atau saran atas pelayanan rumah sakit
                        melalui {{ $complaint['label'] }}.
                    </p>
                    <a href="{{ $complaint['url'] }}" target="_blank" rel="noopener"
                       class="btn-rs btn-rs--primary btn-rs--lg complaint-channel__cta">
                        Kirim pengaduan
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        <span class="visually-hidden">(tab baru)</span>
                    </a>
                </article>

                <article class="card-rs card-rs--interactive complaint-channel">
                    <span class="icon-tile icon-tile--lg complaint-channel__icon--wa" aria-hidden="true">
                        <i class="bi bi-whatsapp"></i>
                    </span>
                    <h3 class="complaint-channel__title">Info Layanan</h3>
                    <p class="complaint-channel__text">
                        Tanyakan jadwal, ketersediaan kamar, dan layanan lainnya melalui
                        WhatsApp <strong>{{ $contact['whatsapp'] }}</strong>.
                    </p>
                    <a href="{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener"
                       class="btn-rs btn-rs--whatsapp btn-rs--lg complaint-channel__cta">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i>
                        Chat WhatsApp
                        <span class="visually-hidden">(tab baru)</span>
                    </a>
                </article>
            </div>
        </div>
    </section>
@endsection
