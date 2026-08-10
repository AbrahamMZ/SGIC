<?php

namespace App\Http\Requests\StoreSale;

use App\Models\StoreSale;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStoreSaleRequest extends FormRequest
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
            'student_id' => ['nullable', 'integer', 'exists:students,id'],
            'payment_method' => ['required', Rule::in(StoreSale::PAYMENT_METHODS)],
            'payment_received' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:store_products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Debe agregar al menos un producto.',
            'items.*.product_id.required' => 'El producto es obligatorio.',
            'items.*.quantity.min' => 'La cantidad debe ser al menos 1.',
            'payment_received.required' => 'El monto recibido es obligatorio.',
            'payment_method.required' => 'El método de pago es obligatorio.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->user()?->role !== 'admin') {
            $this->merge(['parish_id' => $this->user()?->parish_id]);
        }
    }
}
