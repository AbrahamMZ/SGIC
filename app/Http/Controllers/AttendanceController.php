<?php

namespace App\Http\Controllers;

use App\Http\Requests\Attendance\BulkRegisterAttendanceRequest;
use App\Http\Requests\Attendance\JustifyAttendanceRequest;
use App\Http\Requests\Attendance\RegisterAttendanceRequest;
use App\Http\Requests\Attendance\UpdateAttendanceRequest;
use App\Models\Attendance;
use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use App\Services\RegisterAttendance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AttendanceController extends Controller
{
    public function __construct(private RegisterAttendance $registerAttendance) {}

    /**
     * List attendances with parish isolation.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = Attendance::query()
            ->with([
                'student:id,first_name,last_name,second_last_name,parish_id,qr_code',
                'event:id,event_name,event_type,event_date,parish_id',
                'recorder:id,name,last_name',
                'parish:id,name',
            ])
            ->active()
            ->latest('recorded_at');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        if ($request->filled('parish_id') && $user->role === 'admin') {
            $query->where('parish_id', $request->parish_id);
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('attendance_status')) {
            $query->where('attendance_status', $request->attendance_status);
        }

        if ($request->filled('date_from')) {
            $query->whereHas('event', fn ($q) => $q->whereDate('event_date', '>=', $request->date_from));
        }

        if ($request->filled('date_to')) {
            $query->whereHas('event', fn ($q) => $q->whereDate('event_date', '<=', $request->date_to));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('qr_code', 'like', "%{$search}%");
            });
        }

        $attendances = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($attendances);
        }

        $eventsQuery = LiturgicalCalendar::query()
            ->active()
            ->orderByDesc('event_date')
            ->limit(100);

        if ($user->role !== 'admin' && $user->parish_id) {
            $eventsQuery->where('parish_id', $user->parish_id);
        }

        return Inertia::render('Attendance/Index', [
            'attendances' => $attendances,
            'filters' => [
                'search' => $request->input('search', ''),
                'parish_id' => $request->input('parish_id', ''),
                'event_id' => $request->input('event_id', ''),
                'attendance_status' => $request->input('attendance_status', ''),
                'date_from' => $request->input('date_from', ''),
                'date_to' => $request->input('date_to', ''),
            ],
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : [],
            'events' => $eventsQuery->get(['id', 'event_name', 'event_date', 'parish_id']),
            'statuses' => Attendance::STATUSES,
        ]);
    }

    /**
     * QR scan page for catechists.
     */
    public function scan(Request $request): Response
    {
        $user = $request->user();

        $eventsQuery = LiturgicalCalendar::query()
            ->active()
            ->whereDate('event_date', Carbon::today())
            ->orderBy('start_time');

        if ($user->role !== 'admin' && $user->parish_id) {
            $eventsQuery->where('parish_id', $user->parish_id);
        }

        $events = $eventsQuery->get([
            'id',
            'event_name',
            'event_type',
            'event_date',
            'start_time',
            'end_time',
            'location',
            'gps_lat',
            'gps_lng',
            'gps_radius_meters',
            'parish_id',
            'max_attendance_points',
        ]);

        if ($events->isEmpty()) {
            $fallback = LiturgicalCalendar::query()
                ->active()
                ->orderByDesc('event_date')
                ->limit(20);

            if ($user->role !== 'admin' && $user->parish_id) {
                $fallback->where('parish_id', $user->parish_id);
            }

            $events = $fallback->get([
                'id',
                'event_name',
                'event_type',
                'event_date',
                'start_time',
                'end_time',
                'location',
                'gps_lat',
                'gps_lng',
                'gps_radius_meters',
                'parish_id',
                'max_attendance_points',
            ]);
        }

        return Inertia::render('Attendance/Scan', [
            'events' => $events,
            'statuses' => Attendance::STATUSES,
        ]);
    }

    /**
     * Register a single attendance (QR or manual).
     */
    public function register(RegisterAttendanceRequest $request): RedirectResponse|JsonResponse
    {
        $attendance = $this->registerAttendance->handle(
            $request->user(),
            $request->validated()
        );

        $attendance->load(['student', 'event']);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Asistencia registrada correctamente.',
                'attendance' => $attendance,
            ], 201);
        }

        return redirect()
            ->back()
            ->with('success', 'Asistencia registrada correctamente.');
    }

    /**
     * Bulk register attendances for multiple students.
     */
    public function bulk(BulkRegisterAttendanceRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $success = [];
        $failed = [];

        foreach ($data['student_ids'] as $studentId) {
            try {
                $attendance = $this->registerAttendance->handle($request->user(), [
                    'event_id' => $data['event_id'],
                    'student_id' => $studentId,
                    'attendance_status' => $data['attendance_status'] ?? 'present',
                    'gps_lat' => $data['gps_lat'] ?? null,
                    'gps_lng' => $data['gps_lng'] ?? null,
                    'device_id' => $data['device_id'] ?? null,
                    'skip_gps_validation' => (bool) ($data['skip_gps_validation'] ?? false),
                ]);
                $success[] = $attendance->id;
            } catch (ValidationException $e) {
                $failed[] = [
                    'student_id' => $studentId,
                    'errors' => $e->errors(),
                ];
            }
        }

        $message = count($success).' asistencias registradas'
            .(count($failed) > 0 ? ', '.count($failed).' con error.' : '.');

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'success_ids' => $success,
                'failed' => $failed,
            ], count($failed) === 0 ? 201 : 207);
        }

        return redirect()
            ->route('attendance.index')
            ->with(count($failed) === 0 ? 'success' : 'error', $message);
    }

    /**
     * Justify form.
     */
    public function justifyForm(Request $request, Attendance $attendance): Response
    {
        $this->ensureParishAccess($request, $attendance);

        $attendance->load([
            'student:id,first_name,last_name,second_last_name',
            'event:id,event_name,event_date,event_type',
        ]);

        return Inertia::render('Attendance/Justify', [
            'attendance' => $attendance,
        ]);
    }

    /**
     * Justify an absence.
     */
    public function justify(JustifyAttendanceRequest $request, Attendance $attendance): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $attendance);

        $path = null;
        if ($request->hasFile('justification_document')) {
            $path = $request->file('justification_document')
                ->store('justifications', 'local');
        }

        $attendance->update([
            'attendance_status' => 'justified',
            'justification_reason' => $request->validated('justification_reason'),
            'justification_document_path' => $path ?? $attendance->justification_document_path,
            'justified_by' => $request->user()->id,
            'justified_at' => Carbon::now(),
            'points_earned' => $attendance->max_points,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Ausencia justificada correctamente.',
                'attendance' => $attendance->fresh(['student', 'event']),
            ]);
        }

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Ausencia justificada correctamente.');
    }

    /**
     * Update attendance status / points.
     */
    public function update(UpdateAttendanceRequest $request, Attendance $attendance): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $attendance);

        $data = $request->validated();
        $attendance->update($data);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Asistencia actualizada correctamente.',
                'attendance' => $attendance->fresh(['student', 'event']),
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Asistencia actualizada correctamente.');
    }

    private function ensureParishAccess(Request $request, Attendance $attendance): void
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->parish_id !== $attendance->parish_id) {
            abort(403, 'No autorizado para acceder a esta asistencia.');
        }
    }
}
