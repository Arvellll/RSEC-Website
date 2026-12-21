<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Pendaftaran dari website (janji temu, MCU, hemodialisa).
 *
 * @property string $code
 * @property string $type
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $visit_date
 */
class OnlineRegistration extends Model
{
    public const TYPES = [
        'janji-temu' => ['label' => 'Janji Temu Dokter', 'prefix' => 'JT'],
        'mcu' => ['label' => 'Medical Check Up', 'prefix' => 'MCU'],
        'hemodialisa' => ['label' => 'Hemodialisa', 'prefix' => 'HD'],
    ];

    protected $fillable = [
        'code', 'type', 'status',
        'patient_name', 'nik', 'birth_date', 'gender', 'phone', 'email',
        'medical_record_no', 'guarantor',
        'visit_date', 'visit_time', 'clinic_slug', 'doctor_id', 'doctor_name', 'details',
        'external_ref', 'last_error', 'consented_at',
    ];

    // Data pribadi tidak ikut saat model diubah ke array/JSON.
    protected $hidden = ['nik', 'birth_date', 'phone', 'email', 'medical_record_no'];

    protected function casts(): array
    {
        return [
            'nik' => 'encrypted',
            'birth_date' => 'date',
            'visit_date' => 'date',
            'details' => 'array',
            'consented_at' => 'datetime',
        ];
    }

    /** Kode yang mudah dibacakan lewat telepon: tanpa 0/O dan 1/I. */
    public static function newCode(string $type): string
    {
        $prefix = self::TYPES[$type]['prefix'] ?? 'RS';

        do {
            $suffix = collect(str_split(Str::upper(Str::random(12))))
                ->reject(fn ($c) => in_array($c, ['0', 'O', '1', 'I', 'L'], true))
                ->take(4)
                ->implode('');
            $code = $prefix.'-'.now('Asia/Jakarta')->format('ymd').'-'.$suffix;
        } while (strlen($suffix) < 4 || static::where('code', $code)->exists());

        return $code;
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type]['label'] ?? $this->type;
    }
}
