<?php

namespace App\Http\Controllers;

use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use App\Models\User;
use App\Http\Requests\LiturgicalCalendar\StoreLiturgicalCalendarRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LiturgicalCalendarController extends Controller
{
    /**
     * Display a listing of liturgical calendar events.
     *
     * @param Request $request
     * @return View|JsonResponse
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $query = LiturgicalCalendar::with(['parish', 'responsibleUser'])
            ->orderBy('event_date', 'asc');

        // Filtrar por parroquia según el rol del usuario
        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        // Filtros opcionales
        if ($request->filled('parish_id') && $user->role === 'admin') {
            $query->where('parish_id', $request->parish_id);
        }

        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('event_date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->where('event_date', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->where('event_date', '<=', $request->end_date);
        }

        if ($request->filled('responsible_user_id')) {
            $query->where('responsible_user_id', $request->responsible_user_id);
        }

        if ($request->boolean('is_recurring')) {
            $query->where('is_recurring', true);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Eventos próximos por defecto si no hay filtros de fecha
        if (!$request->filled('start_date') && !$request->filled('end_date')) {
            $query->upcoming();
        }

        $events = $query->paginate(20);

        // Datos para los filtros (solo admin ve todas las parroquias)
        if ($user->role === 'admin') {
            $parishes = Parish::where('is_active', true)->orderBy('name')->get();
        } else {
            $parishes = $user->parish_id 
                ? Parish::where('id', $user->parish_id)->where('is_active', true)->get()
                : collect();
        }

        if ($request->wantsJson()) {
            return response()->json($events);
        }

        return view('liturgical-calendar.index', compact('events', 'parishes'));
    }

    /**
     * Show the form for creating a new liturgical event.
     *
     * @param Request $request
     * @return View
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        
        // Parroquias (solo admin ve todas, otros solo la suya)
        if ($user->role === 'admin') {
            $parishes = Parish::where('is_active', true)->orderBy('name')->get();
        } else {
            $parishes = $user->parish_id 
                ? Parish::where('id', $user->parish_id)->where('is_active', true)->get()
                : collect();
        }
        
        // Usuarios activos para asignar como responsables
        $users = User::where('is_active', true)
            ->orderBy('last_name')
            ->orderBy('name')
            ->get();
        
        return view('liturgical-calendar.create', compact('parishes', 'users'));
    }

    /**
     * Store a newly created liturgical event in storage.
     *
     * @param StoreLiturgicalCalendarRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(StoreLiturgicalCalendarRequest $request)
    {
        try {
            $event = LiturgicalCalendar::create($request->only([
                'parish_id',
                'event_name',
                'event_type',
                'event_date',
                'start_time',
                'end_time',
                'location',
                'description',
                'responsible_user_id',
                'is_recurring',
                'recurrence_pattern',
                'is_active',
            ]));

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Evento litúrgico registrado exitosamente.',
                    'event' => $event->load(['parish', 'responsibleUser']),
                ], 201);
            }

            return redirect()
                ->route('liturgical-calendar.show', $event)
                ->with('success', 'Evento litúrgico registrado exitosamente.');

        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error al registrar el evento litúrgico.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', 'Error al registrar el evento litúrgico: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified liturgical event.
     *
     * @param LiturgicalCalendar $liturgicalCalendar
     * @return View|JsonResponse
     */
    public function show(LiturgicalCalendar $liturgicalCalendar)
    {
        $liturgicalCalendar->load(['parish', 'responsibleUser']);

        if (request()->wantsJson()) {
            return response()->json($liturgicalCalendar);
        }

        // Cargar parroquias y usuarios para posibles acciones
        $parishes = Parish::where('is_active', true)->orderBy('name')->get();
        $users = User::where('is_active', true)->orderBy('last_name')->orderBy('name')->get();

        return view('liturgical-calendar.show', compact('liturgicalCalendar', 'parishes', 'users'));
    }

    /**
     * Show the form for editing the specified liturgical event.
     *
     * @param Request $request
     * @param LiturgicalCalendar $liturgicalCalendar
     * @return View
     */
    public function edit(Request $request, LiturgicalCalendar $liturgicalCalendar): View
    {
        $user = $request->user();
        
        // Parroquias (solo admin ve todas, otros solo la suya)
        if ($user->role === 'admin') {
            $parishes = Parish::where('is_active', true)->orderBy('name')->get();
        } else {
            $parishes = $user->parish_id 
                ? Parish::where('id', $user->parish_id)->where('is_active', true)->get()
                : collect();
        }
        
        // Usuarios activos para asignar como responsables
        $users = User::where('is_active', true)
            ->orderBy('last_name')
            ->orderBy('name')
            ->get();
        
        return view('liturgical-calendar.edit', compact('liturgicalCalendar', 'parishes', 'users'));
    }

    /**
     * Update the specified liturgical event in storage.
     *
     * @param StoreLiturgicalCalendarRequest $request
     * @param LiturgicalCalendar $liturgicalCalendar
     * @return RedirectResponse|JsonResponse
     */
    public function update(StoreLiturgicalCalendarRequest $request, LiturgicalCalendar $liturgicalCalendar)
    {
        try {
            $liturgicalCalendar->update($request->only([
                'parish_id',
                'event_name',
                'event_type',
                'event_date',
                'start_time',
                'end_time',
                'location',
                'description',
                'responsible_user_id',
                'is_recurring',
                'recurrence_pattern',
                'is_active',
            ]));

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Evento litúrgico actualizado exitosamente.',
                    'event' => $liturgicalCalendar->fresh(['parish', 'responsibleUser']),
                ]);
            }

            return redirect()
                ->route('liturgical-calendar.show', $liturgicalCalendar)
                ->with('success', 'Evento litúrgico actualizado exitosamente.');

        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error al actualizar el evento litúrgico.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', 'Error al actualizar el evento litúrgico: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified liturgical event from storage.
     *
     * @param LiturgicalCalendar $liturgicalCalendar
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(LiturgicalCalendar $liturgicalCalendar)
    {
        try {
            // Soft delete: desactivar en lugar de eliminar
            $liturgicalCalendar->update(['is_active' => false]);

            if (request()->wantsJson()) {
                return response()->json([
                    'message' => 'Evento litúrgico desactivado exitosamente.',
                ]);
            }

            return redirect()
                ->route('liturgical-calendar.index')
                ->with('success', 'Evento litúrgico desactivado exitosamente.');

        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'message' => 'Error al desactivar el evento litúrgico.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al desactivar el evento litúrgico: ' . $e->getMessage());
        }
    }

    /**
     * Get events for a specific date range (API endpoint for calendars).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getEventsForCalendar(Request $request): JsonResponse
    {
        $startDate = $request->input('start', Carbon::now()->startOfMonth());
        $endDate = $request->input('end', Carbon::now()->endOfMonth());
        $parishId = $request->input('parish_id');

        $query = LiturgicalCalendar::with(['parish', 'responsibleUser'])
            ->whereBetween('event_date', [$startDate, $endDate])
            ->where('is_active', true);

        if ($parishId) {
            $query->where('parish_id', $parishId);
        }

        $events = $query->get()->map(function ($event) {
            return [
                'id' => $event->id,
                'title' => $event->event_name,
                'start' => $event->event_date->format('Y-m-d') . ($event->start_time ? ' ' . $event->start_time : ''),
                'end' => $event->event_date->format('Y-m-d') . ($event->end_time ? ' ' . $event->end_time : ''),
                'description' => $event->description,
                'location' => $event->location,
                'event_type' => $event->event_type,
                'parish_name' => $event->parish?->name,
                'responsible_user' => $event->responsibleUser?->full_name,
                'backgroundColor' => $this->getEventTypeColor($event->event_type),
            ];
        });

        return response()->json($events);
    }

    /**
     * Get color based on event type for calendar display.
     *
     * @param string $eventType
     * @return string
     */
    private function getEventTypeColor(string $eventType): string
    {
        $colors = [
            'mass' => '#3498db',
            'sacrament' => '#9b59b6',
            'celebration' => '#e74c3c',
            'meeting' => '#f39c12',
            'retreat' => '#1abc9c',
            'other' => '#95a5a6',
        ];

        return $colors[strtolower($eventType)] ?? '#95a5a6';
    }
}
