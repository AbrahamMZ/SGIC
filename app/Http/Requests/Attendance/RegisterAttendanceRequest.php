<?php

namespace App\Http\Requests\Attendance;

use App\Models\Attendance;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterAttendanceRequest extends FormRequest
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
            'qr_code' => ['nullable', 'string', 'max:64', 'required_without:student_id'],
            'student_id' => ['nullable', 'integer', 'exists:students,id', 'required_without:qr_code'],
            'attendance_status' => ['nullable', 'string', Rule::in(Attendance::STATUSES)],
            'gps_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'gps_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'device_id' => ['nullable', 'string', 'max:255'],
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
            'qr_code.required_without' => 'Debe escanear un código QR o seleccionar un estudiante.',
            'student_id.required_without' => 'Debe seleccionar un estudiante o escanear un código QR.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',
            'attendance_status.in' => 'El estado de asistencia no es válido.',
            'gps_lat.between' => 'La latitud debe estar entre -90 y 90.',
            'gps_lng.between' => 'La longitud debe estar entre -180 y 180.',
        ];
    }
}
