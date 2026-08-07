@extends('layouts.app')

@section('title', 'Detalle del Estudiante - SIGC')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <a href="{{ route('students.index') }}" class="text-blue-600 hover:text-blue-800">Estudiantes</a>
            <span class="text-gray-400">/</span>
            {{ $student->full_name }}
        </h1>
        <div class="space-x-2">
            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario')
                <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">
                    ✏️ Editar
                </a>
            @endif
            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                ← Volver al Listado
            </a>
        </div>
    </div>

    <!-- Información Principal -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Foto y Datos Básicos -->
        <div class="bg-white rounded-lg shadow-md p-6 md:col-span-1">
            <div class="text-center mb-4">
                @if($student->photo_path)
                    <img src="{{ asset('storage/' . $student->photo_path) }}" alt="{{ $student->full_name }}" 
                         class="w-32 h-32 rounded-full object-cover mx-auto border-4 border-blue-200">
                @else
                    <div class="w-32 h-32 rounded-full bg-blue-100 flex items-center justify-center mx-auto border-4 border-blue-200">
                        <span class="text-4xl font-bold text-blue-600">
                            {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
                        </span>
                    </div>
                @endif
                <h2 class="text-xl font-semibold text-gray-800 mt-4">{{ $student->full_name }}</h2>
                <p class="text-gray-500">{{ $student->age }} años</p>
                <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm font-medium {{ $student->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $student->is_active ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
            
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Género:</span>
                    <span class="font-medium">{{ $student->gender === 'M' ? 'Masculino' : 'Femenino' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Fecha de Nacimiento:</span>
                    <span class="font-medium">{{ $student->date_of_birth->format('d/m/Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Parroquia:</span>
                    <span class="font-medium">{{ $student->parish?->name ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        <!-- Información de Contacto y Sacramental -->
        <div class="bg-white rounded-lg shadow-md p-6 md:col-span-2">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Información de Contacto</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Dirección</label>
                    <p class="text-gray-800">{{ $student->address ?? 'No registrada' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Teléfono</label>
                    <p class="text-gray-800">{{ $student->phone ?? 'No registrado' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Email</label>
                    <p class="text-gray-800">{{ $student->email ?? 'No registrado' }}</p>
                </div>
            </div>

            <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Información Sacramental</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Bautizado</label>
                    <p class="text-gray-800">
                        @if($student->is_baptized)
                            <span class="text-green-600 font-medium">✓ Sí</span>
                        @else
                            <span class="text-red-600 font-medium">✗ No</span>
                        @endif
                    </p>
                </div>
                @if($student->is_baptized)
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Certificado de Bautismo</label>
                        <p class="text-gray-800">{{ $student->baptism_certificate_number ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Fecha de Bautismo</label>
                        <p class="text-gray-800">{{ $student->baptism_date?->format('d/m/Y') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Parroquia de Bautismo</label>
                        <p class="text-gray-800">{{ $student->baptism_parish ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Primera Comunión</label>
                        <p class="text-gray-800">{{ $student->first_communion_date?->format('d/m/Y') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Confirmación</label>
                        <p class="text-gray-800">{{ $student->confirmation_date?->format('d/m/Y') ?? 'N/A' }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Contactos Familiares -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Contactos Familiares</h2>
        @if($student->familyContacts->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Parentesco</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teléfono</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ocupación</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Primario</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Emergencia</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($student->familyContacts as $contact)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $contact->relationship_type }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $contact->first_name }} {{ $contact->last_name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $contact->phone }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $contact->email ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $contact->occupation ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    @if($contact->is_primary_contact)
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-100 text-green-600">✓</span>
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    @if($contact->is_emergency_contact)
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-red-100 text-red-600">!</span>
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">No hay contactos familiares registrados.</p>
        @endif
    </div>

    <!-- Documentos -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Documentos</h2>
        @if($student->documents->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Número</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entidad Emisora</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha de Emisión</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Válido</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($student->documents as $document)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $document->document_type }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $document->document_number ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $document->issuing_entity ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $document->issue_date?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    @if($document->is_valid)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Válido</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">No válido</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    @if($document->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Activo</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactivo</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">No hay documentos registrados.</p>
        @endif
    </div>

    <!-- Inscripciones -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Inscripciones</h2>
        @if($student->enrollments->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Año Lectivo</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grado/Categoría</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha de Inscripción</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($student->enrollments as $enrollment)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $enrollment->school_year }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $enrollment->academicLevel?->level_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $enrollment->enrollment_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    @if($enrollment->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Activo</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactivo</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">No hay inscripciones registradas.</p>
        @endif
    </div>
</div>
@endsection
