<?php

namespace App\Http\Requests\Transaction;

use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTransactionRequest extends FormRequest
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
            'amount' => ['sometimes', 'numeric', 'gt:0'],
            'payment_method' => ['nullable', Rule::in(Transaction::PAYMENT_METHODS)],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'transaction_date' => ['sometimes', 'date'],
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
            'amount.gt' => 'El monto debe ser mayor a cero.',
        ];
    }
}
