@props(['doctor'])

@php
    $url = route('informasi.jadwal-dokter').(isset($doctor['slug']) ? '#klinik-'.$doctor['slug'] : '');
@endphp

<article {{ $attributes->class(['doctor-card']) }}>
    {{-- Foto resmi dokter belum tersedia: tampilkan inisial, bukan foto stok --}}
    <div class="doctor-card__portrait" aria-hidden="true">
        <span class="doctor-card__initials">{{ $doctor['initials'] ?? '' }}</span>
        @isset($doctor['icon'])
            <i class="bi bi-{{ $doctor['icon'] }} doctor-card__icon"></i>
        @endisset
        @if ($doctor['is_demo'] ?? false)
            <span class="badge-rs badge-rs--demo">DEMO</span>
        @endif
    </div>

    <div class="doctor-card__body">
        <p class="doctor-card__specialty">{{ $doctor['specialty'] }}</p>
        <h3 class="doctor-card__name">{{ $doctor['name'] }}</h3>
        <p class="doctor-card__clinic">
            <i class="bi bi-geo-alt" aria-hidden="true"></i>{{ $doctor['clinic'] }}
        </p>

        <ul class="doctor-card__days" aria-label="Hari praktik">
            @foreach ($doctor['days'] as $day)
                <li>{{ $day }}</li>
            @endforeach
        </ul>

        <p class="doctor-card__time">
            @foreach ($doctor['times'] ?? [$doctor['time']] as $time)
                <span>{{ $time }}</span>
            @endforeach
        </p>

        <a href="{{ $url }}" class="btn-rs btn-rs--line doctor-card__cta">
            Lihat Jadwal<span class="visually-hidden"> {{ $doctor['name'] }}</span>
        </a>
    </div>
</article>
