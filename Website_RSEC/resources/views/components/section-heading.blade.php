@props([
    'eyebrow' => null,
    'title',
    'id' => null,
    'align' => 'start', // start | center | split
])

<div {{ $attributes->class([
    'section-heading',
    'section-heading--center' => $align === 'center',
    'section-heading--split' => $align === 'split',
]) }}>
    @if ($align === 'split')
        <div>
            @if ($eyebrow)<span class="eyebrow">{{ $eyebrow }}</span>@endif
            <h2 @if ($id) id="{{ $id }}" @endif>{{ $title }}</h2>
            @if ($slot->isNotEmpty())<p>{{ $slot }}</p>@endif
        </div>
        {{ $action ?? '' }}
    @else
        @if ($eyebrow)<span class="eyebrow">{{ $eyebrow }}</span>@endif
        <h2 @if ($id) id="{{ $id }}" @endif>{{ $title }}</h2>
        @if ($slot->isNotEmpty())<p>{{ $slot }}</p>@endif
    @endif
</div>
