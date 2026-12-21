{{-- Data pasien bersama. Variabel: $guarantors, $withRecordNo (bool, default true) --}}
@php($withRecordNo = $withRecordNo ?? true)

<div class="form-grid">
    <x-field for="patient_name" label="Nama lengkap" hint="Sesuai KTP / kartu identitas." required class="form-grid__full">
        <input id="patient_name" name="patient_name" type="text" class="input-rs" value="{{ old('patient_name') }}"
               autocomplete="name" required maxlength="100"
               aria-describedby="patient_name-hint patient_name-error" @error('patient_name') aria-invalid="true" @enderror>
    </x-field>

    <x-field for="nik" label="NIK" hint="16 digit nomor induk kependudukan." required>
        <input id="nik" name="nik" type="text" class="input-rs" value="{{ old('nik') }}"
               inputmode="numeric" pattern="[0-9 ]{16,19}" maxlength="19" autocomplete="off" required
               aria-describedby="nik-hint nik-error" @error('nik') aria-invalid="true" @enderror>
    </x-field>

    <x-field for="birth_date" label="Tanggal lahir" required>
        <input id="birth_date" name="birth_date" type="date" class="input-rs" value="{{ old('birth_date') }}"
               max="{{ now('Asia/Jakarta')->toDateString() }}" min="1900-01-02" autocomplete="bday" required
               aria-describedby="birth_date-error" @error('birth_date') aria-invalid="true" @enderror>
    </x-field>

    <fieldset class="field @error('gender') field--invalid @enderror">
        <legend class="field__label">Jenis kelamin</legend>
        <div class="segmented">
            @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $value => $label)
                <label class="segmented__option">
                    <input type="radio" name="gender" value="{{ $value }}" @checked(old('gender') === $value) required>
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
        @error('gender')<p class="field__error"><i class="bi bi-exclamation-circle" aria-hidden="true"></i>{{ $message }}</p>@enderror
    </fieldset>

    <x-field for="guarantor" label="Penjamin biaya" required>
        <select id="guarantor" name="guarantor" class="input-rs" required
                aria-describedby="guarantor-error" @error('guarantor') aria-invalid="true" @enderror>
            <option value="" disabled @selected(! old('guarantor'))>Pilih penjamin</option>
            @foreach ($guarantors as $value => $label)
                <option value="{{ $value }}" @selected(old('guarantor') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </x-field>

    <x-field for="phone" label="Nomor HP / WhatsApp" hint="Konfirmasi dikirim ke nomor ini." required>
        <input id="phone" name="phone" type="tel" class="input-rs" value="{{ old('phone') }}"
               inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx" required maxlength="20"
               aria-describedby="phone-hint phone-error" @error('phone') aria-invalid="true" @enderror>
    </x-field>

    <x-field for="email" label="Email">
        <input id="email" name="email" type="email" class="input-rs" value="{{ old('email') }}"
               autocomplete="email" maxlength="150"
               aria-describedby="email-error" @error('email') aria-invalid="true" @enderror>
    </x-field>

    @if ($withRecordNo)
        <x-field for="medical_record_no" label="Nomor rekam medis" hint="Isi bila pernah berobat di sini.">
            <input id="medical_record_no" name="medical_record_no" type="text" class="input-rs" value="{{ old('medical_record_no') }}"
                   autocomplete="off" maxlength="20"
                   aria-describedby="medical_record_no-hint medical_record_no-error" @error('medical_record_no') aria-invalid="true" @enderror>
        </x-field>
    @endif
</div>
