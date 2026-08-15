<?php

namespace App\Actions;

use App\Models\Attendance;
use App\Models\AttendanceQrToken;
use App\Models\Enrollment;
use App\Models\LiturgicalCalendar;
use App\Models\User;
use App\Services\RegisterAttendance;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class RecordAttendanceFromQrAction
{
    public function __construct(private RegisterAttendance $registerAttendance) {}

    /**
     * @param  array{
     *     token: string,
     *     event_id: int,
     *     attendance_status?: string,
     *     gps_lat?: float|string|null,
     *     gps_lng?: float|string|null,
     *     device_id?: string|null,
     * }  $data
     */
    public function handle(User $recorder, array $data): Attendance
    {
        if (! in_array($recorder->role, ['admin', 'secretario', 'catequista'], true)) {
            throw new HttpException(403, 'No autorizado para registrar asistencia.');
        }

        $plain = $this->normalizeToken($data['token']);
        $hash = hash('sha256', $plain);

        $qrToken = AttendanceQrToken::query()
            ->where('token_hash', $hash)
            ->first();

        if (! $qrToken) {
            throw ValidationException::withMessages([
                'token' => 'El código QR no es válido.',
            ]);
        }

        if ($qrToken->used_at !== null) {
            throw ValidationException::withMessages([
                'token' => 'Este código QR ya fue utilizado.',
            ]);
        }

        if ($qrToken->expires_at->lte(Carbon::now())) {
            throw ValidationException::withMessages([
                'token' => 'Este código QR ha expirado.',
            ]);
        }

        $qrToken->load('student');
        $student = $qrToken->student;

        if (! $student || ! $student->is_active) {
            throw ValidationException::withMessages([
                'token' => 'El estudiante del código QR no está activo.',
            ]);
        }

        if ($recorder->role !== 'admin' && $recorder->parish_id !== $student->parish_id) {
            throw new HttpException(403, 'No autorizado para registrar asistencia en esta parroquia.');
        }

        $enrollment = Enrollment::query()
            ->where('student_id', $student->id)
            ->where('parish_id', $student->parish_id)
            ->where('status', Enrollment::STATUS_ACTIVE)
            ->where('is_active', true)
            ->whereNotNull('group_id')
            ->orderByDesc('enrollment_date')
            ->first();

        if (! $enrollment) {
            throw ValidationException::withMessages([
                'token' => 'El estudiante no tiene inscripción activa asignada a un grupo.',
            ]);
        }

        $event = LiturgicalCalendar::query()->findOrFail($data['event_id']);
        $this->assertEventApplies($event, $enrollment, $recorder);

        $attendance = $this->registerAttendance->handle($recorder, [
            'event_id' => $event->id,
            'student_id' => $student->id,
            'attendance_status' => $data['attendance_status'] ?? 'present',
            'gps_lat' => $data['gps_lat'] ?? null,
            'gps_lng' => $data['gps_lng'] ?? null,
            'device_id' => $data['device_id'] ?? null,
            'skip_gps_validation' => ! isset($data['gps_lat'], $data['gps_lng']),
        ]);

        $qrToken->update(['used_at' => Carbon::now()]);

        return $attendance;
    }

    private function normalizeToken(string $token): string
    {
        $trimmed = trim($token);

        if (str_starts_with($trimmed, AttendanceQrToken::PAYLOAD_PREFIX)) {
            return substr($trimmed, strlen(AttendanceQrToken::PAYLOAD_PREFIX));
        }

        return $trimmed;
    }

    private function assertEventApplies(LiturgicalCalendar $event, Enrollment $enrollment, User $recorder): void
    {
        if (! $event->is_active) {
            throw ValidationException::withMessages([
                'event_id' => 'El evento no está activo.',
            ]);
        }

        if ($event->parish_id !== $enrollment->parish_id) {
            throw ValidationException::withMessages([
                'event_id' => 'El evento no pertenece a la parroquia del estudiante.',
            ]);
        }

        if ($recorder->role !== 'admin' && $recorder->parish_id !== $event->parish_id) {
            throw new HttpException(403, 'No autorizado para registrar asistencia en esta parroquia.');
        }

        $groupIds = $event->groups()->pluck('groups.id');
        $catechistIds = $event->catechists()->pluck('users.id');

        if ($groupIds->isEmpty() && $catechistIds->isEmpty()) {
            return;
        }

        if ($groupIds->contains($enrollment->group_id)) {
            return;
        }

        $groupCatechistIds = $enrollment->group()
            ? $enrollment->group->catechists()->pluck('user_id')
            : collect();

        if ($catechistIds->intersect($groupCatechistIds)->isNotEmpty()) {
            return;
        }

        throw ValidationException::withMessages([
            'event_id' => 'El evento no está asignado al grupo del estudiante.',
        ]);
    }
}
