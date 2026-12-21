@extends('layouts.app')

@section('title', 'Tarif Layanan')
@section('meta_description', "Perkiraan tarif layanan {$hospital['name']}: kebidanan & kandungan, konsultasi, rawat inap, dan penunjang medik.")

@php
    $rupiah = fn (int $n) => 'Rp'.number_format($n, 0, ',', '.');
@endphp

@section('content')

    <x-page-hero eyebrow="Informasi biaya" title="Tarif Layanan"
                 lead="Perkiraan biaya untuk pasien umum. Pasien BPJS Kesehatan dengan rujukan sesuai prosedur tidak dikenakan biaya untuk layanan yang dijamin."
                 :crumbs="['Informasi' => null, 'Tarif Layanan' => null]"
                 image="images/hero/slide-gedung.jpg" icon="receipt">
        <x-slot:panel label="Kategori tarif">
            <h2>Kategori</h2>
            <ul class="tariff-hero-cats">
                @foreach ($categories as $cat)
                    <li><a href="#tarif-{{ $cat['key'] }}"><i class="bi bi-{{ $cat['icon'] }}" aria-hidden="true"></i>{{ $cat['label'] }}</a></li>
                @endforeach
            </ul>
        </x-slot:panel>
    </x-page-hero>

    @php($terms = collect($categories)->mapWithKeys(fn ($c) => [$c['key'] => collect($c['items'])->pluck('search')])->all())
    <section class="section section--tight tariff"
             x-data="{ q: '', terms: @js($terms),
                       hit(s) { return !this.q.trim() || s.includes(this.q.toLowerCase().trim()) },
                       has(key) { return this.terms[key].some(s => this.hit(s)) },
                       get none() { return Object.keys(this.terms).every(k => !this.has(k)) } }">
        <div class="container">
            <div class="tariff-tools">
                <div class="tariff-search">
                    <label for="tariff-q" class="visually-hidden">Cari layanan</label>
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input id="tariff-q" type="search" class="input-rs" x-model="q" placeholder="Cari layanan, mis. persalinan, USG, rawat inap" autocomplete="off">
                </div>
                @if ($tarif['demo'])
                    <x-demo-notice>Semua angka di halaman ini contoh (DEMO), bukan tarif resmi rumah sakit.</x-demo-notice>
                @endif
            </div>

            @foreach ($categories as $cat)
                <div class="tariff-group" id="tarif-{{ $cat['key'] }}" x-show="has(@js($cat['key']))">
                    <h2 class="tariff-group__title">
                        <i class="bi bi-{{ $cat['icon'] }}" aria-hidden="true"></i>{{ $cat['label'] }}
                    </h2>
                    <table class="tariff-table">
                        <thead class="visually-hidden">
                            <tr><th scope="col">Layanan</th><th scope="col">Tarif</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($cat['items'] as $item)
                                <tr x-show="hit(@js($item['search']))">
                                    <th scope="row">
                                        {{ $item['name'] }}
                                        <span>{{ $item['unit'] }}</span>
                                    </th>
                                    <td>
                                        @isset($item['max'])
                                            {{ $rupiah($item['price']) }} – {{ $rupiah($item['max']) }}
                                        @else
                                            {{ $rupiah($item['price']) }}
                                        @endisset
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach

            <p class="tariff-empty" x-show="none" x-cloak role="status">
                Layanan tidak ditemukan. Tanyakan ke petugas info layanan.
            </p>

            <div class="tariff-notes">
                <h2>Catatan</h2>
                <ul>
                    @foreach ($tarif['notes'] as $note)
                        <li>{{ $note }}</li>
                    @endforeach
                </ul>
                <p>
                    @if ($tarif['regulation'])
                        Dasar tarif: {{ $tarif['regulation'] }}.
                    @endif
                    Diperbarui {{ $updatedAt->translatedFormat('j F Y') }}.
                </p>
            </div>
        </div>
    </section>

@endsection
