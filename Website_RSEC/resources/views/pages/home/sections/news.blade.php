<section class="section news" aria-labelledby="news-title">
    <div class="container">
        <x-section-heading eyebrow="Berita & Informasi" title="Kabar terbaru dari rumah sakit" id="news-title" align="split">
            Kegiatan, pengumuman, dan artikel kesehatan dari {{ $hospital['name'] }}.
            <x-slot:action>
                <a href="{{ route('berita.index') }}" class="btn-rs btn-rs--line">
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

        @if (count($news))
            <div class="row g-5 gy-6">
                @foreach (array_slice($news, 0, 3) as $post)
                    <div class="col-md-6 col-lg-4">
                        <x-news-card :post="$post" />
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted-rs">Belum ada berita yang dipublikasikan.</p>
        @endif
    </div>
</section>
