{{--
    Jendela pencarian situs ("Anda cari apa?"). Dibuka lewat
    $store.search.show($el) atau Ctrl/⌘ + K. Logika: resources/js/modules/site-search.js
--}}
@php
    $hospital = config('hospital');
    $suggestions = ['Kandungan', 'Anak', 'Gigi', 'Jantung', 'Mata', 'Tumbuh kembang'];
    $quick = [
        ['label' => 'Jadwal Dokter', 'icon' => 'calendar2-week', 'url' => route('informasi.jadwal-dokter')],
        ['label' => 'Daftar Online eHealth', 'icon' => 'phone', 'url' => $hospital['external']['registration']['url'], 'external' => true, 'tone' => 'green'],
        ['label' => 'Semua Pelayanan', 'icon' => 'hospital', 'url' => route('pelayanan.index')],
        ['label' => 'Darurat '.$hospital['contact']['phone'], 'icon' => 'telephone-plus', 'url' => $hospital['contact']['phone_href'], 'tone' => 'danger'],
    ];
@endphp

<div class="search-modal"
     x-data="{
        trap(e) {
            const f = [...$el.querySelectorAll('a[href], button:not([disabled]), input')].filter(n => n.offsetParent !== null);
            if (!f.length) return;
            const first = f[0], last = f[f.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        },
        go() {
            const s = $store.search;
            const item = s.flat[s.active] ?? (s.flat.length === 1 ? s.flat[0] : null);
            window.location.href = item ? item.url : '{{ route('informasi.jadwal-dokter') }}?q=' + encodeURIComponent(s.query);
        },
     }"
     x-init="$store.search.url = '{{ route('search.index') }}'"
     x-show="$store.search.open"
     x-cloak
     x-transition.opacity.duration.200ms
     @keydown.escape.window="$store.search.open && $store.search.hide()"
     @keydown.tab="trap($event)">

    <div class="search-modal__backdrop" @click="$store.search.hide()"></div>

    <div class="search-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="search-modal-title"
         x-show="$store.search.open"
         x-transition:enter="search-modal__enter"
         x-transition:enter-start="search-modal__enter-start">

        <header class="search-modal__head">
            <div class="search-modal__top">
                <h2 id="search-modal-title">Temukan yang anda cari !</h2>
                <button type="button" class="search-modal__close" @click="$store.search.hide()" aria-label="Tutup pencarian">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>

            <form class="search-modal__field" role="search" @submit.prevent="go()">
                <label for="site-search-input" class="visually-hidden">Cari dokter, klinik, layanan, atau berita</label>
                <i class="bi bi-search" aria-hidden="true"></i>
                <input id="site-search-input" type="search" autocomplete="off" spellcheck="false"
                       placeholder="Dokter, klinik, layanan, atau berita"
                       x-ref="input"
                       x-model="$store.search.query"
                       x-effect="$store.search.open && $nextTick(() => $refs.input.focus())"
                       @input="$store.search.active = -1"
                       @keydown.arrow-down.prevent="$store.search.move(1)"
                       @keydown.arrow-up.prevent="$store.search.move(-1)"
                       aria-controls="search-results"
                       :aria-activedescendant="$store.search.active >= 0 ? 'search-result-' + $store.search.active : null">
                <button type="button" class="search-modal__clear" x-show="$store.search.query" x-cloak
                        @click="$store.search.clear(); $refs.input.focus()" aria-label="Hapus kata kunci">
                    <i class="bi bi-x" aria-hidden="true"></i>
                </button>
            </form>
        </header>

        <div class="search-modal__body" id="search-results">
            {{-- ======================== Sebelum mengetik --}}
            <div x-show="!$store.search.terms.length">
                <h3 class="search-modal__label">Pencarian yang disarankan</h3>
                <ul class="search-modal__chips">
                    @foreach ($suggestions as $suggestion)
                        <li>
                            <button type="button" @click="$store.search.suggest('{{ $suggestion }}'); $refs.input.focus()">
                                {{ $suggestion }}
                            </button>
                        </li>
                    @endforeach
                </ul>

                <h3 class="search-modal__label">Akses cepat</h3>
                <ul class="search-modal__quick">
                    @foreach ($quick as $item)
                        <li>
                            <a href="{{ $item['url'] }}" @class(['search-modal__quick-item', 'is-'.($item['tone'] ?? 'rose')])
                               @if ($item['external'] ?? false) target="_blank" rel="noopener" @endif>
                                <span class="search-modal__icon" aria-hidden="true"><i class="bi bi-{{ $item['icon'] }}"></i></span>
                                <span>{{ $item['label'] }}@if ($item['external'] ?? false)<span class="visually-hidden"> (tab baru)</span>@endif</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- ======================== Hasil pencarian --}}
            <div x-show="$store.search.terms.length" x-cloak>
                <p class="search-modal__status" role="status" aria-live="polite">
                    <span x-show="$store.search.loading">Memuat data…</span>
                    <span x-show="$store.search.failed">Data pencarian gagal dimuat. Periksa koneksi lalu coba lagi.</span>
                    <span x-show="$store.search.items && !$store.search.loading"
                          x-text="$store.search.total ? $store.search.total + ' hasil ditemukan' : ''"></span>
                </p>

                <template x-for="group in $store.search.groups" :key="group.type">
                    <section class="search-modal__group">
                        <h3 class="search-modal__label">
                            <span x-text="group.label"></span>
                            <span class="search-modal__count" x-text="group.total"></span>
                        </h3>
                        <ul class="search-modal__results">
                            <template x-for="item in group.items" :key="item.url + item.title">
                                <li>
                                    <a :href="item.url" class="search-modal__result"
                                       :id="'search-result-' + item._index"
                                       :class="{ 'is-active': $store.search.active === item._index }">
                                        <span class="search-modal__icon" aria-hidden="true"><i class="bi" :class="'bi-' + item.icon"></i></span>
                                        <span class="search-modal__text">
                                            <strong x-text="item.title"></strong>
                                            <small x-text="item.subtitle"></small>
                                        </span>
                                        <i class="bi bi-chevron-right search-modal__chevron" aria-hidden="true"></i>
                                    </a>
                                </li>
                            </template>
                        </ul>
                        <a class="search-modal__more link-arrow" x-show="group.total > group.items.length"
                           :href="(group.type === 'berita' ? '{{ route('berita.index') }}' : '{{ route('informasi.jadwal-dokter') }}') + '?q=' + encodeURIComponent($store.search.query)">
                            Lihat semua <span x-text="group.total"></span> <span x-text="group.label.toLowerCase()"></span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </section>
                </template>

                <div class="search-modal__empty" x-show="$store.search.items && !$store.search.total">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <p>Tidak ada hasil untuk &ldquo;<span x-text="$store.search.query"></span>&rdquo;.</p>
                    <p>Coba nama dokter, nama klinik (mis. &ldquo;anak&rdquo;), atau jenis layanan.</p>
                </div>
            </div>
        </div>
    </div>
</div>
