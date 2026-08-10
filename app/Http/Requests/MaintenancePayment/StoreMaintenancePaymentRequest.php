<?php

namespace App\Http\Requests\MaintenancePayment;

use App\Models\MaintenancePayment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMaintenancePaymentRequest extends FormRequest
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
            'parish_id' => ['nullable', 'integer', 'exists:parishes,id'],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'enrollment_id' => ['required', 'integer', 'exists:enrollments,id'],
            'amount' => ['sometimes', 'numeric', 'min:0'],
            'payment_month' => ['required', 'integer', 'between:1,12'],
            'payment_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'due_date' => ['nullable', 'date'],
            'status' => ['sometimes', Rule::in(MaintenancePayment::STATUSES)],
            'payment_method' => ['nullable', Rule::in(MaintenancePayment::PAYMENT_METHODS)],
            'mark_as_paid' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'El estudiante es obligatorio.',
            'enrollment_id.required' => 'La inscripción es obligatoria.',
            'payment_month.required' => 'El mes de pago es obligatorio.',
            'payment_month.between' => 'El mes debe estar entre 1 y 12.',
            'payment_year.required' => 'El año de pago es obligatorio.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->user()?->role !== 'admin') {
            $this->merge(['parish_id' => $this->user()?->parish_id]);
        }
    }
}
