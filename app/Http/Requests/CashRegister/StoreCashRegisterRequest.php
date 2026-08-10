<?php

namespace App\Http\Requests\CashRegister;

use Illuminate\Foundation\Http\FormRequest;

class StoreCashRegisterRequest extends FormRequest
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
            'register_date' => ['required', 'date'],
            'opening_balance' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'register_date.required' => 'La fecha de caja es obligatoria.',
            'opening_balance.required' => 'El saldo inicial es obligatorio.',
            'opening_balance.min' => 'El saldo inicial no puede ser negativo.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->user()?->role !== 'admin') {
            $this->merge(['parish_id' => $this->user()?->parish_id]);
        }
    }
}
