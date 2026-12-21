@extends('layouts.app')

@section('title', 'Tentang Rumah Sakit')
@section('meta_description', "Profil {$hospital['name']}: rumah sakit umum daerah kelas {$hospital['class']} milik {$hospital['owner']}. Visi, misi, motto, dan nilai dasar RSEC.")

@section('content')

    {{-- ===================================================== Header --}}
    {{-- Varian --full: setinggi layar agar foto gedung tampil utuh --}}
    <header class="page-header page-hero page-hero--full">
        <div class="page-hero__bg" aria-hidden="true">
            <x-photo src="images/hero/gedung.jpg" alt="" icon="building" sizes="100vw" eager />
        </div>

        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb-rs">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li>Profil</li>
                    <li aria-current="page">Tentang Rumah Sakit</li>
                </ol>
            </nav>

            <div class="page-hero__grid">
                <div>
                    <p class="page-hero__eyebrow">Tentang kami</p>
                    <h1>{{ $hospital['name'] }}</h1>
                    <p class="page-hero__lead">
                        Rumah sakit umum daerah kelas {{ $hospital['class'] }} milik {{ $hospital['owner'] }}
                        yang melayani warga Surabaya, dengan fokus pada keselamatan pasien dan mutu pelayanan.
                    </p>
                    <div class="page-hero__actions">
                        <a href="#visi-misi" class="btn-rs btn-rs--primary btn-rs--lg">
                            <i class="bi bi-bullseye" aria-hidden="true"></i>
                            Visi &amp; Misi
                        </a>
                        <a href="#nilai-dasar" class="btn-rs btn-rs--glass btn-rs--lg">Nilai Dasar RSEC</a>
                    </div>
                </div>

                <aside class="page-hero__panel" aria-label="Motto rumah sakit">
                    <h2><i class="bi bi-shield-plus" aria-hidden="true"></i> Motto</h2>
                    <p class="page-hero__quote">&ldquo;{{ $hospital['motto'] }}&rdquo;</p>
                </aside>
            </div>
        </div>
    </header>

    {{-- ===================================================== Profil singkat --}}
    <section class="section section--tight about-profile" aria-labelledby="about-profile-title">
        <div class="container">
            <div class="row gy-6 gx-lg-8 align-items-center">
                <div class="col-lg-6">
                    <span class="eyebrow">Profil singkat</span>
                    <h2 id="about-profile-title">Rumah sakit daerah yang dekat dengan warga</h2>
                    <p class="lead-rs">
                        {{ $hospital['legal_name'] }} berlokasi di {{ $hospital['contact']['address'] }}, {{ $hospital['contact']['city'] }}.
                    </p>
                    <p>
                        Kami menyediakan {{ $hospital['stats'][1]['value'] }} klinik rawat jalan, Instalasi Gawat Darurat 24 jam,
                        dan {{ $hospital['stats'][0]['value'] }} tempat tidur rawat inap, dengan layanan unggulan
                        kesehatan ibu dan anak.
                    </p>
                </div>

                <div class="col-lg-6">
                    <dl class="about-stats">
                        @foreach ($hospital['stats'] as $stat)
                            <div class="about-stats__item">
                                <span class="icon-tile icon-tile--sm" aria-hidden="true"><i class="bi bi-{{ $stat['icon'] }}"></i></span>
                                <dt>{{ $stat['label'] }}</dt>
                                <dd>
                                    <span aria-hidden="true" data-count-up="{{ $stat['value'] }}">{{ number_format($stat['value'], 0, ',', '.') }}</span>
                                    <span class="visually-hidden">{{ number_format($stat['value'], 0, ',', '.') }}</span>
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== Visi & Misi --}}
    <section class="section section--tinted about-vm" id="visi-misi" aria-labelledby="about-vm-title">
        <div class="container">
            <x-section-heading eyebrow="Arah kami" title="Visi & Misi" id="about-vm-title" align="center" />

            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <article class="about-vision">
                        <span class="icon-tile icon-tile--lg" aria-hidden="true"><i class="bi bi-eye"></i></span>
                        <h3>Visi</h3>
                        <blockquote>
                            <p>&ldquo;{{ $hospital['vision'] }}&rdquo;</p>
                        </blockquote>
                    </article>
                </div>

                <div class="col-lg-7">
                    <article class="about-mission">
                        <h3><i class="bi bi-flag" aria-hidden="true"></i> Misi</h3>
                        <ol>
                            @foreach ($hospital['missions'] as $mission)
                                <li>
                                    <span class="about-mission__num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span>{{ $mission }}.</span>
                                </li>
                            @endforeach
                        </ol>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== Nilai dasar --}}
    <section class="section about-values" id="nilai-dasar" aria-labelledby="about-values-title">
        <div class="container">
            <x-section-heading eyebrow="Budaya kerja" title="Nilai Dasar RSEC" id="about-values-title" align="center">
                Empat nilai yang menjadi pegangan setiap insan {{ $hospital['short_name'] }} dalam melayani.
            </x-section-heading>

            <ul class="about-values__grid">
                @foreach ($hospital['values'] as $value)
                    <li class="about-value">
                        <span class="about-value__letter" aria-hidden="true">{{ $value['letter'] }}</span>
                        <i class="bi bi-{{ $value['icon'] }} about-value__icon" aria-hidden="true"></i>
                        <h3>{{ $value['name'] }}</h3>
                        <p>{{ $value['description'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===================================================== Filosofi nama --}}
    <section class="section section--tight section--tinted about-philosophy" aria-labelledby="about-philosophy-title">
        <div class="container">
            <div class="row gy-5 gx-lg-8 align-items-center">
                <div class="col-lg-5">
                    <span class="eyebrow">Filosofi</span>
                    <h2 id="about-philosophy-title">Makna nama &ldquo;Eka Candrarini&rdquo;</h2>
                    <p class="lead-rs">{{ $hospital['philosophy_summary'] }}</p>
                </div>
                <div class="col-lg-7">
                    <dl class="about-philosophy__terms">
                        @foreach ($hospital['philosophy'] as $item)
                            <div class="about-philosophy__term">
                                <dt>
                                    <span class="about-philosophy__word">{{ $item['term'] }}</span>
                                    <span class="about-philosophy__meaning">{{ $item['meaning'] }}</span>
                                </dt>
                                <dd>{{ $item['text'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== Profil lainnya --}}
    @if ($profileLinks->isNotEmpty())
        <section class="section section--tight about-more" aria-labelledby="about-more-title">
            <div class="container">
                <x-section-heading eyebrow="Profil" title="Kenali kami lebih jauh" id="about-more-title" />

                <ul class="about-more__grid">
                    @foreach ($profileLinks as $link)
                        <li>
                            <a href="{{ route($link['route'], $link['params'] ?? []) }}" class="about-more__link">
                                <span>{{ $link['label'] }}</span>
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

@endsection
