<?php

namespace App\Http\Requests;

class StoreMcuRegistrationRequest extends PatientRegistrationRequest
{
    protected function extraRules(): array
    {
        return [
            'package' => ['required', 'in:'.implode(',', array_keys(config('pendaftaran.mcu.packages')))],
            'visit_date' => $this->visitDateRule(30, allowSaturday: false),
            'company' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function registrationData(): array
    {
        return [
            ...$this->patientData(),
            'visit_date' => $this->validated('visit_date'),
            'clinic_slug' => 'mcu',
            'details' => array_filter([
                'package' => $this->validated('package'),
                'company' => $this->validated('company'),
                'notes' => $this->validated('notes'),
            ]),
        ];
    }
}
