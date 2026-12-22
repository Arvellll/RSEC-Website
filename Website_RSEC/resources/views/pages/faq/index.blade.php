@extends('layouts.app')

@section('title', 'Tanya Jawab (FAQ)')
@section('meta_description', "Jawaban atas pertanyaan yang sering diajukan seputar pendaftaran, rawat jalan, rawat inap, IGD, dan layanan penunjang di {$hospital['name']}.")

@php($contact = $hospital['contact'])

@section('content')

    <x-page-hero eyebrow="Informasi" title="Tanya Jawab (FAQ)"
                 lead="Jawaban singkat atas pertanyaan yang paling sering diajukan pasien dan keluarga, mulai dari pendaftaran hingga layanan penunjang."
                 :crumbs="['Informasi' => null, 'Tanya Jawab (FAQ)' => null]"
                 image="images/hero/pelayanan.jpg" icon="question-circle">
        <x-slot:panel label="Topik pertanyaan">
            <h2>{{ $total }} pertanyaan</h2>
            <ul class="tariff-hero-cats">
                @foreach ($groups as $group)
                    <li><a href="#faq-{{ $group['key'] }}"><i class="bi bi-{{ $group['icon'] }}" aria-hidden="true"></i>{{ $group['label'] }}</a></li>
                @endforeach
            </ul>
        </x-slot:panel>
    </x-page-hero>

    @php($terms = collect($groups)->mapWithKeys(fn ($g) => [$g['key'] => collect($g['items'])->pluck('search')])->all())
    <section class="section section--tight faq"
             x-data="{ q: '', terms: @js($terms),
                       hit(s) { return !this.q.trim() || s.includes(this.q.toLowerCase().trim()) },
                       has(key) { return this.terms[key].some(s => this.hit(s)) },
                       get none() { return Object.keys(this.terms).every(k => !this.has(k)) } }">
        <div class="container">
            <div class="faq__layout">
                {{-- Navigasi topik (menempel saat digulir di layar lebar) --}}
                <nav class="faq-nav" aria-label="Topik pertanyaan">
                    <div class="tariff-search">
                        <label for="faq-q" class="visually-hidden">Cari pertanyaan</label>
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input id="faq-q" type="search" class="input-rs" x-model="q"
                               placeholder="Cari, mis. rujukan, puasa, jam besuk" autocomplete="off">
                    </div>
                    <ul class="faq-nav__list">
                        @foreach ($groups as $group)
                            <li x-show="has(@js($group['key']))">
                                <a href="#faq-{{ $group['key'] }}">
                                    <i class="bi bi-{{ $group['icon'] }}" aria-hidden="true"></i>
                                    <span>{{ $group['label'] }}</span>
                                    <span class="faq-nav__count">{{ count($group['items']) }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div class="faq__content">
                    @foreach ($groups as $group)
                        <div class="faq-group" id="faq-{{ $group['key'] }}" x-show="has(@js($group['key']))"
                             aria-labelledby="faq-{{ $group['key'] }}-title" role="region">
                            <h2 class="faq-group__title" id="faq-{{ $group['key'] }}-title">
                                <span class="icon-tile icon-tile--sm icon-tile--rose" aria-hidden="true">
                                    <i class="bi bi-{{ $group['icon'] }}"></i>
                                </span>
                                {{ $group['label'] }}
                            </h2>

                            <div class="svc-faq__list faq-group__list">
                                @foreach ($group['items'] as $item)
                                    <details class="svc-faq__item" id="{{ $item['id'] }}" x-show="hit(@js($item['search']))"
                                             @if ($loop->parent->first && $loop->first) open @endif>
                                        <summary>
                                            {{ $item['q'] }}
                                            <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                        </summary>
                                        <p>{{ $item['a'] }}</p>
                                        @if ($item['link'])
                                            <a href="{{ $item['link']['url'] }}" class="link-arrow faq-group__more">
                                                {{ $item['link']['label'] }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                    </details>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <p class="tariff-empty" x-show="none" x-cloak role="status">
                        Pertanyaan tidak ditemukan. Coba kata kunci lain atau tanyakan langsung kepada kami.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== Masih ada pertanyaan --}}
    <section class="section section--tight" aria-labelledby="faq-cta-title">
        <div class="container">
            <div class="faq-cta">
                <span class="icon-tile icon-tile--lg icon-tile--rose" aria-hidden="true"><i class="bi bi-chat-dots"></i></span>
                <div class="faq-cta__body">
                    <h2 id="faq-cta-title">Belum menemukan jawaban?</h2>
                    <p>Petugas info layanan siap membantu pada jam kerja. Untuk keadaan gawat darurat, langsung datang ke IGD.</p>
                </div>
                <div class="faq-cta__actions">
                    <a href="{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--whatsapp btn-rs--lg">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i> Tanya via WhatsApp
                        <span class="visually-hidden">(tab baru)</span>
                    </a>
                    <a href="{{ $contact['phone_href'] }}" class="btn-rs btn-rs--line btn-rs--lg">
                        <i class="bi bi-telephone" aria-hidden="true"></i> {{ $contact['phone'] }}
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
