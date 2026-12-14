@props([
    'post',
    'variant' => 'standard', // featured | standard | compact
    'headingLevel' => 3,
])

<article {{ $attributes->class(['card-rs', 'card-rs--interactive', 'news-card', "news-card--{$variant}"]) }}>
    <x-photo class="news-card__media"
             :src="$post['image'] ?? null"
             :alt="$post['title']"
             label="Foto berita"
             icon="newspaper"
             :sizes="$variant === 'featured' ? '(min-width: 992px) 55vw, 100vw' : '(min-width: 576px) 30vw, 100vw'" />

    <div class="news-card__body">
        <div class="news-card__meta">
            <span class="badge-rs">{{ $post['category'] }}</span>
            <time datetime="{{ $post['date']->toDateString() }}">
                {{ $post['date']->locale('id')->translatedFormat('j F Y') }}
            </time>
            @if ($post['is_demo'] ?? false)
                <span class="badge-rs badge-rs--demo">DEMO</span>
            @endif
        </div>

        <h{{ $headingLevel }} class="news-card__title">
            <a href="{{ route('berita.index') }}" class="stretched-link">{{ $post['title'] }}</a>
        </h{{ $headingLevel }}>

        @if ($variant !== 'compact')
            <p class="news-card__excerpt">{{ $post['excerpt'] }}</p>
        @endif
    </div>
</article>
