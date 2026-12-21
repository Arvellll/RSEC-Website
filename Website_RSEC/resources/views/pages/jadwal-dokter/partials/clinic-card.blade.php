{{--
    Satu baris klinik: nama & status | dokter | jadwal mingguan.
    Desktop tiga kolom; di layar kecil menumpuk.
--}}
@php $slug = $clinic['slug']; @endphp

<article class="sched-row" id="klinik-{{ $slug }}" aria-labelledby="klinik-{{ $slug }}-title">
    {{-- Klinik --}}
    <div class="sched-row__clinic">
        <span class="sched-row__icon" aria-hidden="true"><i class="bi bi-{{ $clinic['icon'] }}"></i></span>
        <div>
            <h3 id="klinik-{{ $slug }}-title">{{ $clinic['name'] }}</h3>
            <p class="sched-row__specialty">{{ $clinic['specialty'] }}</p>
            <p class="sched-row__meta">
                <span class="live-status" x-cloak
                      :class="'live-status--' + status('{{ $slug }}').state"
                      x-text="status('{{ $slug }}').text"></span>
                @if ($clinic['has_afternoon'])
                    <span class="sched-row__sore"><i class="bi bi-moon-stars" aria-hidden="true"></i>Ada sesi sore</span>
                @endif
            </p>
        </div>
    </div>

    {{-- Dokter --}}
    <div class="sched-row__doctors">
        <h4 class="sched-row__label">
            @if (count($clinic['doctors']))
                Dokter <span>· {{ count($clinic['doctors']) }}</span>
            @else
                Tenaga kesehatan
            @endif
        </h4>

        @if (count($clinic['doctors']))
            <ul class="doctor-list">
                @foreach ($clinic['doctors'] as $doctor)
                    <li :class="{ 'is-match': hit(@js($doctor['name'])) }">{{ $doctor['name'] }}</li>
                @endforeach
            </ul>
        @else
            <p class="sched-row__empty">
                Dilayani tim tenaga kesehatan klinik. Hubungi info layanan untuk nama petugas yang bertugas.
            </p>
        @endif
    </div>

    {{-- Jadwal --}}
    <div class="sched-row__schedule">
        <h4 class="sched-row__label">Jadwal praktik</h4>

        <ol class="week-strip" aria-label="Hari praktik dalam seminggu">
            @foreach ($clinic['week'] as $num => $d)
                @php
                    $open = count($d['sessions']) > 0;
                    $hasSore = collect($d['sessions'])->contains('type', 'sore');
                    $hours = $open ? collect($d['sessions'])->pluck('label')->implode(' & ') : 'Tutup';
                @endphp
                <li @class(['week-strip__day', 'is-open' => $open, 'has-sore' => $hasSore])
                    :class="{ 'is-today': today === {{ $num }}, 'is-selected': day === {{ $num }} }"
                    title="{{ $d['name'] }}: {{ $hours }}">
                    <span aria-hidden="true">{{ $d['short'] }}</span>
                    <span class="visually-hidden">{{ $d['name'] }}: {{ $open ? $hours.' WIB' : 'tutup' }}</span>
                </li>
            @endforeach
        </ol>

        <p class="sched-row__selected" x-show="day" x-cloak>
            <i class="bi bi-calendar-event" aria-hidden="true"></i>
            <span x-text="dayLabel('{{ $slug }}')"></span>
        </p>

        <dl class="sched-summary">
            @foreach ($clinic['summary'] as $row)
                <div @class(['sched-summary__row', 'is-sore' => $row['type'] === 'sore'])>
                    <dt>
                        @if ($row['type'] === 'sore')
                            <i class="bi bi-moon-stars" aria-hidden="true"></i><span class="visually-hidden">Sesi sore:</span>
                        @endif
                        {{ $row['days'] }}
                    </dt>
                    <dd>{{ $row['time'] }} <small>WIB</small></dd>
                </div>
            @endforeach
        </dl>
    </div>
</article>
