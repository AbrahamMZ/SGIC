@extends('layouts.app')

@section('title', 'Nueva Inscripción')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Encabezado -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Nueva Inscripción</h1>
            <p class="text-sm text-gray-600 mt-1">Registra una nueva inscripción en el sistema</p>
        </div>
        <a href="{{ route('enrollments.index') }}" 
           class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
            <svg class="w-4 h-4 mr-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver al listado
        </a>
    </div>

    <!-- Formulario -->
    <div class="bg-white rounded-xl shadow-md border border-gray-200">
        <form action="{{ route('enrollments.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <!-- Sección: Datos del Estudiante -->
            <div class="border-b border-gray-200 pb-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Datos del Estudiante</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Estudiante -->
                    <div class="md:col-span-2">
                        <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Estudiante <span class="text-red-500">*</span>
                        </label>
                        <select id="student_id" 
                                name="student_id" 
                                required
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('student_id') border-red-500 @enderror">
                            <option value="">Seleccione un estudiante</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->full_name }} - {{ $student->parish?->name ?? 'Sin Parroquia' }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Sección: Datos Académicos -->
            <div class="border-b border-gray-200 pb-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Datos Académicos</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nivel Académico -->
                    <div>
                        <label for="academic_level_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Grado/Categoría <span class="text-red-500">*</span>
                        </label>
                        <select id="academic_level_id" 
                                name="academic_level_id" 
                                required
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('academic_level_id') border-red-500 @enderror">
                            <option value="">Seleccione un nivel académico</option>
                            @foreach($academicLevels as $level)
                                <option value="{{ $level->id }}" {{ old('academic_level_id') == $level->id ? 'selected' : '' }}>
                                    {{ $level->level_name }} ({{ $level->level_code }})
                                </option>
                            @endforeach
                        </select>
                        @error('academic_level_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Parroquia -->
                    <div>
                        <label for="parish_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Parroquia <span class="text-red-500">*</span>
                        </label>
                        <select id="parish_id" 
                                name="parish_id" 
                                required
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('parish_id') border-red-500 @enderror">
                            <option value="">Seleccione una parroquia</option>
                            @foreach($parishes as $parish)
                                <option value="{{ $parish->id }}" {{ old('parish_id') == $parish->id ? 'selected' : '' }}>
                                    {{ $parish->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('parish_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Año Lectivo -->
                    <div>
                        <label for="school_year" class="block text-sm font-medium text-gray-700 mb-2">
                            Año Lectivo <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="school_year" 
                               name="school_year" 
                               value="{{ old('school_year', date('Y') >= 8 ? (date('Y') . '-' . (date('Y') + 1)) : ((date('Y') - 1) . '-' . date('Y'))) }}"
                               placeholder="Ej: 2026-2027"
                               required
                               pattern="\d{4}-\d{4}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('school_year') border-red-500 @enderror">
                        @error('school_year')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Formato: AAAA-AAAA (ej: 2026-2027)</p>
                    </div>

                    <!-- Fecha de Inscripción -->
                    <div>
                        <label for="enrollment_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Fecha de Inscripción <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="enrollment_date" 
                               name="enrollment_date" 
                               value="{{ old('enrollment_date', date('Y-m-d')) }}"
                               required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('enrollment_date') border-red-500 @enderror">
                        @error('enrollment_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Sección: Estado y Observaciones -->
            <div>
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Estado y Observaciones</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Estado -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            Estado <span class="text-red-500">*</span>
                        </label>
                        <select id="status" 
                                name="status" 
                                required
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('status') border-red-500 @enderror">
                            <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pendiente</option>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Activo</option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completado</option>
                            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Activo -->
                    <div class="flex items-end">
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">
                                Inscripción Activa
                            </label>
                        </div>
                    </div>

                    <!-- Observaciones -->
                    <div class="md:col-span-2">
                        <label for="observation" class="block text-sm font-medium text-gray-700 mb-2">
                            Observaciones
                        </label>
                        <textarea id="observation" 
                                  name="observation" 
                                  rows="3"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none @error('observation') border-red-500 @enderror">{{ old('observation') }}</textarea>
                        @error('observation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('enrollments.index') }}" 
                   class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors duration-200">
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 inline-block mr-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Guardar Inscripción
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Validación adicional del año lectivo
document.getElementById('school_year').addEventListener('blur', function() {
    const value = this.value;
    const pattern = /^\d{4}-\d{4}$/;
    
    if (value && !pattern.test(value)) {
        alert('El formato del año lectivo debe ser AAAA-AAAA (ej: 2026-2027)');
        this.focus();
    }
});
</script>
@endpush
