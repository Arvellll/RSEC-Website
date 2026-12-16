@props(['doctor'])

<article {{ $attributes->class(['card-rs', 'card-rs--interactive', 'doctor-card']) }}>
    @if ($doctor['is_demo'] ?? false)
        <span class="badge-rs badge-rs--demo">DEMO</span>
    @endif

    <div class="doctor-card__head">
        <span class="doctor-card__avatar" aria-hidden="true">
            <i class="bi bi-person"></i>
        </span>
        <div>
            <h3 class="doctor-card__name">
                <a href="{{ route('informasi.jadwal-dokter') }}{{ isset($doctor['slug']) ? '#klinik-'.$doctor['slug'] : '' }}" class="stretched-link">{{ $doctor['name'] }}</a>
            </h3>
            <p class="doctor-card__specialty">{{ $doctor['specialty'] }}</p>
        </div>
    </div>

    <dl class="doctor-card__meta">
        <div>
            <dt class="visually-hidden">Klinik</dt>
            <dd class="m-0 d-flex align-items-center gap-2">
                <i class="bi bi-hospital" aria-hidden="true"></i>{{ $doctor['clinic'] }}</dd>
        </div>
        <div>
            <dt class="visually-hidden">Hari praktik</dt>
            <dd class="m-0 d-flex align-items-center gap-2">
                <i class="bi bi-calendar3" aria-hidden="true"></i>
                <ul class="doctor-card__days">
                    @foreach ($doctor['days'] as $day)
                        <li class="badge-rs">{{ $day }}</li>
                    @endforeach
                </ul>
            </dd>
        </div>
        <div>
            <dt class="visually-hidden">Jam praktik</dt>
            <dd class="m-0 d-flex align-items-start gap-2">
                <i class="bi bi-clock" aria-hidden="true"></i>
                <span>
                    @foreach ($doctor['times'] ?? [$doctor['time']] as $time)
                        <span class="d-block">{{ $time }} WIB</span>
                    @endforeach
                </span>
            </dd>
        </div>
    </dl>
</article>
