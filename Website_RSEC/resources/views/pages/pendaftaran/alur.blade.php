@extends('layouts.app')

@section('title', 'Alur Pendaftaran')
@section('meta_description', "Cara mendaftar dan alur pelayanan pasien umum, BPJS, gawat darurat, dan rawat inap di {$hospital['name']}.")

@section('content')

    <x-page-hero eyebrow="Pendaftaran" title="Alur Pendaftaran"
                 lead="Cara mendaftar dan langkah yang Anda lalui dari datang hingga pulang, untuk pasien umum, BPJS, gawat darurat, dan rawat inap."
                 :crumbs="['Pendaftaran' => null, 'Alur Pendaftaran' => null]"
                 image="images/hero/slide-pelayanan.jpg" icon="signpost-split">
        <a href="#alur" class="btn-rs btn-rs--glass btn-rs--lg page-hero__actions-link">
            <i class="bi bi-signpost-split" aria-hidden="true"></i> Lihat alur pasien
        </a>
        <x-slot:panel label="Jam pendaftaran">
            <h2>Loket pendaftaran rawat jalan</h2>
            <dl>
                @foreach ($hours as $row)
                    <div class="page-hero__row">
                        <i class="bi bi-{{ $row['icon'] }}" aria-hidden="true"></i>
                        <div><dt>{{ $row['label'] }}</dt><dd>{{ $row['value'] }}</dd></div>
                    </div>
                @endforeach
                <div class="page-hero__row">
                    <i class="bi bi-heart-pulse" aria-hidden="true"></i>
                    <div><dt>IGD</dt><dd>24 jam, setiap hari</dd></div>
                </div>
            </dl>
        </x-slot:panel>
    </x-page-hero>

    {{-- ===================================================== Cara mendaftar --}}
    <section class="section section--tight" aria-labelledby="channels-title">
        <div class="container">
            <x-section-heading eyebrow="Langkah pertama" title="Cara mendaftar" id="channels-title" align="split">
                Pilih cara yang paling mudah bagi Anda. Daftar online membuat Anda tidak perlu mengantre lama di loket.
            </x-section-heading>

            <ol class="svc-index">
                @foreach ($channels as $channel)
                    <li>
                        <a href="{{ $channel['href'] }}" class="svc-index__item"
                           @if (! empty($channel['external'])) target="_blank" rel="noopener" @endif>
                            <span class="svc-index__num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="svc-index__icon" aria-hidden="true"><i class="bi bi-{{ $channel['icon'] }}"></i></span>
                            <span class="svc-index__body">
                                <span class="svc-index__title">{{ $channel['title'] }}</span>
                                <span class="svc-index__text">{{ $channel['text'] }}</span>
                            </span>
                            <i class="bi bi-arrow-up-right svc-index__arrow" aria-hidden="true"></i>
                            @if (! empty($channel['external']))<span class="visually-hidden">(tab baru)</span>@endif
                        </a>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ===================================================== Alur per jenis pasien --}}
    <section class="section section--tinted flow" id="alur" aria-labelledby="flow-title"
             x-data="{ tab: @js(array_key_first($flows)), keys: @js(array_keys($flows)),
                       step(d) { const i = (this.keys.indexOf(this.tab) + d + this.keys.length) % this.keys.length; this.tab = this.keys[i]; this.$nextTick(() => document.getElementById('flow-tab-' + this.tab).focus()); } }">
        <div class="container">
            <x-section-heading eyebrow="Alur pasien" title="Dari datang hingga pulang" id="flow-title" />

            <div class="calc-tabs flow-tabs" role="tablist" aria-label="Jenis pasien">
                @foreach ($flows as $key => $flow)
                    <button type="button" role="tab" class="calc-tabs__tab" id="flow-tab-{{ $key }}"
                            aria-controls="flow-panel-{{ $key }}"
                            :aria-selected="tab === '{{ $key }}'" :tabindex="tab === '{{ $key }}' ? 0 : -1"
                            @if ($loop->first) aria-selected="true" @else aria-selected="false" tabindex="-1" @endif
                            @click="tab = '{{ $key }}'" @keydown.arrow-right.prevent="step(1)" @keydown.arrow-left.prevent="step(-1)">
                        <i class="bi bi-{{ $flow['icon'] }}" aria-hidden="true"></i>{{ $flow['label'] }}
                    </button>
                @endforeach
            </div>

            @foreach ($flows as $key => $flow)
                <div class="flow-panel" role="tabpanel" id="flow-panel-{{ $key }}" aria-labelledby="flow-tab-{{ $key }}"
                     x-show="tab === '{{ $key }}'" @unless ($loop->first) x-cloak @endunless>
                    <div class="flow-panel__main">
                        <p class="flow-panel__lead">{{ $flow['lead'] }}</p>

                        <ol class="flow-steps">
                            @foreach ($flow['steps'] as $step)
                                <li class="flow-step">
                                    <span class="flow-step__num" aria-hidden="true">{{ $loop->iteration }}</span>
                                    <div>
                                        <h3>{{ $step['title'] }}</h3>
                                        <p>{{ $step['text'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <aside class="flow-panel__aside" aria-label="Dokumen {{ $flow['label'] }}">
                        <h3>Yang perlu dibawa</h3>
                        <ul class="reg-aside__list">
                            @foreach ($flow['bring'] as $item)
                                <li><i class="bi bi-check-lg" aria-hidden="true"></i>{{ $item }}</li>
                            @endforeach
                        </ul>

                        @if ($flow['note'])
                            <p @class(['flow-panel__note', 'flow-panel__note--danger' => $key === 'igd'])>
                                <i class="bi bi-info-circle" aria-hidden="true"></i>{{ $flow['note'] }}
                            </p>
                        @endif

                        <div class="flow-panel__actions">
                            @if ($key === 'igd')
                                <a href="{{ $hospital['contact']['phone_href'] }}" class="btn-rs btn-rs--emergency">
                                    <i class="bi bi-telephone-fill" aria-hidden="true"></i> {{ $hospital['contact']['phone'] }}
                                </a>
                            @elseif (isset($flow['link']))
                                <a href="{{ route($flow['link']['route']) }}" class="btn-rs btn-rs--line">
                                    {{ $flow['link']['label'] }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            @else
                                <a href="{{ route('pendaftaran.janji-temu') }}" class="btn-rs btn-rs--primary">
                                    <i class="bi bi-calendar2-check" aria-hidden="true"></i> Buat janji temu
                                </a>
                            @endif
                        </div>
                    </aside>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===================================================== FAQ --}}
    <section class="section section--tight svc-faq" aria-labelledby="flow-faq-title">
        <div class="container">
            <div class="row gy-5 gx-lg-8">
                <div class="col-lg-4">
                    <span class="eyebrow">Tanya jawab</span>
                    <h2 id="flow-faq-title">Pertanyaan seputar pendaftaran</h2>
                    <p class="text-muted-rs">Masih bingung? Petugas info layanan siap membantu pada jam kerja.</p>
                    <a href="{{ $hospital['contact']['whatsapp_href'] }}" target="_blank" rel="noopener" class="btn-rs btn-rs--whatsapp">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i> Tanya via WhatsApp
                        <span class="visually-hidden">(tab baru)</span>
                    </a>
                </div>
                <div class="col-lg-8">
                    <div class="svc-faq__list">
                        @foreach ($faqs as $faq)
                            <details class="svc-faq__item" @if ($loop->first) open @endif>
                                <summary>
                                    {{ $faq['q'] }}
                                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                </summary>
                                <p>{{ $faq['a'] }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
