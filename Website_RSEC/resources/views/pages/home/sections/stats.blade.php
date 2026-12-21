<section class="stats" aria-labelledby="stats-title">
    <div class="container">
        <h2 id="stats-title" class="visually-hidden">Rumah sakit dalam angka</h2>

        <ul class="stats__grid">
            @foreach ($hospital['stats'] as $stat)
                <li>
                    <span class="stats__value" aria-hidden="true" data-count-up="{{ $stat['value'] }}">{{ number_format($stat['value'], 0, ',', '.') }}</span>
                    <span class="visually-hidden">{{ number_format($stat['value'], 0, ',', '.') }}</span>
                    <span class="stats__label">{{ $stat['label'] }}</span>
                </li>
            @endforeach
        </ul>

        <div class="stats__footer">
            <p>
                Didukung
                @foreach ($hospital['stats_detail'] as $detail)
                    {{ $detail['value'] }} {{ strtolower($detail['label']) }}{{ $loop->last ? '.' : ($loop->remaining === 1 ? ', dan' : ',') }}
                @endforeach
            </p>
            <p>Sumber: data {{ $hospital['name'] }}</p>
        </div>
    </div>
</section>
