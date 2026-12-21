@extends('layouts.app')

@section('title', 'Berita & Artikel')
@section('meta_description', "Berita kegiatan, pengumuman, dan artikel kesehatan dari {$hospital['name']}.")

@php
    $filterUrl = fn (?string $slug) => route('berita.index', array_filter(['kategori' => $slug, 'q' => $query ?: null]));
@endphp

@section('content')

    {{-- ===================================================== Header --}}
    <header class="page-header page-hero">
        <div class="page-hero__bg" aria-hidden="true">
            <x-photo src="images/hero/slide-gedung.jpg" alt="" icon="building" sizes="100vw" eager />
        </div>

        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb-rs">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li aria-current="page">Berita</li>
                </ol>
            </nav>

            <div class="page-hero__grid">
                <div>
                    <p class="page-hero__eyebrow">Berita &amp; Artikel</p>
                    <h1>Kabar terbaru dari rumah sakit</h1>
                    <p class="page-hero__lead">
                        Kegiatan, pengumuman layanan, dan artikel kesehatan dari {{ $hospital['name'] }}.
                    </p>

                    <form class="news-search" action="{{ route('berita.index') }}" method="get" role="search">
                        <label for="news-search" class="visually-hidden">Cari berita</label>
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input id="news-search" type="search" name="q" value="{{ $query }}"
                               placeholder="Cari judul berita atau artikel" autocomplete="off">
                        @if ($category)
                            <input type="hidden" name="kategori" value="{{ $category }}">
                        @endif
                        <button type="submit" class="btn-rs btn-rs--primary">Cari</button>
                    </form>
                </div>

                <aside class="page-hero__panel" aria-label="Kategori berita">
                    <h2>Kategori</h2>
                    <ul class="news-hero-cats">
                        @foreach ($categories as $slug => $label)
                            <li>
                                <a href="{{ route('berita.index', ['kategori' => $slug]) }}">
                                    <span>{{ $label }}</span>
                                    <strong>{{ $counts[$slug] ?? 0 }}</strong>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>
    </header>

    <section class="section news-list" aria-labelledby="news-list-title">
        <div class="container">
            <h2 id="news-list-title" class="visually-hidden">Daftar berita</h2>

            <x-demo-notice class="mb-5">
                Berita di halaman ini adalah <strong>contoh tata letak (DEMO)</strong>, bukan informasi resmi.
                Berita resmi akan tampil otomatis setelah dipublikasikan melalui dashboard admin.
            </x-demo-notice>

            {{-- Filter kategori --}}
            <nav class="news-filter" aria-label="Filter kategori berita">
                <ul>
                    <li>
                        <a href="{{ $filterUrl(null) }}" @class(['news-filter__chip', 'is-active' => ! $category])
                           @if (! $category) aria-current="page" @endif>
                            Semua <span>{{ $total }}</span>
                        </a>
                    </li>
                    @foreach ($categories as $slug => $label)
                        <li>
                            <a href="{{ $filterUrl($slug) }}" @class(['news-filter__chip', 'is-active' => $category === $slug])
                               @if ($category === $slug) aria-current="page" @endif>
                                {{ $label }} <span>{{ $counts[$slug] ?? 0 }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if ($query !== '')
                    <p class="news-filter__result" role="status">
                        {{ $posts->count() }} hasil untuk &ldquo;{{ $query }}&rdquo;
                        <a href="{{ route('berita.index', array_filter(['kategori' => $category])) }}">Hapus pencarian</a>
                    </p>
                @endif
            </nav>

            {{-- Berita utama --}}
            @if ($featured)
                <article class="news-featured">
                    <x-photo class="news-featured__media"
                             :src="$featured['image']"
                             :alt="$featured['title']"
                             label="Foto berita"
                             icon="newspaper"
                             sizes="(min-width: 992px) 55vw, 100vw" />

                    <div class="news-featured__body">
                        <div class="news-card__meta">
                            <span class="news-card__category">{{ $featured['category'] }}</span>
                            <time datetime="{{ $featured['date']->toDateString() }}">
                                {{ $featured['date']->locale('id')->translatedFormat('j F Y') }}
                            </time>
                            <span class="badge-rs badge-rs--demo">DEMO</span>
                        </div>
                        <h3 class="news-featured__title">
                            <a href="{{ $featured['url'] }}" class="stretched-link link-plain">{{ $featured['title'] }}</a>
                        </h3>
                        <p>{{ $featured['excerpt'] }}</p>
                        <span class="btn-rs btn-rs--line news-featured__more" aria-hidden="true">
                            Baca selengkapnya <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>
                </article>
            @endif

            {{-- Grid berita --}}
            @if ($posts->isNotEmpty())
                <ul class="news-grid">
                    @foreach ($posts as $post)
                        <li><x-news-card :post="$post" /></li>
                    @endforeach
                </ul>
            @elseif (! $featured)
                <div class="news-empty">
                    <i class="bi bi-newspaper" aria-hidden="true"></i>
                    <h3>Belum ada berita yang cocok</h3>
                    <p>Coba kata kunci lain atau lihat semua kategori.</p>
                    <a href="{{ route('berita.index') }}" class="btn-rs btn-rs--line">Lihat semua berita</a>
                </div>
            @endif
        </div>
    </section>

@endsection
