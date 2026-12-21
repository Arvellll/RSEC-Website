{{-- Ringkasan error di atas formulir; menerima fokus agar pembaca layar langsung membacanya. --}}
@if ($errors->any())
    <div class="form-errors" role="alert" tabindex="-1" x-data x-init="$el.focus()">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div>
            <h2>Periksa kembali {{ $errors->count() }} isian berikut</h2>
            <ul>
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
