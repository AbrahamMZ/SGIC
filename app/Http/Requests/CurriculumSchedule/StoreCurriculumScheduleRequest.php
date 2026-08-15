<?php

namespace App\Http\Requests\CurriculumSchedule;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCurriculumScheduleRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.scheduled_on' => ['required', 'date'],
            'items.*.start_time' => ['nullable', 'date_format:H:i'],
            'items.*.end_time' => ['nullable', 'date_format:H:i'],
            'items.*.event_type' => ['required', 'string', 'max:50'],
            'items.*.title' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'El título de la retícula es obligatorio.',
            'items.required' => 'Debe agregar al menos un evento a la retícula.',
            'items.*.scheduled_on.required' => 'La fecha del ítem es obligatoria.',
            'items.*.title.required' => 'El título del ítem es obligatorio.',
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
