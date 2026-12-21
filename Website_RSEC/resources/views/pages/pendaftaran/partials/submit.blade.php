{{-- Persetujuan + honeypot + tombol kirim. Variabel: $label (teks tombol) --}}
<div class="form-submit">
    {{-- Honeypot: disembunyikan dari manusia & pembaca layar, diisi oleh bot. --}}
    <div class="visually-hidden" aria-hidden="true">
        <label for="website">Jangan diisi</label>
        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
    </div>

    <label class="check-rs @error('consent') check-rs--invalid @enderror">
        <input type="checkbox" name="consent" value="1" @checked(old('consent')) required>
        <span>
            Data yang saya isi benar, dan saya setuju data ini dipakai rumah sakit untuk memproses
            pendaftaran sesuai ketentuan pelindungan data pribadi.
        </span>
    </label>
    @error('consent')<p class="field__error"><i class="bi bi-exclamation-circle" aria-hidden="true"></i>{{ $message }}</p>@enderror

    <button type="submit" class="btn-rs btn-rs--primary btn-rs--lg">
        {{ $label }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
    </button>
</div>
