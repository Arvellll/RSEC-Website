<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

/**
 * Aturan data pasien yang sama untuk semua formulir pendaftaran online.
 * Kelas turunan menambah aturan khusus lewat extraRules().
 */
abstract class PatientRegistrationRequest extends FormRequest
{
    /** Aturan khusus formulir (paket MCU, jadwal HD, dokter, ...). */
    abstract protected function extraRules(): array;

    /** Kolom tabel online_registrations dari input yang sudah valid. */
    abstract public function registrationData(): array;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_name' => ['required', 'string', 'min:3', 'max:100', "regex:/^[\\pL\\s.,'-]+$/u"],
            'nik' => ['required', 'digits:16'],
            'birth_date' => ['required', 'date', 'before_or_equal:today', 'after:1900-01-01'],
            'gender' => ['required', 'in:L,P'],
            'phone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'medical_record_no' => ['nullable', 'alpha_num', 'max:20'],
            'guarantor' => ['required', 'in:'.implode(',', array_keys(config('pendaftaran.guarantors')))],
            'consent' => ['accepted'],
            // Honeypot: kolom tersembunyi yang hanya diisi bot.
            'website' => ['prohibited'],
            ...$this->extraRules(),
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nik' => preg_replace('/\D/', '', (string) $this->input('nik')),
            'phone' => preg_replace('/[\s\-()]/', '', (string) $this->input('phone')),
            'patient_name' => trim(preg_replace('/\s+/', ' ', (string) $this->input('patient_name'))),
        ]);
    }

    protected function patientData(): array
    {
        return [
            'patient_name' => $this->validated('patient_name'),
            'nik' => $this->validated('nik'),
            'birth_date' => $this->validated('birth_date'),
            'gender' => $this->validated('gender'),
            'phone' => $this->validated('phone'),
            'email' => $this->validated('email'),
            'medical_record_no' => $this->validated('medical_record_no'),
            'guarantor' => $this->validated('guarantor'),
        ];
    }

    /** Aturan tanggal kunjungan: H+1 sampai H+$maxDays, bukan Minggu. */
    protected function visitDateRule(int $maxDays = 30, bool $allowSaturday = false): array
    {
        $today = Carbon::now('Asia/Jakarta');

        return [
            'required', 'date',
            'after_or_equal:'.$today->copy()->addDay()->toDateString(),
            'before_or_equal:'.$today->copy()->addDays($maxDays)->toDateString(),
            function (string $attribute, mixed $value, \Closure $fail) use ($allowSaturday) {
                $date = Carbon::parse($value);
                if ($date->isSunday() || (! $allowSaturday && $date->isSaturday())) {
                    $fail('Layanan tidak buka pada hari yang dipilih. Pilih hari kerja.');
                } elseif (in_array($date->toDateString(), config('simrs.appointments.holidays', []), true)) {
                    $fail('Tanggal yang dipilih adalah hari libur. Pilih tanggal lain.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'accepted' => 'Centang persetujuan untuk melanjutkan.',
            'digits' => ':Attribute harus :digits angka.',
            'email' => 'Format :attribute tidak valid.',
            'date' => ':Attribute bukan tanggal yang valid.',
            'date_format' => 'Pilih :attribute dari daftar yang tersedia.',
            'in' => 'Pilihan :attribute tidak valid.',
            'max' => ':Attribute maksimal :max karakter.',
            'min' => ':Attribute minimal :min karakter.',
            'alpha_num' => ':Attribute hanya boleh huruf dan angka.',
            'prohibited' => 'Formulir tidak dapat dikirim.',
            'patient_name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, koma, dan tanda petik.',
            'phone.regex' => 'Nomor HP harus nomor seluler Indonesia, mis. 081234567890.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
            'birth_date.after' => 'Tanggal lahir tidak valid.',
            'after_or_equal' => ':Attribute paling cepat besok.',
            'before_or_equal' => ':Attribute terlalu jauh dari hari ini.',
            'required_if' => ':Attribute wajib diisi.',
        ];
    }

    public function attributes(): array
    {
        return [
            'patient_name' => 'nama lengkap',
            'nik' => 'NIK',
            'birth_date' => 'tanggal lahir',
            'gender' => 'jenis kelamin',
            'phone' => 'nomor HP',
            'email' => 'email',
            'medical_record_no' => 'nomor rekam medis',
            'guarantor' => 'penjamin biaya',
            'visit_date' => 'tanggal kunjungan',
            'visit_time' => 'jam kunjungan',
            'package' => 'paket MCU',
            'doctor_id' => 'dokter',
            'patient_type' => 'jenis pasien',
            'schedule' => 'jadwal',
            'shift' => 'sesi',
            'referrer' => 'asal rujukan',
            'patient_status' => 'status pasien',
            'complaint' => 'keluhan',
            'notes' => 'catatan',
            'company' => 'instansi',
        ];
    }
}
