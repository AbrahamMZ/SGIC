<?php

namespace App\Http\Requests\StoreProduct;

use App\Models\StoreProduct;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStoreProductRequest extends FormRequest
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
            'product_name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', Rule::in(StoreProduct::CATEGORIES)],
            'description' => ['nullable', 'string'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock_quantity' => ['sometimes', 'integer', 'min:0'],
            'minimum_stock' => ['sometimes', 'integer', 'min:0'],
            'unit_of_measure' => ['sometimes', 'string', 'max:50'],
            'barcode' => ['nullable', 'string', 'max:100', 'unique:store_products,barcode'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'product_name.required' => 'El nombre del producto es obligatorio.',
            'unit_price.required' => 'El precio de venta es obligatorio.',
            'barcode.unique' => 'El código de barras ya está registrado.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->user()?->role !== 'admin') {
            $this->merge(['parish_id' => $this->user()?->parish_id]);
        }
    }
}
