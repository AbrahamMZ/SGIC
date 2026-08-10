<?php

namespace App\Http\Requests\Sacrament;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSacramentRequest extends FormRequest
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
            'sacrament_date' => ['sometimes', 'required', 'date', 'before_or_equal:today'],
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
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sacrament_date.required' => 'La fecha del sacramento es obligatoria.',
            'sacrament_date.before_or_equal' => 'La fecha del sacramento no puede ser futura.',
        ];
    }
}
