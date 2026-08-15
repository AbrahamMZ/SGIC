<?php

namespace App\Http\Requests\Group;

use App\Models\GroupCatechist;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignCatechistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'role' => ['required', Rule::in(GroupCatechist::ROLES)],
            'replace_titular' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'El catequista es obligatorio.',
            'role.required' => 'El rol en el grupo es obligatorio.',
            'role.in' => 'El rol debe ser titular o auxiliar.',
        ];
    }
}
