@extends('layouts.app')

@section('title', 'Maklumat Pelayanan')
@section('meta_description', "Maklumat pelayanan {$hospital['name']}: janji untuk melayani sesuai standar, terus memperbaiki diri, dan bertanggung jawab bila pelayanan tidak sesuai standar.")

@section('content')

    <x-page-hero eyebrow="Profil" title="Maklumat Pelayanan"
                 lead="Pernyataan janji kami kepada masyarakat untuk memberikan pelayanan sesuai standar, dan bertanggung jawab bila janji itu tidak kami penuhi."
                 :crumbs="['Profil' => null, 'Maklumat Pelayanan' => null]"
                 image="images/hero/gedung.jpg" icon="patch-check" />

    {{-- ===================================================== Maklumat --}}
    <section class="section" aria-labelledby="pledge-title">
        <div class="container">
            <article class="pledge">
                <header class="pledge__head">
                    <span class="eyebrow">Maklumat</span>
                    <h2 id="pledge-title">Janji pelayanan kami</h2>
                </header>

                <ol class="pledge__list">
                    @foreach ($maklumat['pledges'] as $pledge)
                        <li>
                            <span class="pledge__num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <p>{{ $pledge }}</p>
                        </li>
                    @endforeach
                </ol>

                <footer class="pledge__sign">
                    <span class="pledge__position">{{ $maklumat['signatory']['position'] }}</span>
                    <span class="pledge__name">{{ $maklumat['signatory']['name'] }}</span>
                    <a href="{{ $maklumat['document'] }}" target="_blank" rel="noopener" class="link-arrow pledge__doc">
                        Lihat maklumat bertanda tangan <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        <span class="visually-hidden">(gambar, tab baru)</span>
                    </a>
                </footer>
            </article>
        </div>
    </section>

    {{-- ===================================================== BerAKHLAK --}}
    <section class="section section--tinted section--tight" aria-labelledby="values-title">
        <div class="container">
            <x-section-heading eyebrow="Nilai dasar ASN" title="Melayani dengan BerAKHLAK" id="values-title" align="center" />

            <ul class="akhlak">
                @foreach ($maklumat['values'] as $value)
                    <li class="akhlak__item">
                        <span class="akhlak__letter" aria-hidden="true">{{ $value['letter'] }}</span>
                        <i class="bi bi-{{ $value['icon'] }} akhlak__icon" aria-hidden="true"></i>
                        <span class="akhlak__name">{{ $value['name'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===================================================== Terkait --}}
    <section class="section section--tight" aria-labelledby="pledge-related-title">
        <div class="container">
            <x-section-heading eyebrow="Pegang janji kami" title="Pantau dan sampaikan masukan" id="pledge-related-title" />

            <ul class="contact-shortcuts">
                @foreach ($related as $item)
                    <li>
                        <a href="{{ $item['url'] }}" class="contact-shortcut">
                            <span class="icon-tile icon-tile--rose" aria-hidden="true"><i class="bi bi-{{ $item['icon'] }}"></i></span>
                            <span class="contact-shortcut__body">
                                <span class="contact-shortcut__title">{{ $item['title'] }}</span>
                                <span class="contact-shortcut__text">{{ $item['text'] }}</span>
                            </span>
                            <i class="bi bi-arrow-right contact-shortcut__arrow" aria-hidden="true"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

@endsection
