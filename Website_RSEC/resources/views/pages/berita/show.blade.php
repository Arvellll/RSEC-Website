@extends('layouts.app')

@section('title', $post['title'])
@section('meta_description', $post['excerpt'])

@php
    $shareUrl = urlencode($post['url']);
    $shareText = urlencode($post['title']);
@endphp

@section('content')

    <article class="news-article">
        {{-- ===================================================== Judul --}}
        <header class="page-header news-article__header">
            <div class="container">
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb-rs">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('berita.index') }}">Berita</a></li>
                        <li aria-current="page">{{ $post['category'] }}</li>
                    </ol>
                </nav>

                <div class="news-article__intro">
                    <div class="news-card__meta">
                        <a href="{{ route('berita.index', ['kategori' => $post['category_slug']]) }}" class="news-card__category">{{ $post['category'] }}</a>
                        <time datetime="{{ $post['date']->toDateString() }}">
                            {{ $post['date']->locale('id')->translatedFormat('l, j F Y') }}
                        </time>
                        <span class="badge-rs badge-rs--demo">DEMO</span>
                    </div>
                    <h1>{{ $post['title'] }}</h1>
                    <p class="news-article__lead">{{ $post['excerpt'] }}</p>
                </div>
            </div>
        </header>

        <div class="container">
            <x-photo class="news-article__media"
                     :src="$post['image']"
                     :alt="$post['title']"
                     label="Foto berita"
                     icon="newspaper"
                     sizes="(min-width: 1200px) 1140px, 100vw"
                     eager />

            <div class="news-article__layout">
                {{-- Bagikan --}}
                <aside class="news-share" aria-label="Bagikan berita"
                       x-data="{ copied: false, copy() { navigator.clipboard.writeText('{{ $post['url'] }}').then(() => { this.copied = true; setTimeout(() => this.copied = false, 2000) }) } }">
                    <span class="news-share__label">Bagikan</span>
                    <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener"
                       aria-label="Bagikan ke WhatsApp (tab baru)"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"
                       aria-label="Bagikan ke Facebook (tab baru)"><i class="bi bi-facebook" aria-hidden="true"></i></a>
                    <a href="https://x.com/intent/post?url={{ $shareUrl }}&amp;text={{ $shareText }}" target="_blank" rel="noopener"
                       aria-label="Bagikan ke X (tab baru)"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
                    <button type="button" @click="copy()" :aria-label="copied ? 'Tautan tersalin' : 'Salin tautan'" aria-label="Salin tautan">
                        <i class="bi bi-link-45deg" :class="{ 'bi-check2': copied, 'bi-link-45deg': !copied }" aria-hidden="true"></i>
                    </button>
                    <span class="visually-hidden" role="status" x-text="copied ? 'Tautan tersalin' : ''"></span>
                </aside>

                {{-- Isi berita --}}
                <div class="news-article__body">
                    <x-demo-notice class="mb-5">
                        Ini adalah <strong>contoh berita (DEMO)</strong>, bukan informasi resmi rumah sakit.
                    </x-demo-notice>

                    @foreach ($post['body'] as [$type, $content])
                        @switch($type)
                            @case('h2')
                                <h2>{{ $content }}</h2>
                                @break
                            @case('ul')
                                <ul>
                                    @foreach ($content as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                                @break
                            @case('quote')
                                <blockquote><p>{{ $content }}</p></blockquote>
                                @break
                            @default
                                <p>{{ $content }}</p>
                        @endswitch
                    @endforeach

                    <footer class="news-article__footer">
                        <a href="{{ route('berita.index') }}" class="link-arrow">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke semua berita
                        </a>
                    </footer>
                </div>
            </div>
        </div>
    </article>

    {{-- ===================================================== Berita lainnya --}}
    @if ($related->isNotEmpty())
        <section class="section section--tinted news-related" aria-labelledby="related-title">
            <div class="container">
                <x-section-heading eyebrow="Baca juga" title="Berita lainnya" id="related-title" align="split">
                    <x-slot:action>
                        <a href="{{ route('berita.index') }}" class="btn-rs btn-rs--line">
                            Semua berita <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </x-slot:action>
                </x-section-heading>

                <ul class="news-grid">
                    @foreach ($related as $item)
                        <li><x-news-card :post="$item" /></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

@endsection
