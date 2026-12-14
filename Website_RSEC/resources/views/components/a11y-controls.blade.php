{{-- Pengaturan ukuran teks & kontras. State dikelola Alpine store `a11y`. --}}
@props(['variant' => 'dark'])

<div {{ $attributes->class(['a11y-controls', 'a11y-controls--light' => $variant === 'light']) }}
     x-data
     role="group"
     aria-label="Pengaturan tampilan">
    <span class="a11y-controls__label">Ukuran teks</span>
    <button type="button" aria-label="Ukuran teks normal"
            :aria-pressed="($store.a11y.size === 'md').toString()"
            @click="$store.a11y.setSize('md')">A</button>
    <button type="button" aria-label="Ukuran teks besar"
            :aria-pressed="($store.a11y.size === 'lg').toString()"
            @click="$store.a11y.setSize('lg')">A+</button>
    <button type="button" aria-label="Ukuran teks sangat besar"
            :aria-pressed="($store.a11y.size === 'xl').toString()"
            @click="$store.a11y.setSize('xl')">A++</button>
    <button type="button" aria-label="Kontras tinggi"
            :aria-pressed="$store.a11y.highContrast.toString()"
            @click="$store.a11y.toggleContrast()">
        <i class="bi bi-circle-half" aria-hidden="true"></i>
    </button>
</div>
