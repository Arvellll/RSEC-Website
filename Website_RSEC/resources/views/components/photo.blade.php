{{--
    Foto dengan rasio tetap. Jika file belum ada di public/, tampil placeholder
    yang jujur menyatakan foto resmi belum tersedia (bukan foto stok).

    Props:
      src    path relatif terhadap public/ (mis. images/home/hero.jpg), boleh null
      alt    teks alternatif (wajib bermakna)
      label  keterangan isi foto yang dibutuhkan, tampil di placeholder
      icon   ikon Bootstrap Icons untuk placeholder
      eager  true untuk gambar di atas lipatan (hero) — tidak di-lazy-load

    Ukuran responsif otomatis: bila ada file "{nama}-{lebar}.{ext}" di folder
    yang sama (mis. hero/gedung-960.jpg, hero/gedung-1600.jpg), semuanya
    dipasang sebagai srcset sehingga browser memilih yang paling pas.
--}}
@props([
    'src' => null,
    'alt' => '',
    'label' => null,
    'icon' => 'image',
    'eager' => false,
    'sizes' => '100vw',
])

@php
    $exists = $src && is_file(public_path($src));
    $dimensions = $exists ? @getimagesize(public_path($src)) : false;

    $srcset = null;
    if ($exists && $dimensions) {
        $info = pathinfo($src);
        $variants = collect(glob(public_path($info['dirname'].'/'.$info['filename'].'-*.'.$info['extension'])) ?: [])
            ->mapWithKeys(fn ($file) => preg_match('/-(\d+)\.\w+$/', $file, $m)
                ? [(int) $m[1] => asset($info['dirname'].'/'.basename($file)).' '.$m[1].'w']
                : [])
            ->put($dimensions[0], asset($src).' '.$dimensions[0].'w')
            ->sortKeys();
        $srcset = $variants->count() > 1 ? $variants->implode(', ') : null;
    }
@endphp

@if ($exists)
    <div {{ $attributes->class('photo') }}>
        <img src="{{ asset($src) }}"
             alt="{{ $alt }}"
             @if ($dimensions) width="{{ $dimensions[0] }}" height="{{ $dimensions[1] }}" @endif
             @if ($srcset) srcset="{{ $srcset }}" @endif
             sizes="{{ $sizes }}"
             @if ($eager) fetchpriority="high" @else loading="lazy" @endif
             decoding="async">
    </div>
@else
    <div {{ $attributes->class(['photo', 'photo--placeholder']) }}
         role="img"
         aria-label="{{ $alt }} (foto belum tersedia)">
        <div class="photo__placeholder-inner" aria-hidden="true">
            <i class="bi bi-{{ $icon }}"></i>
            <span class="photo__label">{{ $label ?? 'Foto resmi menyusul' }}</span>
            @if ($src && config('app.debug'))
                <span class="photo__hint">public/{{ $src }}</span>
            @endif
        </div>
    </div>
@endif
