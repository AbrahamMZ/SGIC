@extends('layouts.app')

@section('title', 'Dashboard - SIGC')

@section('content')
<div class="container">
    <h1 style="margin-bottom: 2rem; color: #1e40af;">
        Dashboard 
        @if($stats['user_role'] === 'admin')
            <span style="font-size: 0.875rem; color: #6b7280; font-weight: normal;">(Administrador Global)</span>
        @elseif($stats['user_role'] === 'secretario')
            <span style="font-size: 0.875rem; color: #6b7280; font-weight: normal;">(Secretario)</span>
        @else
            <span style="font-size: 0.875rem; color: #6b7280; font-weight: normal;">(Catequista)</span>
        @endif
    </h1>

    @if(isset($stats['user_parish']))
        <div class="card" style="margin-bottom: 2rem;">
            <h2 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: #374151;">
                Parroquia: {{ $stats['user_parish']->name }}
            </h2>
            @if($stats['user_parish']->address)
                <p style="color: #6b7280;">{{ $stats['user_parish']->address }}</p>
            @endif
        </div>
    @endif

    <!-- Estadísticas Principales -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <!-- Total Estudiantes -->
        <div class="card">
            <h3 style="font-size: 0.875rem; color: #6b7280; text-transform: uppercase; margin-bottom: 0.5rem;">
                Total Estudiantes
            </h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: #1e40af;">
                {{ number_format($stats['total_students']) }}
            </p>
            <p style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.5rem;">
                @if($stats['user_role'] === 'admin')
                    En todas las parroquias
                @else
                    En tu parroquia
                @endif
            </p>
        </div>

        <!-- Total Inscripciones Año Actual -->
        <div class="card">
            <h3 style="font-size: 0.875rem; color: #6b7280; text-transform: uppercase; margin-bottom: 0.5rem;">
                Inscripciones {{ $stats['current_school_year'] }}
            </h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: #059669;">
                {{ number_format($stats['total_enrollments']) }}
            </p>
            <p style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.5rem;">
                Año lectivo actual
            </p>
        </div>

        @if($stats['user_role'] === 'admin')
        <!-- Total Parroquias -->
        <div class="card">
            <h3 style="font-size: 0.875rem; color: #6b7280; text-transform: uppercase; margin-bottom: 0.5rem;">
                Total Parroquias
            </h3>
            <p style="font-size: 2.5rem; font-weight: 700; color: #7c3aed;">
                {{ number_format($stats['total_parishes']) }}
            </p>
            <p style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.5rem;">
                Parroquias activas
            </p>
        </div>
        @endif
    </div>

    <!-- Próximos Eventos Litúrgicos -->
    <div class="card">
        <h2 style="font-size: 1.25rem; color: #374151; margin-bottom: 1rem;">
            Próximos Eventos Litúrgicos
        </h2>
        
        @if(count($stats['upcoming_events']) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Evento</th>
                        <th>Tipo</th>
                        @if($stats['user_role'] === 'admin')
                            <th>Parroquia</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($stats['upcoming_events'] as $event)
                        <tr>
                            <td>{{ $event->event_date->format('d/m/Y') }}</td>
                            <td>{{ $event->event_name }}</td>
                            <td>
                                <span style="display: inline-block; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; background-color: 
                                    @switch($event->event_type)
                                        @case('mass') #dbeafe @break
                                        @case('sacrament') #ede9fe @break
                                        @case('celebration') #fee2e2 @break
                                        @case('meeting') #fef3c7 @break
                                        @case('retreat') #ccfbf1 @break
                                        @default #f3f4f6
                                    @endswitch
                                    color: #374151;">
                                    {{ ucfirst($event->event_type) }}
                                </span>
                            </td>
                            @if($stats['user_role'] === 'admin')
                                <td>{{ $event->parish?->name ?? 'N/A' }}</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #6b7280; text-align: center; padding: 2rem;">
                No hay próximos eventos litúrgicos programados.
            </p>
        @endif
    </div>

    <!-- Accesos Rápidos -->
    <div style="margin-top: 2rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario' || auth()->user()->role === 'catequista')
            <a href="{{ route('students.create') }}" class="btn btn-primary" style="text-align: center;">
                + Nuevo Estudiante
            </a>
        @endif
        
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'secretario')
            <a href="{{ route('enrollments.create') }}" class="btn btn-primary" style="text-align: center;">
                + Nueva Inscripción
            </a>
        @endif
        
        <a href="{{ route('liturgical-calendar.create') }}" class="btn btn-primary" style="text-align: center;">
            + Nuevo Evento Litúrgico
        </a>
    </div>
</div>
@endsection
