<?php

namespace App\Http\Requests\Enrollment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'academic_level_id' => ['required', 'exists:academic_levels,id'],
            'parish_id' => ['required', 'exists:parishes,id'],
            'enrollment_date' => ['required', 'date'],
            'school_year_id' => ['nullable', 'exists:school_years,id'],
            'school_year' => ['nullable', 'string', 'max:9'],
            'observation' => ['nullable', 'string'],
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
            'academic_level_id.required' => 'El nivel académico es obligatorio.',
            'academic_level_id.exists' => 'El nivel académico seleccionado no existe.',
            'parish_id.required' => 'La parroquia es obligatoria.',
            'parish_id.exists' => 'La parroquia seleccionada no existe.',
            'enrollment_date.required' => 'La fecha de inscripción es obligatoria.',
            'enrollment_date.date' => 'La fecha de inscripción debe ser una fecha válida.',
            'school_year_id.exists' => 'El año lectivo seleccionado no existe.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();

        if ($user && $user->role !== 'admin' && $user->parish_id) {
            $this->merge(['parish_id' => $user->parish_id]);
        }
    }
}
