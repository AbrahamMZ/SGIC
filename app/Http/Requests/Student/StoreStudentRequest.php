<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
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
        return [
            // Datos del estudiante
            'parish_id' => ['required', 'exists:parishes,id'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'second_last_name' => ['nullable', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['M', 'F'])],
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
            
            // Contactos familiares (al menos uno requerido)
            'family_contacts' => ['required', 'array', 'min:1'],
            'family_contacts.*.relationship_type' => ['required', 'string', 'max:100'],
            'family_contacts.*.first_name' => ['required', 'string', 'max:100'],
            'family_contacts.*.last_name' => ['required', 'string', 'max:100'],
            'family_contacts.*.phone' => ['required', 'string', 'max:20'],
            'family_contacts.*.email' => ['nullable', 'email', 'max:255'],
            'family_contacts.*.address' => ['nullable', 'string'],
            'family_contacts.*.occupation' => ['nullable', 'string', 'max:255'],
            'family_contacts.*.is_emergency_contact' => ['boolean'],
            'family_contacts.*.is_primary_contact' => ['boolean'],
            'family_contacts.*.is_active' => ['boolean'],
            
            // Documentos (opcionales)
            'documents' => ['nullable', 'array'],
            'documents.*.document_type' => ['required_with:documents', 'string', 'max:50'],
            'documents.*.document_number' => ['nullable', 'string', 'max:100'],
            'documents.*.issue_date' => ['nullable', 'date'],
            'documents.*.expiry_date' => ['nullable', 'date'],
            'documents.*.issuing_entity' => ['nullable', 'string', 'max:255'],
            'documents.*.file_path' => ['nullable', 'string', 'max:500'],
            'documents.*.observation' => ['nullable', 'string'],
            'documents.*.is_valid' => ['boolean'],
            'documents.*.is_active' => ['boolean'],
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
            'parish_id.required' => 'La parroquia es obligatoria.',
            'parish_id.exists' => 'La parroquia seleccionada no existe.',
            'first_name.required' => 'El nombre es obligatorio.',
            'last_name.required' => 'El apellido es obligatorio.',
            'date_of_birth.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'gender.in' => 'El género debe ser M (Masculino) o F (Femenino).',
            'family_contacts.required' => 'Al menos un contacto familiar es obligatorio.',
            'family_contacts.min' => 'Debe registrar al menos un contacto familiar.',
        ];
    }
}
