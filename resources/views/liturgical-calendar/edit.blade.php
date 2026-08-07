@extends('layouts.app')

@section('title', 'Editar Evento Litúrgico')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Encabezado -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Editar Evento Litúrgico</h1>
            <p class="text-sm text-gray-600 mt-1">Modifica la información del evento</p>
        </div>
        <a href="{{ route('liturgical-calendar.index') }}" 
           class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
            <svg class="w-4 h-4 mr-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver al listado
        </a>
    </div>

    <!-- Formulario -->
    <div class="bg-white rounded-xl shadow-md border border-gray-200">
        <form action="{{ route('liturgical-calendar.update', $liturgicalCalendar) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Sección: Información del Evento -->
            <div class="border-b border-gray-200 pb-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Información del Evento</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nombre del Evento -->
                    <div class="md:col-span-2">
                        <label for="event_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre del Evento <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="event_name" 
                               name="event_name" 
                               value="{{ old('event_name', $liturgicalCalendar->event_name) }}"
                               placeholder="Ej: Misa de San José"
                               required
                               maxlength="200"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('event_name') border-red-500 @enderror">
                        @error('event_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tipo de Evento -->
                    <div>
                        <label for="event_type" class="block text-sm font-medium text-gray-700 mb-2">
                            Tipo de Evento <span class="text-red-500">*</span>
                        </label>
                        <select id="event_type" 
                                name="event_type" 
                                required
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('event_type') border-red-500 @enderror">
                            <option value="">Seleccione un tipo</option>
                            <option value="mass" {{ old('event_type', $liturgicalCalendar->event_type) == 'mass' ? 'selected' : '' }}>Misa</option>
                            <option value="sacrament" {{ old('event_type', $liturgicalCalendar->event_type) == 'sacrament' ? 'selected' : '' }}>Sacramento</option>
                            <option value="celebration" {{ old('event_type', $liturgicalCalendar->event_type) == 'celebration' ? 'selected' : '' }}>Celebración</option>
                            <option value="meeting" {{ old('event_type', $liturgicalCalendar->event_type) == 'meeting' ? 'selected' : '' }}>Reunión</option>
                            <option value="retreat" {{ old('event_type', $liturgicalCalendar->event_type) == 'retreat' ? 'selected' : '' }}>Retiro</option>
                            <option value="other" {{ old('event_type', $liturgicalCalendar->event_type) == 'other' ? 'selected' : '' }}>Otro</option>
                        </select>
                        @error('event_type')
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
                                <option value="{{ $parish->id }}" {{ old('parish_id', $liturgicalCalendar->parish_id) == $parish->id ? 'selected' : '' }}>
                                    {{ $parish->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('parish_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Fecha del Evento -->
                    <div>
                        <label for="event_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Fecha del Evento <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="event_date" 
                               name="event_date" 
                               value="{{ old('event_date', $liturgicalCalendar->event_date?->format('Y-m-d')) }}"
                               required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('event_date') border-red-500 @enderror">
                        @error('event_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Hora del Evento -->
                    <div>
                        <label for="event_time" class="block text-sm font-medium text-gray-700 mb-2">
                            Hora del Evento
                        </label>
                        <input type="time" 
                               id="event_time" 
                               name="event_time" 
                               value="{{ old('event_time', $liturgicalCalendar->event_time) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('event_time') border-red-500 @enderror">
                        @error('event_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Lugar -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                            Lugar
                        </label>
                        <input type="text" 
                               id="location" 
                               name="location" 
                               value="{{ old('location', $liturgicalCalendar->location) }}"
                               placeholder="Ej: Capilla Principal"
                               maxlength="200"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('location') border-red-500 @enderror">
                        @error('location')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Responsable -->
                    <div>
                        <label for="responsible_user_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Responsable
                        </label>
                        <select id="responsible_user_id" 
                                name="responsible_user_id" 
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('responsible_user_id') border-red-500 @enderror">
                            <option value="">Seleccione un responsable</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('responsible_user_id', $liturgicalCalendar->responsible_user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->full_name }} - {{ ucfirst($user->role) }}
                                </option>
                            @endforeach
                        </select>
                        @error('responsible_user_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Sección: Configuración Adicional -->
            <div>
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Configuración Adicional</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Evento Recurrente -->
                    <div class="flex items-end">
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   id="is_recurring" 
                                   name="is_recurring" 
                                   value="1"
                                   {{ old('is_recurring', $liturgicalCalendar->is_recurring) ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="is_recurring" class="ml-2 text-sm font-medium text-gray-700">
                                Evento Recurrente
                            </label>
                        </div>
                    </div>

                    <!-- Activo -->
                    <div class="flex items-end">
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', $liturgicalCalendar->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">
                                Evento Activo
                            </label>
                        </div>
                    </div>

                    <!-- Descripción -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Descripción
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="4"
                                  placeholder="Descripción detallada del evento..."
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none @error('description') border-red-500 @enderror">{{ old('description', $liturgicalCalendar->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('liturgical-calendar.index') }}" 
                   class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors duration-200">
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 inline-block mr-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Actualizar Evento
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
