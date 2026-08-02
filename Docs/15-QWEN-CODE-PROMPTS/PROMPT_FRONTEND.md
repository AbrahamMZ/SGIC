## PROMPT\_FRONTEND.md \- PROMPTS PARA FRONTEND \- SISTEMA INTEGRAL DE GESTION CATEQUISTICA (SIGC)

## PROPÓSITO DEL DOCUMENTO

Este documento proporciona prompts específicos y plantillas para generar código frontend con Qwen Code o asistentes de IA similares. Cada prompt incluye contexto, requisitos, ejemplos de código esperado, y archivos de referencia. Sirve como guía para desarrolladores que usan IA para acelerar el desarrollo del frontend del sistema SIGC asegurando consistencia con la arquitectura, convenciones, y estándares del proyecto.

## ESTRUCTURA DE PROMPTS PARA FRONTEND

### Formato de Prompt Recomendado

\# ROL Y CONTEXTO

\[Describir el rol del asistente y contexto del proyecto\]

\# TAREA ESPECÍFICA

\[Describir exactamente qué código debe generarse\]

\# REQUISITOS TÉCNICOS

\[Listar requisitos técnicos específicos\]

\# CONVENCIONES A SEGUIR

\[Listar convenciones de código del proyecto SIGC\]

\# ARCHIVOS DE REFERENCIA

\[Listar documentos de referencia para consultar\]

\# EJEMPLO DE CÓDIGO ESPERADO

\[Proporcionar ejemplo de estructura esperada\]

\# CRITERIOS DE ACEPTACIÓN

\[Listar criterios para validar el código generado\]

## PROMPTS POR TIPO DE COMPONENTE

### Prompt para Generar Vista Blade

\# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel Blade \+ TailwindCSS especializado en el Sistema Integral de Gestión Catequística (SIGC). El sistema usa Laravel 11, Blade Templates, Livewire 3.x, TailwindCSS 3.x, y Alpine.js para interactividad.

\# TAREA ESPECÍFICA

Genera la vista Blade para \[ACCION\] del recurso \[NOMBRE\_RECURSO\] del módulo \[NOMBRE\_MÓDULO\].

\# REQUISITOS TÉCNICOS

\- Extender layout apropiado (layouts.app o layouts.guest)

\- Usar componentes Blade de Laravel 11

\- Implementar diseño responsivo mobile-first con TailwindCSS

\- Incluir validación de errores con @error directives

\- Incluir mensajes flash con session('success') y session('error')

\- Usar Alpine.js para interactividad ligera si es necesario

\- Incluir CSRF token en formularios

\- Implementar accesibilidad WCAG 2.1 nivel AA

\# CONVENCIONES A SEGUIR

\- Nombre de archivo en snake\_case (ej. index.blade.php, show.blade.php)

\- Ruta de vistas: resources/views/\[modulo\]/\[accion\].blade.php

\- Usar clases utilitarias de TailwindCSS

