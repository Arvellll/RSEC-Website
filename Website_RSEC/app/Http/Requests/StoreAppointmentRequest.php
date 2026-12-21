<?php

namespace App\Http\Requests;

use App\Services\AppointmentService;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class StoreAppointmentRequest extends PatientRegistrationRequest
{
    protected function extraRules(): array
    {
        return [
            'doctor_id' => ['required', 'string', 'max:100'],
            'visit_date' => ['required', 'date_format:Y-m-d'],
            'visit_time' => ['required', 'date_format:H:i'],
            'patient_status' => ['required', 'in:baru,lama'],
            'medical_record_no' => ['nullable', 'required_if:patient_status,lama', 'alpha_num', 'max:20'],
            'complaint' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** Dokter, tanggal, dan slot dicek ke SIMRS setelah aturan dasar lolos. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['doctor_id', 'visit_date', 'visit_time'])) {
                    return;
                }

                $service = app(AppointmentService::class);
                $date = Carbon::createFromFormat('Y-m-d', $this->input('visit_date'), 'Asia/Jakarta');

                if (! $service->doctor($this->input('doctor_id'))) {
                    $validator->errors()->add('doctor_id', 'Dokter tidak ditemukan. Pilih ulang dokter.');
                } elseif (! $service->isBookableDate($date)) {
                    $validator->errors()->add('visit_date', 'Tanggal tidak tersedia untuk janji temu.');
                } elseif (! $service->slotAvailable($this->input('doctor_id'), $date, $this->input('visit_time'))) {
                    $validator->errors()->add('visit_time', 'Jam yang dipilih sudah penuh. Pilih jam lain.');
                }
            },
        ];
    }

    public function registrationData(): array
    {
        $doctor = app(AppointmentService::class)->doctor($this->validated('doctor_id'));

        return [
            ...$this->patientData(),
            'visit_date' => $this->validated('visit_date'),
            'visit_time' => $this->validated('visit_time'),
            'clinic_slug' => $doctor['clinic_slug'],
            'doctor_id' => $doctor['id'],
            'doctor_name' => $doctor['name'],
            'details' => array_filter([
                'patient_status' => $this->validated('patient_status'),
                'complaint' => $this->validated('complaint'),
            ]),
        ];
    }
}
