<?php

namespace App\Http\Requests\Eligibility;

use App\Models\SacramentEligibility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecomputeEligibilityRequest extends FormRequest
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
            'student_id' => ['required', 'exists:students,id'],
            'sacrament_type' => ['required', Rule::in(SacramentEligibility::SACRAMENT_TYPES)],
            'academic_level_id' => ['nullable', 'exists:academic_levels,id'],
            'school_year' => ['nullable', 'string', 'max:20'],
            'review_notes' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'El estudiante es obligatorio.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',
            'sacrament_type.required' => 'El tipo de sacramento es obligatorio.',
            'sacrament_type.in' => 'El tipo de sacramento no es válido.',
            'academic_level_id.exists' => 'El nivel académico seleccionado no existe.',
        ];
    }
}
