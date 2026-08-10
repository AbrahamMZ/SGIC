<?php

namespace App\Http\Requests\Attendance;

use App\Models\Attendance;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAttendanceRequest extends FormRequest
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
            'attendance_status' => ['required', 'string', Rule::in(Attendance::STATUSES)],
            'points_earned' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'check_out_time' => ['nullable', 'date'],
            'is_verified' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'attendance_status.required' => 'El estado de asistencia es obligatorio.',
            'attendance_status.in' => 'El estado de asistencia no es válido.',
            'points_earned.min' => 'Los puntos no pueden ser negativos.',
        ];
    }
}
