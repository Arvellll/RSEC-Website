@extends('layouts.app')

@section('title', 'E-Book & Dokumen')
@section('meta_description', "Unduh e-book dan dokumen publik {$hospital['name']}: keselamatan pasien, peningkatan mutu, manajemen risiko, etik, dan standar pelayanan publik.")

@section('content')

    <x-page-hero eyebrow="Informasi" title="E-Book & Dokumen"
                 lead="Dokumen resmi rumah sakit yang terbuka untuk publik: program, surat keputusan, panduan, dan standar pelayanan. Baca langsung atau unduh dalam format PDF."
                 :crumbs="['Informasi' => null, 'E-Book & Dokumen' => null]"
                 image="images/hero/gedung.jpg" icon="journal-text">
        <x-slot:panel label="Kategori dokumen">
            <h2>{{ $total }} dokumen</h2>
            <ul class="tariff-hero-cats">
                @foreach ($groups as $group)
                    <li><a href="#dokumen-{{ $group['key'] }}"><i class="bi bi-{{ $group['icon'] }}" aria-hidden="true"></i>{{ $group['label'] }}</a></li>
                @endforeach
            </ul>
        </x-slot:panel>
    </x-page-hero>

    @php($terms = collect($groups)->mapWithKeys(fn ($g) => [$g['key'] => collect($g['documents'])->pluck('search')])->all())
    <section class="section section--tight ebook"
             x-data="{ q: '', terms: @js($terms),
                       hit(s) { return !this.q.trim() || s.includes(this.q.toLowerCase().trim()) },
                       has(key) { return this.terms[key].some(s => this.hit(s)) },
                       get none() { return Object.keys(this.terms).every(k => !this.has(k)) } }">
        <div class="container">
            <div class="tariff-tools">
                <div class="tariff-search">
                    <label for="ebook-q" class="visually-hidden">Cari dokumen</label>
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input id="ebook-q" type="search" class="input-rs" x-model="q"
                           placeholder="Cari dokumen, mis. keselamatan pasien, PMKP, SK" autocomplete="off">
                </div>
            </div>

            @foreach ($groups as $group)
                <div class="ebook-group" id="dokumen-{{ $group['key'] }}" x-show="has(@js($group['key']))">
                    <h2 class="tariff-group__title">
                        <i class="bi bi-{{ $group['icon'] }}" aria-hidden="true"></i>{{ $group['label'] }}
                    </h2>

                    <ul class="ebook-list">
                        @foreach ($group['documents'] as $doc)
                            <li class="ebook-item" x-show="hit(@js($doc['search']))">
                                <span class="icon-tile icon-tile--rose ebook-item__icon" aria-hidden="true">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </span>
                                <div class="ebook-item__body">
                                    <h3 class="ebook-item__title">{{ $doc['title'] }}</h3>
                                    <p class="ebook-item__meta">
                                        PDF · {{ $hospital['name'] }} ·
                                        <time datetime="{{ $doc['date']->toDateString() }}">{{ $doc['date']->translatedFormat('j F Y') }}</time>
                                    </p>
                                </div>
                                <div class="ebook-item__actions">
                                    <a href="{{ $doc['view_url'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--line">
                                        <i class="bi bi-eye" aria-hidden="true"></i> Lihat
                                        <span class="visually-hidden">{{ $doc['title'] }} (tab baru)</span>
                                    </a>
                                    <a href="{{ $doc['download_url'] }}" class="btn-rs btn-rs--primary">
                                        <i class="bi bi-download" aria-hidden="true"></i> Unduh
                                        <span class="visually-hidden">{{ $doc['title'] }} (PDF)</span>
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <p class="tariff-empty" x-show="none" x-cloak role="status">
                Dokumen tidak ditemukan. Coba kata kunci lain.
            </p>
        </div>
    </section>

@endsection
