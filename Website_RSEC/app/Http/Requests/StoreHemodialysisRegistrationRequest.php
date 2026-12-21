<?php

namespace App\Http\Requests;

class StoreHemodialysisRegistrationRequest extends PatientRegistrationRequest
{
    protected function extraRules(): array
    {
        $hd = config('pendaftaran.hemodialisa');

        return [
            'patient_type' => ['required', 'in:'.implode(',', array_keys($hd['patient_types']))],
            'schedule' => ['required', 'in:'.implode(',', array_keys($hd['schedules']))],
            'shift' => ['required', 'in:'.implode(',', array_keys($hd['shifts']))],
            'visit_date' => $this->visitDateRule(30, allowSaturday: true),
            'referrer' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function registrationData(): array
    {
        return [
            ...$this->patientData(),
            'visit_date' => $this->validated('visit_date'),
            'clinic_slug' => 'hemodialisa',
            'details' => array_filter([
                'patient_type' => $this->validated('patient_type'),
                'schedule' => $this->validated('schedule'),
                'shift' => $this->validated('shift'),
                'referrer' => $this->validated('referrer'),
                'notes' => $this->validated('notes'),
            ]),
        ];
    }
}
