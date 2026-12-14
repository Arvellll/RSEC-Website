{{-- Pemberitahuan bahwa konten di bawahnya adalah data contoh (DEMO). --}}
<div {{ $attributes->class('demo-notice') }} role="note">
    <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
    <p>{{ $slot }}</p>
</div>
