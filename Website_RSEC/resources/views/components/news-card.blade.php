@props([
    'post',
    'headingLevel' => 3,
])

<article {{ $attributes->class(['news-card']) }}>
    <x-photo class="news-card__media"
             :src="$post['image'] ?? null"
             :alt="$post['title']"
             label="Foto berita"
             icon="newspaper"
             sizes="(min-width: 992px) 30vw, (min-width: 768px) 45vw, 100vw" />

    <div class="news-card__body">
        <div class="news-card__meta">
            <span class="news-card__category">{{ $post['category'] }}</span>
            <time datetime="{{ $post['date']->toDateString() }}">
                {{ $post['date']->locale('id')->translatedFormat('j F Y') }}
            </time>
            @if ($post['is_demo'] ?? false)
                <span class="badge-rs badge-rs--demo">DEMO</span>
            @endif
        </div>

        <h{{ $headingLevel }} class="news-card__title">
            <a href="{{ $post['url'] ?? route('berita.index') }}" class="stretched-link link-plain">{{ $post['title'] }}</a>
        </h{{ $headingLevel }}>

        <p class="news-card__excerpt">{{ $post['excerpt'] }}</p>

        <span class="news-card__more" aria-hidden="true">
            Baca selengkapnya <i class="bi bi-arrow-right"></i>
        </span>
    </div>
</article>
