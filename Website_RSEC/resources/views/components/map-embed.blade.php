{{--
    Peta Google Maps yang responsif.

    <x-map-embed :query="$contact['maps_query']" :title="'Peta lokasi '.$hospital['name']"
                 :address="$contact['address'].', '.$contact['city']" fill />

    - Tinggi mengikuti rasio layar (4:3 di ponsel, 16:9 di tablet), tidak
      pernah lebih tinggi dari layar. `fill`: di layar lebar ikut tinggi kolom
      sebelahnya (dipakai di samping kartu alamat).
    - Peta Google (output=embed) tidak menggambar ulang saat ukurannya berubah
      setelah dimuat; hasilnya peta kecil di pojok kiri atas. Karena itu iframe
      baru dimuat saat terlihat & ukurannya sudah final, dan dimuat ulang bila
      ukuran kotak berubah cukup besar (mis. jendela diubah ukurannya).
    - Di perangkat sentuh tanpa mouse peta "terkunci" dulu agar geseran jari
      menggulir halaman, bukan peta. Ketuk untuk mulai menggeser peta.
    - Tanpa JavaScript: tampil alamat + tautan Google Maps (fallback).
--}}
@props(['query', 'title', 'address' => null, 'fill' => false])

@php
    $q = urlencode($query);
    $mapsUrl = "https://www.google.com/maps/search/?api=1&query={$q}";
    $embedUrl = "https://www.google.com/maps?q={$q}&output=embed";
@endphp

<div {{ $attributes->class(['map-embed', 'map-embed--fill' => $fill]) }}
     x-data="{
        active: false, w: 0, h: 0, timer: null,
        load() {
            const r = this.$el.getBoundingClientRect();
            if (r.width < 50 || r.height < 50) return;
            if (Math.abs(r.width - this.w) < 40 && Math.abs(r.height - this.h) < 40) return;
            this.w = r.width; this.h = r.height;
            this.$refs.frame.src = @js($embedUrl) + '&_s=' + Math.round(r.width) + 'x' + Math.round(r.height);
        },
        init() {
            const settle = () => { clearTimeout(this.timer); this.timer = setTimeout(() => this.load(), 250) };
            const seen = new IntersectionObserver((entries) => {
                if (!entries.some(e => e.isIntersecting)) return;
                seen.disconnect();
                settle();
                new ResizeObserver(settle).observe(this.$el);
                window.addEventListener('resize', settle);
            }, { rootMargin: '200px' });
            seen.observe(this.$el);
        },
     }"
     @click.outside="active = false" :class="{ 'is-active': active }">
    {{-- Tampil bila peta belum/gagal dimuat; tertutup iframe saat peta tampil --}}
    <div class="map-embed__fallback">
        <i class="bi bi-map" aria-hidden="true"></i>
        @if ($address)<p>{{ $address }}</p>@endif
        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener">
            Buka di Google Maps<span class="visually-hidden"> (tab baru)</span>
        </a>
    </div>

    <iframe x-ref="frame" title="{{ $title }}"
            referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>

    {{-- Hanya tampil di perangkat sentuh tanpa mouse/trackpad (lihat CSS) --}}
    <button type="button" class="map-embed__lock" x-show="!active" @click="active = true">
        <span><i class="bi bi-hand-index" aria-hidden="true"></i> Ketuk untuk menggeser peta</span>
    </button>
</div>
