@extends('layouts.app')

@section('title', 'Estudiantes - SIGC')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: #1e40af;">Estudiantes</h1>
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario' || auth()->user()->role === 'catequista')
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                + Nuevo Estudiante
            </a>
        @endif
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 2rem;">
        <form action="{{ route('students.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <label for="search" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Buscar</label>
                <input 
                    type="text" 
                    id="search" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Nombre, apellido, email..."
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
            </div>
            
            <div>
                <label for="gender" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Género</label>
                <select 
                    id="gender" 
                    name="gender" 
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
                    <option value="">Todos</option>
                    <option value="M" {{ request('gender') === 'M' ? 'selected' : '' }}>Masculino</option>
                    <option value="F" {{ request('gender') === 'F' ? 'selected' : '' }}>Femenino</option>
                </select>
            </div>
            
            <div>
                <label for="is_active" style="display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem;">Estado</label>
                <select 
                    id="is_active" 
                    name="is_active" 
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"
                >
                    <option value="">Todos</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Activos</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactivos</option>
                </select>
            </div>
            
            <div style="display: flex; align-items: flex-end;">
                <button type="submit" class="btn btn-primary" style="margin-right: 0.5rem;">Filtrar</button>
                <a href="{{ route('students.index') }}" class="btn" style="background-color: #6b7280; color: white;">Limpiar</a>
            </div>
        </form>
    </div>

    <!-- Tabla de Estudiantes -->
    <div class="card">
        @if($students->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Nombre Completo</th>
                        <th>Género</th>
                        <th>Fecha de Nacimiento</th>
                        <th>Edad</th>
                        <th>Parroquia</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Bautizado</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr>
                            <td>
                                <strong>{{ $student->full_name }}</strong>
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; background-color: {{ $student->gender === 'M' ? '#dbeafe' : '#fce7f3' }}; color: #374151;">
                                    {{ $student->gender === 'M' ? 'M' : 'F' }}
                                </span>
                            </td>
                            <td>{{ $student->date_of_birth->format('d/m/Y') }}</td>
                            <td>{{ $student->age }} años</td>
                            <td>{{ $student->parish?->name ?? 'N/A' }}</td>
                            <td>{{ $student->phone ?? '-' }}</td>
                            <td>{{ $student->email ?? '-' }}</td>
                            <td>
                                @if($student->is_baptized)
                                    <span style="color: #059669;">✓ Sí</span>
                                @else
                                    <span style="color: #dc2626;">✗ No</span>
                                @endif
                            </td>
                            <td>
                                @if($student->is_active)
                                    <span style="display: inline-block; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; background-color: #d1fae5; color: #065f46;">
                                        Activo
                                    </span>
                                @else
                                    <span style="display: inline-block; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; background-color: #fee2e2; color: #991b1b;">
                                        Inactivo
                                    </span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('students.show', $student) }}" class="btn" style="background-color: #3b82f6; color: white; padding: 0.25rem 0.5rem; font-size: 0.75rem;">Ver</a>
                                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario')
                                    <a href="{{ route('students.edit', $student) }}" class="btn" style="background-color: #f59e0b; color: white; padding: 0.25rem 0.5rem; font-size: 0.75rem;">Editar</a>
                                @endif
                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('students.destroy', $student) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Está seguro de desactivar este estudiante?');">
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
                {{ $students->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 3rem;">
                <p style="color: #6b7280; font-size: 1.125rem;">No se encontraron estudiantes.</p>
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario' || auth()->user()->role === 'catequista')
                    <a href="{{ route('students.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Registrar primer estudiante</a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Scripts adicionales para la página de estudiantes si son necesarios
</script>
@endpush
