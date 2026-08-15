<?php

namespace App\Http\Requests\SchoolYear;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSchoolYearRequest extends FormRequest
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
        $parishId = $this->input('parish_id') ?? $this->user()?->parish_id;

        return [
            'parish_id' => ['required', 'exists:parishes,id'],
            'name' => [
                'required',
                'string',
                'max:20',
                Rule::unique('school_years', 'name')->where(fn ($query) => $query->where('parish_id', $parishId)),
            ],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after:starts_on'],
            'enrollment_opens_at' => ['nullable', 'date'],
            'enrollment_closes_at' => ['nullable', 'date', 'after:enrollment_opens_at'],
            'is_current' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'parish_id.required' => 'La parroquia es obligatoria.',
            'parish_id.exists' => 'La parroquia seleccionada no existe.',
            'name.required' => 'El nombre del año lectivo es obligatorio.',
            'name.unique' => 'Ya existe un año lectivo con ese nombre en la parroquia.',
            'starts_on.required' => 'La fecha de inicio es obligatoria.',
            'ends_on.required' => 'La fecha de término es obligatoria.',
            'ends_on.after' => 'La fecha de término debe ser posterior al inicio.',
            'enrollment_closes_at.after' => 'El cierre de inscripción debe ser posterior a la apertura.',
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
