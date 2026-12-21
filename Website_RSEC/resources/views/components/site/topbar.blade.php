{{-- @php($contact = config('hospital.contact'))

<div class="topbar">
    <div class="container topbar__inner">
        <ul class="topbar__info">
            <li>
                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                <span>{{ $contact['address'] }}, {{ $contact['city'] }}</span>
            </li>
            <li>
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>
            </li>
        </ul>

        <div class="topbar__actions">
            <div class="topbar__social">
                @foreach (config('hospital.social') as $social)
                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener"
                       aria-label="{{ $social['label'] }} RSUD Eka Candrarini (tab baru)">
                        <i class="bi bi-{{ $social['icon'] }}" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
            <span class="topbar__divider" aria-hidden="true"></span>
            <x-a11y-controls />
        </div>
    </div>
</div> --}}
