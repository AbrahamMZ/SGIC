<?php

namespace App\Http\Requests\Sacrament;

use App\Models\Sacrament;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSacramentRequest extends FormRequest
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
            'parish_id' => ['required', 'exists:parishes,id'],
            'sacrament_type' => ['required', Rule::in(Sacrament::TYPES)],
            'sacrament_date' => ['required', 'date', 'before_or_equal:today'],
            'church_name' => ['nullable', 'string', 'max:255'],
            'minister_name' => ['nullable', 'string', 'max:255'],
            'minister_title' => ['nullable', 'string', 'max:100'],
            'godfather_name' => ['nullable', 'string', 'max:255'],
            'godmother_name' => ['nullable', 'string', 'max:255'],
            'baptism_parish' => ['nullable', 'string', 'max:255'],
            'baptism_date' => ['nullable', 'date'],
            'baptism_certificate_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'is_verified' => ['boolean'],
            'generate_certificate' => ['boolean'],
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
            'parish_id.required' => 'La parroquia es obligatoria.',
            'parish_id.exists' => 'La parroquia seleccionada no existe.',
            'sacrament_type.required' => 'El tipo de sacramento es obligatorio.',
            'sacrament_type.in' => 'El tipo de sacramento no es válido.',
            'sacrament_date.required' => 'La fecha del sacramento es obligatoria.',
            'sacrament_date.before_or_equal' => 'La fecha del sacramento no puede ser futura.',
        ];
    }
}
