{{--
    Pembungkus satu isian formulir: label, petunjuk, dan pesan error.
    Input di dalam slot memakai id = $for dan
    aria-describedby="{{ $for }}-hint {{ $for }}-error".

    <x-field for="nik" label="NIK" hint="16 digit di KTP" required>
        <input id="nik" name="nik" class="input-rs" …>
    </x-field>
--}}
@props(['for', 'label', 'hint' => null, 'required' => false, 'error' => null])

@php($error = $error ?? $for)

<div {{ $attributes->class(['field', 'field--invalid' => $errors->has($error)]) }}>
    <label for="{{ $for }}" class="field__label">
        {{ $label }}
        @unless ($required)<span class="field__optional">(opsional)</span>@endunless
    </label>
    {{ $slot }}
    @if ($hint)<p class="field__hint" id="{{ $for }}-hint">{{ $hint }}</p>@endif
    @error($error)
        <p class="field__error" id="{{ $for }}-error"><i class="bi bi-exclamation-circle" aria-hidden="true"></i>{{ $message }}</p>
    @enderror
</div>
