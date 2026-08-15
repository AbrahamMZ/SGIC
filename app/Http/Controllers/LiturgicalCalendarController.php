<?php

namespace App\Http\Controllers;

use App\Http\Requests\LiturgicalCalendar\StoreLiturgicalCalendarRequest;
use App\Models\Group;
use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class LiturgicalCalendarController extends Controller
{
    /**
     * Display a listing of liturgical calendar events.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = LiturgicalCalendar::with(['parish', 'responsibleUser'])
            ->orderBy('event_date', 'asc');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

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

        if ($request->has('is_active') && $request->input('is_active') !== '' && $request->input('is_active') !== null) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if (! $request->filled('start_date') && ! $request->filled('end_date')) {
            $query->upcoming();
        }

        $events = $query->paginate(20)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($events);
        }

        return Inertia::render('LiturgicalCalendar/Index', [
            'events' => $events,
            'parishes' => $this->parishesForUser($request),
            'eventTypes' => $this->eventTypes(),
            'filters' => [
                'parish_id' => $request->input('parish_id', ''),
                'event_type' => $request->input('event_type', ''),
                'start_date' => $request->input('start_date', ''),
                'end_date' => $request->input('end_date', ''),
                'is_active' => $request->input('is_active', ''),
            ],
        ]);
    }

    /**
     * Show the form for creating a new liturgical event.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('LiturgicalCalendar/Create', [
            'parishes' => $this->parishesForUser($request),
            'users' => $this->usersForSelect($request),
            'groups' => $this->groupsForSelect($request),
            'catechists' => $this->catechistsForSelect($request),
            'eventTypes' => $this->eventTypes(),
            'defaultParishId' => $request->user()->role === 'admin'
                ? null
                : $request->user()->parish_id,
        ]);
    }

    /**
     * Store a newly created liturgical event in storage.
     */
    public function store(StoreLiturgicalCalendarRequest $request): RedirectResponse|JsonResponse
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
                'gps_lat',
                'gps_lng',
                'gps_radius_meters',
                'is_mandatory',
                'max_attendance_points',
                'description',
                'responsible_user_id',
                'is_recurring',
                'recurrence_pattern',
                'is_active',
            ]));

            $event->groups()->sync($request->input('group_ids', []));
            $event->catechists()->sync($request->input('catechist_ids', []));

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
                ->with('error', 'Error al registrar el evento litúrgico: '.$e->getMessage());
        }
    }

    /**
     * Display the specified liturgical event.
     */
    public function show(Request $request, LiturgicalCalendar $liturgicalCalendar): Response|JsonResponse
    {
        $liturgicalCalendar->load(['parish', 'responsibleUser', 'groups:id,name', 'catechists:id,name,last_name']);

        if ($request->wantsJson()) {
            return response()->json($liturgicalCalendar);
        }

        return Inertia::render('LiturgicalCalendar/Show', [
            'event' => $liturgicalCalendar,
        ]);
    }

    /**
     * Show the form for editing the specified liturgical event.
     */
    public function edit(Request $request, LiturgicalCalendar $liturgicalCalendar): Response
    {
        $liturgicalCalendar->load(['groups:id,name', 'catechists:id,name,last_name']);

        return Inertia::render('LiturgicalCalendar/Edit', [
            'event' => $liturgicalCalendar,
            'parishes' => $this->parishesForUser($request),
            'users' => $this->usersForSelect($request),
            'groups' => $this->groupsForSelect($request),
            'catechists' => $this->catechistsForSelect($request),
            'eventTypes' => $this->eventTypes(),
        ]);
    }

    /**
     * Update the specified liturgical event in storage.
     */
    public function update(StoreLiturgicalCalendarRequest $request, LiturgicalCalendar $liturgicalCalendar): RedirectResponse|JsonResponse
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
                'gps_lat',
                'gps_lng',
                'gps_radius_meters',
                'is_mandatory',
                'max_attendance_points',
                'description',
                'responsible_user_id',
                'is_recurring',
                'recurrence_pattern',
                'is_active',
            ]));

            $liturgicalCalendar->groups()->sync($request->input('group_ids', []));
            $liturgicalCalendar->catechists()->sync($request->input('catechist_ids', []));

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
                ->with('error', 'Error al actualizar el evento litúrgico: '.$e->getMessage());
        }
    }

    /**
     * Deactivate the specified liturgical event.
     */
    public function destroy(Request $request, LiturgicalCalendar $liturgicalCalendar): RedirectResponse|JsonResponse
    {
        try {
            $liturgicalCalendar->update(['is_active' => false]);

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Evento litúrgico desactivado exitosamente.',
                ]);
            }

            return redirect()
                ->route('liturgical-calendar.index')
                ->with('success', 'Evento litúrgico desactivado exitosamente.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error al desactivar el evento litúrgico.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Error al desactivar el evento litúrgico: '.$e->getMessage());
        }
    }

    /**
     * Get events for a specific date range (API endpoint for calendars).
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
                'start' => $event->event_date->format('Y-m-d').($event->start_time ? ' '.$event->start_time : ''),
                'end' => $event->event_date->format('Y-m-d').($event->end_time ? ' '.$event->end_time : ''),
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
     * @return list<array{title: string, value: string}>
     */
    private function eventTypes(): array
    {
        return [
            ['title' => 'Clase', 'value' => 'class'],
            ['title' => 'Misa ordinaria', 'value' => 'mass_ordinary'],
            ['title' => 'Misa de precepto', 'value' => 'mass_precept'],
            ['title' => 'Misa de festividad', 'value' => 'mass_festivity'],
            ['title' => 'Hora santa', 'value' => 'holy_hour'],
            ['title' => 'Retiro', 'value' => 'retreat'],
            ['title' => 'Otro', 'value' => 'other'],
        ];
    }

    private function getEventTypeColor(string $eventType): string
    {
        $colors = [
            'class' => '#f39c12',
            'mass_ordinary' => '#3498db',
            'mass_precept' => '#2980b9',
            'mass_festivity' => '#e74c3c',
            'holy_hour' => '#9b59b6',
            'retreat' => '#1abc9c',
            'mass' => '#3498db',
            'other' => '#95a5a6',
        ];

        return $colors[strtolower($eventType)] ?? '#95a5a6';
    }

    /**
     * @return Collection<int, Parish>
     */
    private function parishesForUser(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return Parish::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        }

        return $user->parish_id
            ? Parish::where('id', $user->parish_id)->where('is_active', true)->get(['id', 'name'])
            : collect();
    }

    /**
     * @return Collection<int, User>
     */
    private function usersForSelect(Request $request)
    {
        $user = $request->user();
        $query = User::where('is_active', true)
            ->orderBy('last_name')
            ->orderBy('name');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where(function ($builder) use ($user): void {
                $builder->where('parish_id', $user->parish_id)
                    ->orWhere('role', 'admin');
            });
        }

        return $query->get(['id', 'name', 'last_name', 'role']);
    }

    /**
     * @return Collection<int, Group>
     */
    private function groupsForSelect(Request $request)
    {
        $user = $request->user();
        $query = Group::query()->active()->orderBy('name');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        return $query->get(['id', 'name', 'parish_id']);
    }

    /**
     * @return Collection<int, User>
     */
    private function catechistsForSelect(Request $request)
    {
        $user = $request->user();
        $query = User::query()
            ->where('is_active', true)
            ->where('role', 'catequista')
            ->orderBy('last_name')
            ->orderBy('name');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        return $query->get(['id', 'name', 'last_name']);
    }
}
