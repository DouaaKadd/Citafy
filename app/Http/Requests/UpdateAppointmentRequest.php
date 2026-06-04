<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'patient_id' => [
                'required',
                Rule::exists(Patient::class, 'id')->where('user_id', $userId),
            ],
            'service_id' => [
                'required',
                Rule::exists(Service::class, 'id')->where('user_id', $userId),
            ],
            'starts_at' => ['required', 'date'],
            'status' => ['required', Rule::in(Appointment::STATUSES)],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'patient_id' => 'paciente',
            'service_id' => 'servicio',
            'starts_at' => 'fecha y hora',
            'status' => 'estado',
            'notes' => 'notas',
        ];
    }
}
