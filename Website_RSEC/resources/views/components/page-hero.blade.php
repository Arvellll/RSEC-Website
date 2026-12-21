{{--
    Header halaman berfoto (.page-hero).

    <x-page-hero eyebrow="Informasi" title="Jadwal Operasi" lead="…"
                 :crumbs="['Informasi' => null, 'Jadwal Operasi' => null]"
                 image="images/hero/slide-tindakan.jpg" icon="heart-pulse">
        …tombol / isian di bawah lead (opsional)…
        <x-slot:panel label="Ringkasan">…isi panel kaca…</x-slot:panel>
    </x-page-hero>

    $crumbs: [label => url|null]; "Beranda" ditambahkan otomatis.
--}}
@props([
    'eyebrow' => null,
    'title',
    'lead' => null,
    'crumbs' => [],
    'image' => 'images/hero/slide-gedung.jpg',
    'icon' => 'building',
    'danger' => false,
])

<header {{ $attributes->class(['page-header', 'page-hero', 'page-hero--danger' => $danger]) }}>
    <div class="page-hero__bg" aria-hidden="true">
        <x-photo :src="$image" alt="" :icon="$icon" sizes="100vw" eager />
    </div>

    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb-rs">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                @foreach ($crumbs as $label => $url)
                    @if ($loop->last)
                        <li aria-current="page">{{ $label }}</li>
                    @elseif ($url)
                        <li><a href="{{ $url }}">{{ $label }}</a></li>
                    @else
                        <li>{{ $label }}</li>
                    @endif
                @endforeach
            </ol>
        </nav>

        <div class="page-hero__grid">
            <div>
                @if ($eyebrow)<p class="page-hero__eyebrow">{{ $eyebrow }}</p>@endif
                <h1>{{ $title }}</h1>
                @if ($lead)<p class="page-hero__lead">{{ $lead }}</p>@endif
                {{ $slot }}
            </div>

            @isset($panel)
                <aside class="page-hero__panel" aria-label="{{ $panel->attributes->get('label', 'Ringkasan') }}">
                    {{ $panel }}
                </aside>
            @endisset
        </div>
    </div>
</header>
