<?php

namespace App\Http\Requests\Attendance;

use App\Models\Attendance;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkRegisterAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'event_id' => ['required', 'integer', 'exists:liturgical_calendars,id'],
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['required', 'integer', 'exists:students,id'],
            'attendance_status' => ['nullable', 'string', Rule::in(Attendance::STATUSES)],
            'gps_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'gps_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'device_id' => ['nullable', 'string', 'max:255'],
            'skip_gps_validation' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'event_id.required' => 'El evento es obligatorio.',
            'event_id.exists' => 'El evento seleccionado no existe.',
            'student_ids.required' => 'Debe seleccionar al menos un estudiante.',
            'student_ids.min' => 'Debe seleccionar al menos un estudiante.',
            'student_ids.*.exists' => 'Uno de los estudiantes seleccionados no existe.',
            'attendance_status.in' => 'El estado de asistencia no es válido.',
        ];
    }
}
