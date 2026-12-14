@php
    $featuredPost = $news[0] ?? null;
    $otherPosts = array_slice($news, 1, 2);
@endphp

<section class="section news" aria-labelledby="news-title">
    <div class="container">
        <x-section-heading eyebrow="Berita & Informasi" title="Kabar terbaru dari rumah sakit" id="news-title" align="split">
            Kegiatan, pengumuman, dan artikel kesehatan dari {{ $hospital['name'] }}.
            <x-slot:action>
                <a href="{{ route('berita.index') }}" class="btn-rs btn-rs--outline">
                    Lihat semua berita
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </x-slot:action>
        </x-section-heading>

        @if (collect($news)->contains('is_demo', true))
            <x-demo-notice>
                Berita di bawah ini adalah <strong>contoh tata letak (DEMO)</strong>. Berita resmi akan
                ditampilkan otomatis setelah dipublikasikan melalui dashboard admin.
            </x-demo-notice>
        @endif

        @if ($featuredPost)
            <div class="row g-4 g-lg-5">
                <div class="col-lg-7">
                    <x-news-card :post="$featuredPost" variant="featured" />
                </div>
                <div class="col-lg-5">
                    <div class="news__side">
                        @foreach ($otherPosts as $post)
                            <x-news-card :post="$post" variant="compact" />
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <p class="text-muted-rs">Belum ada berita yang dipublikasikan.</p>
        @endif
    </div>
</section>