\- Colores institucionales: primary (\#2563eb), secondary (\#64748b), success (\#10b981), danger (\#ef4444)

\- Textos en español de México

\- Botones mínimo 44x44 píxeles para accesibilidad móvil

\- Contraste mínimo 4.5:1 para texto

\# ARCHIVOS DE REFERENCIA

\- docs/08-MODULES/\[MODULO\].md

\- resources/views/layouts/app.blade.php

\- resources/views/students/index.blade.php (ejemplo existente)

\- tailwind.config.js

\# EJEMPLO DE CÓDIGO ESPERADO

\`\`\`blade

@extends('layouts.app')

@section('title', 'Estudiantes')

@section('content')

\<div class="container mx-auto px-4 py-6"\>

    {{-- Header de página \--}}

    \<div class="flex justify-between items-center mb-6"\>

        \<div\>

            \<h1 class="text-2xl font-bold text-gray-900"\>Estudiantes\</h1\>

            \<p class="text-gray-600 mt-1"\>Gestión de catequizandos registrados\</p\>

        \</div\>

        @can('create', App\\Models\\Student::class)

            \<a href="{{ route('students.create') }}" 

               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors min-h-\[44px\]"\>

                \<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"\>

                    \<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/\>

                \</svg\>

                Nuevo Estudiante

            \</a\>

        @endcan

    \</div\>

    {{-- Mensajes Flash \--}}

    @if(session('success'))

        \<div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg" role="alert"\>

            \<div class="flex items-center"\>

                \<svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"\>

                    \<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/\>

                \</svg\>

                \<span class="text-green-800"\>{{ session('success') }}\</span\>

            \</div\>

        \</div\>

    @endif

    @if(session('error'))

        \<div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg" role="alert"\>

            \<div class="flex items-center"\>

                \<svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"\>

                    \<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/\>

                \</svg\>

                \<span class="text-red-800"\>{{ session('error') }}\</span\>

            \</div\>

        \</div\>

    @endif

    {{-- Filtros \--}}

    \<div class="bg-white rounded-lg shadow mb-6 p-4" x-data="{ open: false }"\>

        \<button @click="open \= \!open" 

                class="flex items-center text-gray-700 hover:text-gray-900 font-medium mb-4 min-h-\[44px\]"\>

            \<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"\>

                \<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/\>

            \</svg\>

            Filtros de Búsqueda

            \<svg class="w-4 h-4 ml-2 transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"\>

                \<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/\>

            \</svg\>

        \</button\>

        

        \<div x-show="open" x-transition class="grid grid-cols-1 md:grid-cols-3 gap-4"\>

            \<div\>

                \<label for="search" class="block text-sm font-medium text-gray-700 mb-1"\>Buscar\</label\>

                \<input type="text" id="search" name="search" 

                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 min-h-\[44px\]"

                       placeholder="Nombre o QR" value="{{ request('search') }}"\>

            \</div\>

            \<div\>

                \<label for="level" class="block text-sm font-medium text-gray-700 mb-1"\>Nivel\</label\>

                \<select id="level" name="level" 

                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 min-h-\[44px\]"\>

                    \<option value=""\>Todos\</option\>

                    @for($i \= 0; $i \<= 9; $i++)

                        \<option value="{{ $i }}" {{ request('level') \== $i ? 'selected' : '' }}\>Nivel {{ $i }}\</option\>

                    @endfor

                \</select\>

            \</div\>

            \<div\>

                \<label for="status" class="block text-sm font-medium text-gray-700 mb-1"\>Estado\</label\>

                \<select id="status" name="status" 

                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 min-h-\[44px\]"\>

                    \<option value=""\>Todos\</option\>

                    \<option value="active" {{ request('status') \== 'active' ? 'selected' : '' }}\>Activo\</option\>

                    \<option value="graduated" {{ request('status') \== 'graduated' ? 'selected' : '' }}\>Graduado\</option\>

                    \<option value="transferred" {{ request('status') \== 'transferred' ? 'selected' : '' }}\>Transferido\</option\>

                    \<option value="inactive" {{ request('status') \== 'inactive' ? 'selected' : '' }}\>Inactivo\</option\>

                \</select\>

            \</div\>

        \</div\>

    \</div\>

    {{-- Tabla de Estudiantes \--}}

    \<div class="bg-white rounded-lg shadow overflow-hidden"\>

        \<div class="overflow-x-auto"\>

            \<table class="min-w-full divide-y divide-gray-200"\>

                \<thead class="bg-gray-50"\>

                    \<tr\>

                        \<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"\>Estudiante\</th\>

                        \<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"\>Nivel\</th\>

                        \<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"\>Estado\</th\>

                        \<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"\>Contacto\</th\>

                        \<th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"\>Acciones\</th\>

                    \</tr\>

                \</thead\>

                \<tbody class="bg-white divide-y divide-gray-200"\>

                    @forelse($students as $student)

                        \<tr class="hover:bg-gray-50 transition-colors"\>

                            \<td class="px-6 py-4 whitespace-nowrap"\>

                                \<div class="flex items-center"\>

                                    @if($student-\>photo\_path)

                                        \<img class="h-10 w-10 rounded-full object-cover" src="{{ asset($student-\>photo\_path) }}" alt="{{ $student-\>full\_name }}"\>

                                    @else

                                        \<div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center"\>

                                            \<span class="text-blue-600 font-medium"\>{{ substr($student-\>first\_name, 0, 1\) }}\</span\>

                                        \</div\>

                                    @endif

                                    \<div class="ml-4"\>

                                        \<div class="text-sm font-medium text-gray-900"\>{{ $student-\>full\_name }}\</div\>

                                        \<div class="text-sm text-gray-500"\>{{ $student-\>birth\_date-\>format('d/m/Y') }} ({{ $student-\>age }} años)\</div\>

                                    \</div\>

                                \</div\>

                            \</td\>

                            \<td class="px-6 py-4 whitespace-nowrap"\>

                                \<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"\>

                                    Nivel {{ $student-\>current\_level }}

                                \</span\>

                            \</td\>

                            \<td class="px-6 py-4 whitespace-nowrap"\>

                                @php

                                    $statusColors \= \[

                                        'active' \=\> 'bg-green-100 text-green-800',

                                        'graduated' \=\> 'bg-blue-100 text-blue-800',

                                        'transferred' \=\> 'bg-yellow-100 text-yellow-800',

                                        'inactive' \=\> 'bg-gray-100 text-gray-800',

                                    \];

                                    $statusLabels \= \[

                                        'active' \=\> 'Activo',

                                        'graduated' \=\> 'Graduado',

                                        'transferred' \=\> 'Transferido',

                                        'inactive' \=\> 'Inactivo',

                                    \];

                                @endphp

                                \<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors\[$student-\>status\] }}"\>

                                    {{ $statusLabels\[$student-\>status\] }}

                                \</span\>

                            \</td\>

                            \<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"\>

                                @if($student-\>contacts-\>where('is\_primary', true)-\>first())

                                    \<div\>{{ $student-\>contacts-\>where('is\_primary', true)-\>first()-\>full\_name }}\</div\>

                                    \<div class="text-xs text-gray-400"\>{{ $student-\>contacts-\>where('is\_primary', true)-\>first()-\>phone }}\</div\>

                                @else

                                    \<span class="text-gray-400"\>Sin contacto\</span\>

                                @endif

                            \</td\>

                            \<td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"\>

                                \<div class="flex justify-end space-x-2"\>

                                    @can('view', $student)

                                        \<a href="{{ route('students.show', $student) }}" 

                                           class="text-blue-600 hover:text-blue-900 min-h-\[44px\] min-w-\[44px\] inline-flex items-center justify-center"

                                           title="Ver"\>

                                            \<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"\>

                                                \<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/\>

                                                \<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/\>

                                            \</svg\>

                                        \</a\>

                                    @endcan

                                    @can('update', $student)

                                        \<a href="{{ route('students.edit', $student) }}" 

                                           class="text-yellow-600 hover:text-yellow-900 min-h-\[44px\] min-w-\[44px\] inline-flex items-center justify-center"

                                           title="Editar"\>

                                            \<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"\>

                                                \<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/\>

                                            \</svg\>

                                        \</a\>

                                    @endcan

                                    @can('delete', $student)

                                        \<form action="{{ route('students.destroy', $student) }}" method="POST" 

                                              onsubmit="return confirm('¿Está seguro de eliminar este estudiante?')"

                                              class="inline"\>

                                            @csrf

                                            @method('DELETE')

                                            \<button type="submit" 

                                                    class="text-red-600 hover:text-red-900 min-h-\[44px\] min-w-\[44px\] inline-flex items-center justify-center"

                                                    title="Eliminar"\>

                                                \<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"\>

                                                    \<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/\>

                                                \</svg\>

                                            \</button\>

                                        \</form\>

                                    @endcan

                                \</div\>

                            \</td\>

                        \</tr\>

                    @empty

                        \<tr\>

                            \<td colspan="5" class="px-6 py-12 text-center text-gray-500"\>

                                \<svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"\>

                                    \<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/\>

                                \</svg\>

                                \<p class="mt-2"\>No hay estudiantes registrados\</p\>

                            \</td\>

                        \</tr\>

                    @endforelse

                \</tbody\>

            \</table\>

        \</div\>

        {{-- Paginación \--}}

        @if($students-\>hasPages())

            \<div class="px-6 py-4 border-t border-gray-200"\>

                {{ $students-\>links() }}

            \</div\>

        @endif

    \</div\>

\</div\>

@endsection

# CRITERIOS DE ACEPTACIÓN

- [ ] La vista extiende el layout correcto (app o guest)  
- [ ] El diseño es responsivo mobile-first  
- [ ] Los botones tienen tamaño mínimo 44x44 píxeles  
- [ ] El contraste de colores cumple WCAG 2.1 AA  
- [ ] Los mensajes flash están implementados  
- [ ] La validación de errores con @error está incluida  
- [ ] Los permisos con @can están implementados  
- [ ] La paginación está implementada  
- [ ] Los textos están en español de México  
- [ ] El código es accesible (ARIA labels cuando sea necesario)

\#\#\# Prompt para Generar Componente Livewire

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel Livewire 3.x especializado en el Sistema Integral de Gestión Catequística (SIGC). El sistema usa Livewire para componentes reactivos sin necesidad de escribir JavaScript complejo.

# TAREA ESPECÍFICA

Genera el componente Livewire para \[FUNCIONALIDAD\] del módulo \[NOMBRE\_MÓDULO\].

# REQUISITOS TÉCNICOS

- Extender Livewire\\Component  
- Implementar propiedades públicas para datos reactivos  
- Implementar métodos para acciones del usuario  
- Usar wire:model para binding de formularios  
- Usar wire:click para eventos  
- Implementar validación con $this-\>validate()  
- Usar eventos Livewire para comunicación entre componentes  
- Implementar pagination si es lista de datos

# CONVENCIONES A SEGUIR

- Nombre del componente en PascalCase (ej. StudentList, AttendanceScanner)  
- Namespace App\\Livewire\[Modulo\]  
- Vista en resources/views/livewire/\[modulo\]/\[componente\].blade.php  
- Usar $refresh para actualizar componente  
- Usar dispatch() para eventos  
- Seguir PSR-12 para estilo de código

# ARCHIVOS DE REFERENCIA

- docs/08-MODULES/\[MODULO\].md  
- app/Livewire/Students/StudentList.php (ejemplo existente)  
- resources/views/livewire/students/student-list.blade.php

# EJEMPLO DE CÓDIGO ESPERADO

\<?php

declare(strict\_types=1);

namespace App\\Livewire\\Students;

use App\\Models\\Student;

use Livewire\\Component;

use Livewire\\WithPagination;

use Livewire\\Attributes\\Rule;

use Livewire\\Attributes\\Computed;

class StudentList extends Component

{

    use WithPagination;

    \#\[Rule('nullable|string|max:100')\]

    public string $search \= '';

    \#\[Rule('nullable|integer|min:0|max:9')\]

    public ?int $level \= null;

    \#\[Rule('nullable|in:active,graduated,transferred,inactive')\]

    public ?string $status \= null;

    public bool $filtersOpen \= false;

    \#\[Computed\]

    public function students()

    {

        return Student::query()

            \-\>with(\['parish', 'contacts'\])

            \-\>when($this-\>search, fn($q) \=\> 

                $q-\>where('first\_name', 'like', "%{$this-\>search}%")

                  \-\>orWhere('last\_name', 'like', "%{$this-\>search}%")

                  \-\>orWhere('qr\_code', 'like', "%{$this-\>search}%")

            )

            \-\>when($this-\>level, fn($q) \=\> $q-\>where('current\_level', $this-\>level))

            \-\>when($this-\>status, fn($q) \=\> $q-\>where('status', $this-\>status))

            \-\>orderBy('last\_name')

            \-\>orderBy('first\_name')

            \-\>paginate(15);

    }

    public function updatingSearch(): void

    {

        $this-\>resetPage();

    }

    public function updatingLevel(): void

    {

        $this-\>resetPage();

    }

    public function updatingStatus(): void

    {

        $this-\>resetPage();

    }

    public function clearFilters(): void

    {

        $this-\>search \= '';

        $this-\>level \= null;

        $this-\>status \= null;

        $this-\>resetPage();

    }

    public function deleteStudent(int $studentId): void

    {

        $student \= Student::findOrFail($studentId);

        

        $this-\>authorize('delete', $student);

        

        $student-\>delete();

        

        $this-\>dispatch('student-deleted', $student-\>full\_name);

        

        $this-\>dispatch('notify', \[

            'type' \=\> 'success',

            'message' \=\> 'Estudiante eliminado exitosamente',

        \]);

    }

    public function render()

    {

        return view('livewire.students.student-list', \[

            'students' \=\> $this-\>students,

        \]);

    }

}

{{-- resources/views/livewire/students/student-list.blade.php \--}}

\<div\>

    \<div class="mb-4"\>

        \<button wire:click="$toggle(filtersOpen)" 

                class="flex items-center text-gray-700 hover:text-gray-900 font-medium"\>

            \<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"\>

                \<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/\>

            \</svg\>

            Filtros

        \</button\>

        @if($filtersOpen)

            \<div class="mt-4 p-4 bg-gray-50 rounded-lg" 

                 x-data 

                 x-show="$wire.filtersOpen"

                 x-transition\>

                \<div class="grid grid-cols-1 md:grid-cols-3 gap-4"\>

                    \<div\>

                        \<label class="block text-sm font-medium text-gray-700 mb-1"\>Buscar\</label\>

                        \<input type="text" wire:model.live.debounce.300ms="search"

                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"\>

                    \</div\>

                    \<div\>

                        \<label class="block text-sm font-medium text-gray-700 mb-1"\>Nivel\</label\>

                        \<select wire:model.live="level"

                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"\>

                            \<option value=""\>Todos\</option\>

                            @for($i \= 0; $i \<= 9; $i++)

                                \<option value="{{ $i }}"\>Nivel {{ $i }}\</option\>

                            @endfor

                        \</select\>

                    \</div\>

                    \<div\>

                        \<label class="block text-sm font-medium text-gray-700 mb-1"\>Estado\</label\>

                        \<select wire:model.live="status"

                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"\>

                            \<option value=""\>Todos\</option\>

                            \<option value="active"\>Activo\</option\>

                            \<option value="graduated"\>Graduado\</option\>

                            \<option value="transferred"\>Transferido\</option\>

                            \<option value="inactive"\>Inactivo\</option\>

                        \</select\>

                    \</div\>

                \</div\>

                \<button wire:click="clearFilters" 

                        class="mt-4 text-sm text-blue-600 hover:text-blue-800"\>

                    Limpiar filtros

                \</button\>

            \</div\>

        @endif

    \</div\>

    \<div class="bg-white rounded-lg shadow overflow-hidden"\>

        \<table class="min-w-full divide-y divide-gray-200"\>

            {{-- Tabla de estudiantes \--}}

        \</table\>

        \<div class="px-6 py-4 border-t border-gray-200"\>

            {{ $students-\>links() }}

        \</div\>

    \</div\>

\</div\>

# CRITERIOS DE ACEPTACIÓN

- [ ] El componente extiende Livewire\\Component correctamente  
- [ ] Las propiedades públicas tienen validación con Attributes\\Rule  
- [ ] Los métodos updating\* resetean la paginación cuando corresponde  
- [ ] La validación se ejecuta antes de acciones críticas  
- [ ] Los eventos Livewire se usan para comunicación  
- [ ] La vista usa wire:model y wire:click correctamente  
- [ ] El componente es responsivo  
- [ ] El código pasa PHPStan nivel 5 sin errores

\#\#\# Prompt para Generar Layout Principal

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel Blade \+ TailwindCSS especializado en layouts para el Sistema Integral de Gestión Catequística (SIGC).

# TAREA ESPECÍFICA

Genera el layout principal (app.blade.php) para el sistema SIGC.

# REQUISITOS TÉCNICOS

- Incluir HTML5 doctype con lang="es-MX"  
- Incluir meta tags para SEO y responsive  
- Incluir CSRF token para formularios  
- Incluir navegación lateral colapsable en móviles  
- Incluir barra superior con perfil de usuario y notificaciones  
- Incluir sección de contenido principal con @yield  
- Incluir scripts al final del body  
- Implementar modo oscuro (opcional)  
- Incluir Alpine.js para interactividad

# CONVENCIONES A SEGUIR

- Archivo: resources/views/layouts/app.blade.php  
- Usar CDN para Alpine.js y Livewire styles/scripts  
- Compilar assets con Vite (@vite)  
- Colores institucionales consistentes  
- Accesibilidad WCAG 2.1 AA  
- Mobile-first responsive

# ARCHIVOS DE REFERENCIA

- resources/views/layouts/app.blade.php (si existe)  
- resources/views/layouts/guest.blade.php  
- tailwind.config.js  
- package.json

# CRITERIOS DE ACEPTACIÓN

- [ ] El layout es responsivo mobile-first  
- [ ] La navegación es colapsable en móviles  
- [ ] Los scripts están al final del body  
- [ ] El CSRF token está incluido  
- [ ] La accesibilidad cumple WCAG 2.1 AA  
- [ ] Los assets se cargan con Vite  
- [ ] El diseño es consistente con la marca SIGC

\#\#\# Prompt para Generar Formulario con Validación

# ROL Y CONTEXTO

Eres un desarrollador experto en Laravel Blade \+ TailwindCSS especializado en formularios para el Sistema SIGC.

# TAREA ESPECÍFICA

Genera el formulario de \[ACCIÓN\] para el recurso \[NOMBRE\_RECURSO\] con validación en tiempo real.

# REQUISITOS TÉCNICOS

- Usar @csrf para token CSRF  
- Usar @method para métodos HTTP no-POST  
- Implementar validación con @error directives  
- Mostrar errores debajo de cada campo  
- Usar wire:model para validación en tiempo real (si es Livewire)  
- Incluir estados de loading en botón submit  
- Implementar confirmación para acciones destructivas

# CONVENCIONES A SEGUIR

- Labels arriba de los inputs  
- Mensajes de error en rojo con icono  
- Botones mínimo 44x44 píxeles  
- Required fields marcados con asterisco rojo  
- Ayuda contextual con texto pequeño debajo del campo

# ARCHIVOS DE REFERENCIA

- resources/views/students/create.blade.php (ejemplo)  
- resources/views/students/edit.blade.php  
- app/Http/Requests/\[MODULO\]/Store\[RECURSO\]Request.php

# CRITERIOS DE ACEPTACIÓN

- [ ] Todos los campos requeridos están marcados  
- [ ] Los errores se muestran debajo de cada campo  
- [ ] El botón submit tiene estado de loading  
- [ ] Hay confirmación para acciones destructivas  
- [ ] El formulario es accesible (labels asociados)  
- [ ] El diseño es responsivo

\#\# PROMPTS PARA COMPONENTES ESPECÍFICOS DE SIGC

\#\#\# Prompt para Generar Lector de QR

# ROL Y CONTEXTO

Eres un desarrollador experto en JavaScript \+ Alpine.js especializado en funcionalidad de escaneo de QR para el Sistema SIGC.

# TAREA ESPECÍFICA

Genera el componente de escaneo de QR para registro de asistencias.

# REQUISITOS TÉCNICOS

- Usar librería html5-qrcode para escaneo  
- Implementar con Alpine.js para reactividad  
- Funcionar offline mediante Service Worker  
- Validar QR contra base de datos local (IndexedDB)  
- Guardar en cola de sincronización si offline  
- Mostrar feedback visual y sonoro de escaneo exitoso

# CONVENCIONES A SEGUIR

- Componente Livewire o Alpine.js  
- Diseño mobile-first optimizado para cámaras  
- Feedback claro de estado (scanning, success, error)  
- Botones grandes para uso con guantes o dedos

# ARCHIVOS DE REFERENCIA

- docs/08-MODULES/MODULE\_ATTENDANCE.md  
- resources/views/livewire/attendance/qr-scanner.blade.php  
- public/js/html5-qrcode.min.js

# CRITERIOS DE ACEPTACIÓN

- [ ] El escaneo funciona en Chrome, Safari, Firefox móviles  
- [ ] El offline está implementado con IndexedDB  
- [ ] Hay feedback visual y sonoro  
- [ ] La sincronización funciona al recuperar conexión  
- [ ] El diseño es usable en capillas con poca luz

\#\#\# Prompt para Generar Dashboard con Gráficos

# ROL Y CONTEXTO

Eres un desarrollador experto en Chart.js \+ Alpine.js especializado en dashboards para el Sistema SIGC.

# TAREA ESPECÍFICA

Genera el dashboard principal con métricas clave y gráficos para \[ROL\] del sistema SIGC.

# REQUISITOS TÉCNICOS

- Usar Chart.js para gráficos  
- Implementar con Alpine.js para reactividad  
- Mostrar métricas clave (estudiantes, asistencias, cumplimiento, finanzas)  
- Gráficos responsivos que se adapten a móvil  
- Actualización automática cada 5 minutos  
- Exportar gráficos a PDF

# CONVENCIONES A SEGUIR

- Tarjetas de métricas con iconos  
- Gráficos con colores institucionales  
- Tooltips en español  
- Leyendas claras  
- Accesibilidad para lectores de pantalla

# ARCHIVOS DE REFERENCIA

- docs/08-MODULES/MODULE\_REPORTS.md  
- resources/views/reports/dashboard.blade.php  
- public/js/chart.js

# CRITERIOS DE ACEPTACIÓN

- [ ] Las métricas son correctas según rol  
- [ ] Los gráficos son responsivos  
- [ ] La actualización automática funciona  
- [ ] La exportación a PDF funciona  
- [ ] El diseño es accesible

\#\# CHECKLIST DE VALIDACIÓN DE FRONTEND GENERADO

Antes de aceptar código frontend generado por IA, verificar:

\#\#\# Validación Técnica

\- \[ \] El código sigue convenciones de nomenclatura de SIGC

\- \[ \] Los componentes Livewire están correctamente estructurados

\- \[ \] Las vistas Blade usan sintaxis correcta

\- \[ \] TailwindCSS está implementado correctamente

\- \[ \] Alpine.js está usado apropiadamente para interactividad

\#\#\# Validación de Responsividad

\- \[ \] El diseño es mobile-first

\- \[ \] Los breakpoints de Tailwind están usados correctamente

\- \[ \] El menú es colapsable en móviles

\- \[ \] Las tablas tienen scroll horizontal en móviles

\- \[ \] Los botones son usables en pantallas pequeñas

\#\#\# Validación de Accesibilidad

\- \[ \] Los botones tienen tamaño mínimo 44x44 píxeles

\- \[ \] El contraste de colores cumple WCAG 2.1 AA (4.5:1)

\- \[ \] Los labels están asociados a inputs

\- \[ \] Hay ARIA labels donde sea necesario

\- \[ \] La navegación es posible con teclado

\#\#\# Validación de Seguridad

\- \[ \] El CSRF token está incluido en formularios

\- \[ \] Los permisos están verificados con @can

\- \[ \] Los datos de usuario están escapados con {{ }}

\- \[ \] No hay JavaScript inline sin sanitizar

\- \[ \] Las URLs están validadas

\#\#\# Validación de Multi-Tenancy

\- \[ \] Los datos mostrados son solo de la parroquia del usuario

\- \[ \] No hay información cruzada entre parroquias

\- \[ \] Los filtros incluyen parish\_id automáticamente

\#\#\# Validación de Performance

\- \[ \] Las imágenes están optimizadas

\- \[ \] Los assets están compilados con Vite

\- \[ \] La paginación está implementada para listas largas

\- \[ \] El lazy loading está usado para imágenes

\- \[ \] No hay N+1 queries en componentes Livewire

\#\# HISTORIAL DE CAMBIOS

Versión 1.0.0 fecha 2026-08-01 autor Desarrollador Principal cambios Versión inicial de prompts para frontend de proyecto SIGC describiendo formato de prompts, prompts por tipo de componente (Vista Blade, Componente Livewire, Layout, Formulario), prompts para componentes específicos (Lector QR, Dashboard), y checklist de validación de código generado por IA para Laravel 11 con Blade, Livewire 3.x, TailwindCSS 3.x, y Alpine.js.  
