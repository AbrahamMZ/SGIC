<?php

namespace App\Http\Requests\Enrollment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnrollmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // La autorización se maneja en el middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'academic_level_id' => ['required', 'exists:academic_levels,id'],
            'parish_id' => ['required', 'exists:parishes,id'],
            'enrollment_date' => ['required', 'date'],
            'school_year' => ['required', 'string', 'max:9'],
            'status' => ['sometimes', Rule::in(['active', 'inactive', 'completed', 'cancelled'])],
            'observation' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'El estudiante es obligatorio.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',
            'academic_level_id.required' => 'El nivel académico es obligatorio.',
            'academic_level_id.exists' => 'El nivel académico seleccionado no existe.',
            'parish_id.required' => 'La parroquia es obligatoria.',
            'parish_id.exists' => 'La parroquia seleccionada no existe.',
            'enrollment_date.required' => 'La fecha de inscripción es obligatoria.',
            'enrollment_date.date' => 'La fecha de inscripción debe ser una fecha válida.',
            'school_year.required' => 'El año lectivo es obligatorio.',
            'status.in' => 'El estado debe ser uno de: active, inactive, completed, cancelled.',
        ];
    }
}
