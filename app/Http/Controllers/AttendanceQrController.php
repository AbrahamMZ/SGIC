<?php

namespace App\Http\Controllers;

use App\Actions\IssueAttendanceQrTokenAction;
use App\Actions\RecordAttendanceFromQrAction;
use App\Http\Requests\Attendance\IssueAttendanceQrTokenRequest;
use App\Http\Requests\Attendance\RecordAttendanceFromQrRequest;
use App\Models\FamilyContact;
use App\Models\LiturgicalCalendar;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class AttendanceQrController extends Controller
{
    public function __construct(
        private IssueAttendanceQrTokenAction $issueToken,
        private RecordAttendanceFromQrAction $recordFromQr,
    ) {}

    public function myQr(Request $request): Response
    {
        $user = $request->user();

        $students = FamilyContact::query()
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->with(['student:id,first_name,last_name,second_last_name,parish_id,is_active'])
            ->get()
            ->pluck('student')
            ->filter()
            ->unique('id')
            ->values();

        return Inertia::render('Attendance/MyQr', [
            'students' => $students,
            'ttlMinutes' => 3,
        ]);
    }

    public function kiosk(Request $request): Response
    {
        $user = $request->user();

        $studentsQuery = Student::query()
            ->active()
            ->orderBy('last_name')
            ->orderBy('first_name');

        $eventsQuery = LiturgicalCalendar::query()
            ->active()
            ->whereDate('event_date', Carbon::today())
            ->orderBy('start_time');

        if ($user->role !== 'admin' && $user->parish_id) {
            $studentsQuery->where('parish_id', $user->parish_id);
            $eventsQuery->where('parish_id', $user->parish_id);
        }

        return Inertia::render('Attendance/Kiosk', [
            'students' => $studentsQuery->get(['id', 'first_name', 'last_name', 'second_last_name', 'parish_id']),
            'events' => $eventsQuery->get(['id', 'event_name', 'event_date', 'start_time']),
            'ttlMinutes' => 3,
        ]);
    }

    public function issue(IssueAttendanceQrTokenRequest $request): JsonResponse|RedirectResponse
    {
        $student = Student::query()->findOrFail($request->integer('student_id'));
        $issued = $this->issueToken->handle($request->user(), $student);

        $payload = [
            'message' => 'Código QR generado. Vigente por 3 minutos.',
            'token' => $issued['token'],
            'payload' => $issued['payload'],
            'expires_at' => $issued['expires_at'],
            'ttl_seconds' => $issued['ttl_seconds'],
            'student' => [
                'id' => $student->id,
                'first_name' => $student->first_name,
                'last_name' => $student->last_name,
                'second_last_name' => $student->second_last_name,
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json($payload);
        }

        return back()->with('success', $payload['message']);
    }

    public function record(RecordAttendanceFromQrRequest $request): JsonResponse|RedirectResponse
    {
        $attendance = $this->recordFromQr->handle($request->user(), $request->validated());
        $attendance->load(['student', 'event']);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Asistencia registrada correctamente.',
                'attendance' => $attendance,
            ], 201);
        }

        return back()->with('success', 'Asistencia registrada correctamente.');
    }
}
