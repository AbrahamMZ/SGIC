<?php

namespace App\Http\Requests\Transaction;

use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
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
            'concept_id' => ['required', 'integer', 'exists:financial_concepts,id'],
            'student_id' => ['nullable', 'integer', 'exists:students,id'],
            'enrollment_id' => ['nullable', 'integer', 'exists:enrollments,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'type' => ['required', Rule::in(Transaction::TYPES)],
            'payment_method' => ['nullable', Rule::in(Transaction::PAYMENT_METHODS)],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'transaction_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'paid_date' => ['nullable', 'date'],
            'status' => ['sometimes', Rule::in(Transaction::STATUSES)],
            'notes' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'concept_id.required' => 'El concepto es obligatorio.',
            'amount.required' => 'El monto es obligatorio.',
            'amount.gt' => 'El monto debe ser mayor a cero.',
            'type.required' => 'El tipo de transacción es obligatorio.',
            'transaction_date.required' => 'La fecha de la transacción es obligatoria.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->user()?->role !== 'admin') {
            $this->merge(['parish_id' => $this->user()?->parish_id]);
        }
    }
}
