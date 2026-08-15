<?php

namespace App\Http\Requests\LiturgicalCalendar;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLiturgicalCalendarRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'parish_id' => ['required', 'exists:parishes,id'],
            'event_name' => ['required', 'string', 'max:255'],
            'event_type' => ['required', 'string', 'max:50'],
            'event_date' => ['required', 'date'],
            'start_time' => ['nullable', 'time'],
            'end_time' => ['nullable', 'time', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'gps_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'gps_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'gps_radius_meters' => ['nullable', 'integer', 'min:10', 'max:500'],
            'is_mandatory' => ['boolean'],
            'max_attendance_points' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'description' => ['nullable', 'string'],
            'responsible_user_id' => ['nullable', 'exists:users,id'],
            'is_recurring' => ['boolean'],
            'recurrence_pattern' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
            'group_ids' => ['sometimes', 'array'],
            'group_ids.*' => ['integer', 'exists:groups,id'],
            'catechist_ids' => ['sometimes', 'array'],
            'catechist_ids.*' => ['integer', 'exists:users,id'],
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
            'parish_id.required' => 'La parroquia es obligatoria.',
            'parish_id.exists' => 'La parroquia seleccionada no existe.',
            'event_name.required' => 'El nombre del evento es obligatorio.',
            'event_type.required' => 'El tipo de evento es obligatorio.',
            'event_date.required' => 'La fecha del evento es obligatoria.',
            'event_date.date' => 'La fecha del evento debe ser una fecha válida.',
            'end_time.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
            'responsible_user_id.exists' => 'El usuario responsable seleccionado no existe.',
        ];
    }
}
