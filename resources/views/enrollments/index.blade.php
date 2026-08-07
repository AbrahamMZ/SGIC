@extends('layouts.app')

@section('title', 'Inscripciones - SIGC')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: #1e40af; font-size: 1.75rem; font-weight: 600;">Inscripciones</h1>
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario')
            <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
                + Nueva Inscripción
            </a>
        @endif
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 2rem;">
        <form action="{{ route('enrollments.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem;">
            <div>
                <label for="student_id" class="form-label">Estudiante</label>
                <select 
                    id="student_id" 
                    name="student_id" 
                    class="form-select"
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
                <label for="academic_level_id" class="form-label">Grado/Categoría</label>
                <select 
                    id="academic_level_id" 
                    name="academic_level_id" 
                    class="form-select"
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
                <label for="parish_id" class="form-label">Parroquia</label>
                <select 
                    id="parish_id" 
                    name="parish_id" 
                    class="form-select"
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
                <label for="school_year" class="form-label">Año Lectivo</label>
                <input 
                    type="text" 
                    id="school_year" 
                    name="school_year" 
                    value="{{ request('school_year', date('Y') . '-' . (date('Y') + 1)) }}" 
                    placeholder="Ej: 2026-2027"
                    class="form-input"
                >
            </div>
            
            <div>
                <label for="status" class="form-label">Estado</label>
                <select 
                    id="status" 
                    name="status" 
                    class="form-select"
                >
                    <option value="">Todos</option>
                    <option value="activo" {{ request('status') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('status') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                    <option value="completado" {{ request('status') === 'completado' ? 'selected' : '' }}>Completado</option>
                    <option value="retirado" {{ request('status') === 'retirado' ? 'selected' : '' }}>Retirado</option>
                </select>
            </div>
            
            <div style="display: flex; align-items: flex-end; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">Limpiar</a>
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
                        <th style="text-align: right;">Acciones</th>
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
                                    <span class="text-muted">N/A</span>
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
                                <span class="badge" style="background-color: {{ $colors['bg'] }}; color: {{ $colors['color'] }};">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('enrollments.show', $enrollment) }}" class="btn btn-sm" style="background-color: #3b82f6; color: white;">Ver</a>
                                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario')
                                    <a href="{{ route('enrollments.edit', $enrollment) }}" class="btn btn-sm" style="background-color: #f59e0b; color: white;">Editar</a>
                                @endif
                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Está seguro de desactivar esta inscripción?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Desactivar</button>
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
