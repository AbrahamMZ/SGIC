<?php

namespace App\Http\Requests\RecoveryProcess;

use App\Models\RecoveryProcess;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRecoveryProcessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sacrament_eligibility_id' => ['required', 'exists:sacrament_eligibilities,id'],
            'recovery_type' => ['required', Rule::in(RecoveryProcess::TYPES)],
            'recovery_description' => ['nullable', 'string'],
            'scheduled_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sacrament_eligibility_id.required' => 'La elegibilidad es obligatoria.',
            'sacrament_eligibility_id.exists' => 'La elegibilidad seleccionada no existe.',
            'recovery_type.required' => 'El tipo de recuperación es obligatorio.',
            'recovery_type.in' => 'El tipo de recuperación no es válido.',
            'scheduled_date.date' => 'La fecha programada no es válida.',
            'assigned_to.exists' => 'El catequista asignado no existe.',
        ];
    }
}
