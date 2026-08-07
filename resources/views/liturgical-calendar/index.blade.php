@extends('layouts.app')

@section('title', 'Calendario Litúrgico - SIGC')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: #1e40af;">Calendario Litúrgico</h1>
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario')
            <a href="{{ route('liturgical-calendar.create') }}" class="btn btn-primary">
                + Nuevo Evento
            </a>
        @endif
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 2rem;">
        <form action="{{ route('liturgical-calendar.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <label for="parish_id" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Parroquia</label>
                <select 
                    id="parish_id" 
                    name="parish_id" 
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
                    <option value="">Todas</option>
                    @if(auth()->user()->role === 'admin')
                        @foreach($parishes ?? [] as $parish)
                            <option value="{{ $parish->id }}" {{ request('parish_id') == $parish->id ? 'selected' : '' }}>
                                {{ $parish->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            
            <div>
                <label for="event_type" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Tipo de Evento</label>
                <select 
                    id="event_type" 
                    name="event_type" 
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
                    <option value="">Todos</option>
                    <option value="mass" {{ request('event_type') === 'mass' ? 'selected' : '' }}>Misa</option>
                    <option value="sacrament" {{ request('event_type') === 'sacrament' ? 'selected' : '' }}>Sacramento</option>
                    <option value="celebration" {{ request('event_type') === 'celebration' ? 'selected' : '' }}>Celebración</option>
                    <option value="meeting" {{ request('event_type') === 'meeting' ? 'selected' : '' }}>Reunión</option>
                    <option value="retreat" {{ request('event_type') === 'retreat' ? 'selected' : '' }}>Retiro</option>
                    <option value="other" {{ request('event_type') === 'other' ? 'selected' : '' }}>Otro</option>
                </select>
            </div>
            
            <div>
                <label for="start_date" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Fecha Inicio</label>
                <input 
                    type="date" 
                    id="start_date" 
                    name="start_date" 
                    value="{{ request('start_date') }}" 
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
            </div>
            
            <div>
                <label for="end_date" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Fecha Fin</label>
                <input 
                    type="date" 
                    id="end_date" 
                    name="end_date" 
                    value="{{ request('end_date') }}" 
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
            </div>
            
            <div>
                <label for="is_recurring" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Eventos Recurrentes</label>
                <select 
                    id="is_recurring" 
                    name="is_recurring" 
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
                    <option value="">Todos</option>
                    <option value="1" {{ request('is_recurring') === '1' ? 'selected' : '' }}>Sí</option>
                    <option value="0" {{ request('is_recurring') === '0' ? 'selected' : '' }}>No</option>
                </select>
            </div>
            
            <div style="display: flex; align-items: flex-end;">
                <button type="submit" class="btn btn-primary" style="margin-right: 0.5rem;">Filtrar</button>
                <a href="{{ route('liturgical-calendar.index') }}" class="btn" style="background-color: #6b7280; color: white;">Limpiar</a>
            </div>
        </form>
    </div>

    <!-- Tabla de Eventos Litúrgicos -->
    <div class="card">
        @if($events->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Evento</th>
                        <th>Tipo</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Lugar</th>
                        <th>Parroquia</th>
                        <th>Responsable</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                        <tr>
                            <td>
                                <strong>{{ $event->event_name }}</strong>
                                @if($event->is_recurring)
                                    <span style="display: inline-block; margin-left: 0.5rem; padding: 0.125rem 0.375rem; border-radius: 0.25rem; font-size: 0.625rem; background-color: #dbeafe; color: #1e40af;">RECURRENTE</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $typeLabels = [
                                        'mass' => 'Misa',
                                        'sacrament' => 'Sacramento',
                                        'celebration' => 'Celebración',
                                        'meeting' => 'Reunión',
                                        'retreat' => 'Retiro',
                                        'other' => 'Otro',
                                    ];
                                    $typeColors = [
                                        'mass' => '#3498db',
                                        'sacrament' => '#9b59b6',
                                        'celebration' => '#e74c3c',
                                        'meeting' => '#f39c12',
                                        'retreat' => '#1abc9c',
                                        'other' => '#95a5a6',
                                    ];
                                    $label = $typeLabels[$event->event_type] ?? 'Otro';
                                    $color = $typeColors[$event->event_type] ?? '#95a5a6';
                                @endphp
                                <span style="display: inline-block; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; background-color: {{ $color }}; color: white;">
                                    {{ $label }}
                                </span>
                            </td>
                            <td>{{ $event->event_date->format('d/m/Y') }}</td>
                            <td>
                                @if($event->start_time && $event->end_time)
                                    {{ $event->start_time }} - {{ $event->end_time }}
                                @elseif($event->start_time)
                                    {{ $event->start_time }}
                                @else
                                    <span style="color: #6b7280;">N/A</span>
                                @endif
                            </td>
                            <td>{{ $event->location ?? 'N/A' }}</td>
                            <td>{{ $event->parish?->name ?? 'N/A' }}</td>
                            <td>{{ $event->responsibleUser?->full_name ?? 'N/A' }}</td>
                            <td style="text-align: right;">
                                <a href="{{ route('liturgical-calendar.show', $event) }}" class="btn" style="background-color: #3b82f6; color: white; padding: 0.25rem 0.5rem; font-size: 0.75rem;">Ver</a>
                                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario')
                                    <a href="{{ route('liturgical-calendar.edit', $event) }}" class="btn" style="background-color: #f59e0b; color: white; padding: 0.25rem 0.5rem; font-size: 0.75rem;">Editar</a>
                                @endif
                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('liturgical-calendar.destroy', $event) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Está seguro de desactivar este evento?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">Desactivar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Paginación -->
            <div style="margin-top: 1.5rem;">
                {{ $events->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 3rem;">
                <p style="color: #6b7280; font-size: 1.125rem;">No se encontraron eventos litúrgicos para los filtros seleccionados.</p>
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario')
                    <a href="{{ route('liturgical-calendar.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Registrar nuevo evento</a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Scripts adicionales para la página de calendario litúrgico si son necesarios
</script>
@endpush
