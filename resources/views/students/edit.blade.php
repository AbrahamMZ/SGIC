@extends('layouts.app')

@section('title', 'Editar Estudiante - SIGC')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <a href="{{ route('students.index') }}" class="text-blue-600 hover:text-blue-800">Estudiantes</a>
            <span class="text-gray-400">/</span>
            <a href="{{ route('students.show', $student) }}" class="text-blue-600 hover:text-blue-800">{{ $student->full_name }}</a>
            <span class="text-gray-400">/</span>
            Editar
        </h1>
        <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">
            ← Volver al Detalle
        </a>
    </div>

    <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Datos Personales -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Datos Personales</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">Nombre <span class="text-red-500">*</span></label>
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $student->first_name) }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('first_name') border-red-500 @enderror">
                    @error('first_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Apellido Paterno <span class="text-red-500">*</span></label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $student->last_name) }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('last_name') border-red-500 @enderror">
                    @error('last_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="second_last_name" class="block text-sm font-medium text-gray-700 mb-1">Apellido Materno</label>
                    <input type="text" id="second_last_name" name="second_last_name" value="{{ old('second_last_name', $student->second_last_name) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1">Fecha de Nacimiento <span class="text-red-500">*</span></label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('date_of_birth') border-red-500 @enderror">
                    @error('date_of_birth')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Género <span class="text-red-500">*</span></label>
                    <select id="gender" name="gender" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('gender') border-red-500 @enderror">
                        <option value="">Seleccione</option>
                        <option value="M" {{ old('gender', $student->gender) === 'M' ? 'selected' : '' }}>Masculino</option>
                        <option value="F" {{ old('gender', $student->gender) === 'F' ? 'selected' : '' }}>Femenino</option>
                    </select>
                    @error('gender')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="parish_id" class="block text-sm font-medium text-gray-700 mb-1">Parroquia <span class="text-red-500">*</span></label>
                    <select id="parish_id" name="parish_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('parish_id') border-red-500 @enderror">
                        <option value="">Seleccione Parroquia</option>
                        @foreach($parishes as $parish)
                            <option value="{{ $parish->id }}" {{ old('parish_id', $student->parish_id) == $parish->id ? 'selected' : '' }}>
                                {{ $parish->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('parish_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-3">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                    <textarea id="address" name="address" rows="2"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address', $student->address) }}</textarea>
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone) }}" placeholder="+1-555-1234"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                    <select id="is_active" name="is_active"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1" {{ old('is_active', $student->is_active) ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ !old('is_active', $student->is_active) ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Datos Sacramentales -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Datos Sacramentales</h2>
            
            <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_baptized" value="1" {{ old('is_baptized', $student->is_baptized) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm font-medium text-gray-700">¿Está Bautizado?</span>
                </label>
            </div>

            <div id="baptism-fields" class="grid grid-cols-1 md:grid-cols-3 gap-4 {{ !old('is_baptized', $student->is_baptized) ? 'hidden opacity-50' : '' }}">
                <div>
                    <label for="baptism_certificate_number" class="block text-sm font-medium text-gray-700 mb-1">Número de Certificado de Bautismo</label>
                    <input type="text" id="baptism_certificate_number" name="baptism_certificate_number" value="{{ old('baptism_certificate_number', $student->baptism_certificate_number) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="baptism_date" class="block text-sm font-medium text-gray-700 mb-1">Fecha de Bautismo</label>
                    <input type="date" id="baptism_date" name="baptism_date" value="{{ old('baptism_date', $student->baptism_date?->format('Y-m-d')) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="baptism_parish" class="block text-sm font-medium text-gray-700 mb-1">Parroquia de Bautismo</label>
                    <input type="text" id="baptism_parish" name="baptism_parish" value="{{ old('baptism_parish', $student->baptism_parish) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="first_communion_date" class="block text-sm font-medium text-gray-700 mb-1">Primera Comunión</label>
                    <input type="date" id="first_communion_date" name="first_communion_date" value="{{ old('first_communion_date', $student->first_communion_date?->format('Y-m-d')) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="confirmation_date" class="block text-sm font-medium text-gray-700 mb-1">Confirmación</label>
                    <input type="date" id="confirmation_date" name="confirmation_date" value="{{ old('confirmation_date', $student->confirmation_date?->format('Y-m-d')) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <!-- Contactos Familiares Existentes -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4 border-b pb-2">
                <h2 class="text-lg font-semibold text-gray-800">Contactos Familiares Existentes</h2>
                <button type="button" onclick="addFamilyContact()" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    + Agregar Nuevo Contacto
                </button>
            </div>
            
            <div id="family-contacts-container">
                @foreach($student->familyContacts as $index => $contact)
                    <div class="family-contact-item grid grid-cols-1 md:grid-cols-4 gap-4 mb-4 p-4 bg-gray-50 rounded-md relative">
                        <input type="hidden" name="family_contacts[{{ $index }}][id]" value="{{ $contact->id }}">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Parentesco</label>
                            <input type="text" name="family_contacts[{{ $index }}][relationship_type]" value="{{ old("family_contacts.$index.relationship_type", $contact->relationship_type) }}"
                                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Nombre</label>
                            <input type="text" name="family_contacts[{{ $index }}][first_name]" value="{{ old("family_contacts.$index.first_name", $contact->first_name) }}"
                                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Apellido</label>
                            <input type="text" name="family_contacts[{{ $index }}][last_name]" value="{{ old("family_contacts.$index.last_name", $contact->last_name) }}"
                                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Teléfono</label>
                            <input type="text" name="family_contacts[{{ $index }}][phone]" value="{{ old("family_contacts.$index.phone", $contact->phone) }}"
                                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
                            <input type="email" name="family_contacts[{{ $index }}][email]" value="{{ old("family_contacts.$index.email", $contact->email) }}"
                                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Ocupación</label>
                            <input type="text" name="family_contacts[{{ $index }}][occupation]" value="{{ old("family_contacts.$index.occupation", $contact->occupation) }}"
                                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>
                        <div class="flex items-center space-x-4">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="family_contacts[{{ $index }}][is_primary_contact]" value="1" {{ old("family_contacts.$index.is_primary_contact", $contact->is_primary_contact) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-1 text-xs text-gray-600">Contacto Primario</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="family_contacts[{{ $index }}][is_emergency_contact]" value="1" {{ old("family_contacts.$index.is_emergency_contact", $contact->is_emergency_contact) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-1 text-xs text-gray-600">Emergencia</span>
                            </label>
                            <button type="button" onclick="this.closest('.family-contact-item').remove()" class="text-red-500 hover:text-red-700 text-sm ml-auto">×</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-end space-x-4">
            <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">
                Cancelar
            </a>
            <button type="submit" class="btn btn-primary">
                Actualizar Estudiante
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
let familyContactCount = {{ $student->familyContacts->count() }};

function addFamilyContact() {
    const container = document.getElementById('family-contacts-container');
    const newContact = document.createElement('div');
    newContact.className = 'family-contact-item grid grid-cols-1 md:grid-cols-4 gap-4 mb-4 p-4 bg-gray-50 rounded-md relative';
    newContact.innerHTML = `
        <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-sm">×</button>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Parentesco</label>
            <input type="text" name="family_contacts[${familyContactCount}][relationship_type]" placeholder="Ej: Padre, Madre"
                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Nombre</label>
            <input type="text" name="family_contacts[${familyContactCount}][first_name]" placeholder="Nombre"
                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Apellido</label>
            <input type="text" name="family_contacts[${familyContactCount}][last_name]" placeholder="Apellido"
                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Teléfono</label>
            <input type="text" name="family_contacts[${familyContactCount}][phone]" placeholder="+1-555-1234"
                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
            <input type="email" name="family_contacts[${familyContactCount}][email]" placeholder="email@ejemplo.com"
                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Ocupación</label>
            <input type="text" name="family_contacts[${familyContactCount}][occupation]" placeholder="Ocupación"
                class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>
        <div class="flex items-center space-x-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="family_contacts[${familyContactCount}][is_primary_contact]" value="1"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <span class="ml-1 text-xs text-gray-600">Contacto Primario</span>
            </label>
            <label class="inline-flex items-center">
                <input type="checkbox" name="family_contacts[${familyContactCount}][is_emergency_contact]" value="1"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <span class="ml-1 text-xs text-gray-600">Emergencia</span>
            </label>
        </div>
    `;
    container.appendChild(newContact);
    familyContactCount++;
}

// Toggle baptism fields
document.querySelector('input[name="is_baptized"]').addEventListener('change', function() {
    const baptismFields = document.getElementById('baptism-fields');
    if (this.checked) {
        baptismFields.classList.remove('hidden', 'opacity-50');
    } else {
        baptismFields.classList.add('hidden', 'opacity-50');
    }
});
</script>
@endpush
@endsection
