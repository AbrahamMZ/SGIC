<?php

namespace App\Http\Requests\Group;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreGroupRequest extends FormRequest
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
            'parish_id' => ['required', 'exists:parishes,id'],
            'school_year_id' => ['required', 'exists:school_years,id'],
            'academic_level_id' => ['required', 'exists:academic_levels,id'],
            'name' => ['required', 'string', 'max:150'],
            'max_capacity' => ['required', 'integer', 'min:1', 'max:200'],
            'titular_user_id' => ['required', 'exists:users,id'],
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
            'school_year_id.required' => 'El año lectivo es obligatorio.',
            'academic_level_id.required' => 'El nivel académico es obligatorio.',
            'name.required' => 'El nombre del grupo es obligatorio.',
            'max_capacity.required' => 'El cupo máximo es obligatorio.',
            'max_capacity.min' => 'El cupo debe ser al menos 1.',
            'titular_user_id.required' => 'El catequista titular es obligatorio.',
            'titular_user_id.exists' => 'El catequista titular no existe.',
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
