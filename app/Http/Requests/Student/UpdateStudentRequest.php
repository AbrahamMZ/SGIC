<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // La autorización se maneja en el middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $studentId = $this->route('student')?->id ?? $this->route('student');

        return [
            // Datos del estudiante
            'parish_id' => ['sometimes', 'required', 'exists:parishes,id'],
            'first_name' => ['sometimes', 'required', 'string', 'max:100'],
            'last_name' => ['sometimes', 'required', 'string', 'max:100'],
            'second_last_name' => ['nullable', 'string', 'max:100'],
            'date_of_birth' => ['sometimes', 'required', 'date', 'before:today'],
            'gender' => ['sometimes', 'required', Rule::in(['M', 'F'])],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'baptism_certificate_number' => ['nullable', 'string', 'max:100'],
            'baptism_date' => ['nullable', 'date'],
            'baptism_parish' => ['nullable', 'string', 'max:255'],
            'first_communion_date' => ['nullable', 'date'],
            'confirmation_date' => ['nullable', 'date'],
            'is_baptized' => ['boolean'],
            'is_active' => ['boolean'],
            
            // Contactos familiares
            'family_contacts' => ['nullable', 'array'],
            'family_contacts.*.id' => ['nullable', 'exists:family_contacts,id'],
            'family_contacts.*.relationship_type' => ['required_with:family_contacts', 'string', 'max:100'],
            'family_contacts.*.first_name' => ['required_with:family_contacts', 'string', 'max:100'],
            'family_contacts.*.last_name' => ['required_with:family_contacts', 'string', 'max:100'],
            'family_contacts.*.phone' => ['required_with:family_contacts', 'string', 'max:20'],
            'family_contacts.*.email' => ['nullable', 'email', 'max:255'],
            'family_contacts.*.address' => ['nullable', 'string'],
            'family_contacts.*.occupation' => ['nullable', 'string', 'max:255'],
            'family_contacts.*.is_emergency_contact' => ['boolean'],
            'family_contacts.*.is_primary_contact' => ['boolean'],
            'family_contacts.*.is_active' => ['boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'parish_id.exists' => 'La parroquia seleccionada no existe.',
            'first_name.required' => 'El nombre es obligatorio.',
            'last_name.required' => 'El apellido es obligatorio.',
            'date_of_birth.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'gender.in' => 'El género debe ser M (Masculino) o F (Femenino).',
        ];
    }
}
