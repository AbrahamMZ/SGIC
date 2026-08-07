@extends('layouts.app')

@section('title', 'Inscripciones - SIGC')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: #1e40af;">Inscripciones</h1>
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario')
            <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
                + Nueva Inscripción
            </a>
        @endif
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 2rem;">
        <form action="{{ route('enrollments.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <label for="student_id" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Estudiante</label>
                <select 
                    id="student_id" 
                    name="student_id" 
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
                    <option value="">Todos</option>
                    @foreach($students ?? [] as $student)
                        <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label for="academic_level_id" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Grado/Categoría</label>
                <select 
                    id="academic_level_id" 
                    name="academic_level_id" 
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
                    <option value="">Todos</option>
                    @foreach($academicLevels ?? [] as $level)
                        <option value="{{ $level->id }}" {{ request('academic_level_id') == $level->id ? 'selected' : '' }}>
                            {{ $level->level_name }} - {{ $level->level_code }}
                        </option>
                    @endforeach
                </select>
            </div>
            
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
                <label for="school_year" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Año Lectivo</label>
                <input 
                    type="text" 
                    id="school_year" 
                    name="school_year" 
                    value="{{ request('school_year', date('Y') . '-' . (date('Y') + 1)) }}" 
                    placeholder="Ej: 2026-2027"
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
            </div>
            
            <div>
                <label for="status" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Estado</label>
                <select 
                    id="status" 
                    name="status" 
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
                    <option value="">Todos</option>
                    <option value="activo" {{ request('status') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('status') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                    <option value="completado" {{ request('status') === 'completado' ? 'selected' : '' }}>Completado</option>
                    <option value="retirado" {{ request('status') === 'retirado' ? 'selected' : '' }}>Retirado</option>
                </select>
            </div>
            
            <div style="display: flex; align-items: flex-end;">
                <button type="submit" class="btn btn-primary" style="margin-right: 0.5rem;">Filtrar</button>
                <a href="{{ route('enrollments.index') }}" class="btn" style="background-color: #6b7280; color: white;">Limpiar</a>
            </div>
        </form>
    </div>

    <!-- Tabla de Inscripciones -->
    <div class="card">
        @if($enrollments->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Estudiante</th>
                        <th>Parroquia</th>
                        <th>Grado/Categoría</th>
                        <th>Fecha de Inscripción</th>
                        <th>Año Lectivo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enrollments as $enrollment)
                        <tr>
                            <td>
                                <strong>{{ $enrollment->student?->full_name ?? 'N/A' }}</strong>
                            </td>
                            <td>{{ $enrollment->parish?->name ?? 'N/A' }}</td>
                            <td>
                                @if($enrollment->academicLevel)
                                    {{ $enrollment->academicLevel->level_name }} - {{ $enrollment->academicLevel->level_code }}
                                @else
                                    <span style="color: #6b7280;">N/A</span>
                                @endif
                            </td>
                            <td>{{ $enrollment->enrollment_date->format('d/m/Y') }}</td>
                            <td>{{ $enrollment->school_year }}</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'activo' => ['bg' => '#d1fae5', 'color' => '#065f46'],
                                        'inactivo' => ['bg' => '#fee2e2', 'color' => '#991b1b'],
                                        'completado' => ['bg' => '#dbeafe', 'color' => '#1e40af'],
                                        'retirado' => ['bg' => '#fef3c7', 'color' => '#92400e'],
                                    ];
                                    $colors = $statusColors[$enrollment->status] ?? ['bg' => '#f3f4f6', 'color' => '#374151'];
                                @endphp
                                <span style="display: inline-block; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; background-color: {{ $colors['bg'] }}; color: {{ $colors['color'] }};">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('enrollments.show', $enrollment) }}" class="btn" style="background-color: #3b82f6; color: white; padding: 0.25rem 0.5rem; font-size: 0.75rem;">Ver</a>
                                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario')
                                    <a href="{{ route('enrollments.edit', $enrollment) }}" class="btn" style="background-color: #f59e0b; color: white; padding: 0.25rem 0.5rem; font-size: 0.75rem;">Editar</a>
                                @endif
                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Está seguro de desactivar esta inscripción?');">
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
                {{ $enrollments->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 3rem;">
                <p style="color: #6b7280; font-size: 1.125rem;">No se encontraron inscripciones para los filtros seleccionados.</p>
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario')
                    <a href="{{ route('enrollments.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Registrar nueva inscripción</a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Scripts adicionales para la página de inscripciones si son necesarios
</script>
@endpush
