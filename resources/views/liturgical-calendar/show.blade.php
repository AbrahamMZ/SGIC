@extends('layouts.app')

@section('title', 'Ver Evento Litúrgico')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Encabezado -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detalle del Evento</h1>
            <p class="text-sm text-gray-600 mt-1">Información completa del evento litúrgico</p>
        </div>
        <div class="flex gap-3">
            @can('update', $liturgicalCalendar)
            <a href="{{ route('liturgical-calendar.edit', $liturgicalCalendar) }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Editar
            </a>
            @endcan
            <a href="{{ route('liturgical-calendar.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Volver al listado
            </a>
        </div>
    </div>

    <!-- Tarjeta de Información -->
    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <!-- Badge de Estado y Tipo -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <div class="flex items-center gap-3">
                @php
                    $typeBadges = [
                        'mass' => ['color' => 'bg-yellow-100 text-yellow-800', 'label' => 'Misa'],
                        'sacrament' => ['color' => 'bg-purple-100 text-purple-800', 'label' => 'Sacramento'],
                        'celebration' => ['color' => 'bg-green-100 text-green-800', 'label' => 'Celebración'],
                        'meeting' => ['color' => 'bg-blue-100 text-blue-800', 'label' => 'Reunión'],
                        'retreat' => ['color' => 'bg-indigo-100 text-indigo-800', 'label' => 'Retiro'],
                        'other' => ['color' => 'bg-gray-100 text-gray-800', 'label' => 'Otro'],
                    ];
                    $badge = $typeBadges[$liturgicalCalendar->event_type] ?? $typeBadges['other'];
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $badge['color'] }}">
                    {{ $badge['label'] }}
                </span>
                @if($liturgicalCalendar->is_recurring)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                        <svg class="w-3 h-3 mr-1" width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Recurrente
                    </span>
                @endif
                @if(!$liturgicalCalendar->is_active)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        Inactivo
                    </span>
                @endif
            </div>
            <span class="text-sm text-gray-500">
                Creado: {{ $liturgicalCalendar->created_at->format('d/m/Y H:i') }}
            </span>
        </div>

        <div class="p-6 space-y-6">
            <!-- Nombre del Evento -->
            <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ $liturgicalCalendar->event_name }}</h2>
                @if($liturgicalCalendar->description)
                    <p class="mt-2 text-gray-600">{{ $liturgicalCalendar->description }}</p>
                @endif
            </div>

            <!-- Información Principal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Fecha -->
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-400" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <dt class="text-sm font-medium text-gray-500">Fecha</dt>
                        <dd class="mt-1 text-base text-gray-900">{{ $liturgicalCalendar->event_date->format('d/m/Y') }}</dd>
                    </div>
                </div>

                <!-- Hora -->
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-400" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <dt class="text-sm font-medium text-gray-500">Hora</dt>
                        <dd class="mt-1 text-base text-gray-900">
                            {{ $liturgicalCalendar->event_time ? \Carbon\Carbon::parse($liturgicalCalendar->event_time)->format('H:i') : 'No especificada' }}
                        </dd>
                    </div>
                </div>

                <!-- Parroquia -->
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-400" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <dt class="text-sm font-medium text-gray-500">Parroquia</dt>
                        <dd class="mt-1 text-base text-gray-900">{{ $liturgicalCalendar->parish?->name ?? 'No asignada' }}</dd>
                    </div>
                </div>

                <!-- Lugar -->
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-400" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <dt class="text-sm font-medium text-gray-500">Lugar</dt>
                        <dd class="mt-1 text-base text-gray-900">{{ $liturgicalCalendar->location ?? 'No especificado' }}</dd>
                    </div>
                </div>

                <!-- Responsable -->
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-400" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <dt class="text-sm font-medium text-gray-500">Responsable</dt>
                        <dd class="mt-1 text-base text-gray-900">
                            {{ $liturgicalCalendar->responsibleUser?->full_name ?? 'No asignado' }}
                            @if($liturgicalCalendar->responsibleUser)
                                <span class="text-sm text-gray-500">({{ ucfirst($liturgicalCalendar->responsibleUser->role) }})</span>
                            @endif
                        </dd>
                    </div>
                </div>

                <!-- Estado -->
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-400" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <dt class="text-sm font-medium text-gray-500">Estado</dt>
                        <dd class="mt-1 text-base">
                            @if($liturgicalCalendar->is_active)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Activo
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Inactivo
                                </span>
                            @endif
                        </dd>
                    </div>
                </div>
            </div>

            <!-- Acciones -->
            <div class="pt-6 border-t border-gray-200 flex justify-end gap-3">
                @can('destroy', $liturgicalCalendar)
                <form action="{{ route('liturgical-calendar.destroy', $liturgicalCalendar) }}" method="POST" 
                      onsubmit="return confirm('¿Está seguro de desactivar este evento? Esta acción no se puede deshacer.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                        <svg class="w-4 h-4 inline-block mr-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Desactivar Evento
                    </button>
                </form>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection
