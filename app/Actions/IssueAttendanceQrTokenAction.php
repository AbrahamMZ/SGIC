<?php

namespace App\Actions;

use App\Models\AttendanceQrToken;
use App\Models\FamilyContact;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class IssueAttendanceQrTokenAction
{
    /**
     * @return array{token: string, payload: string, expires_at: string, ttl_seconds: int, student: Student, record: AttendanceQrToken}
     */
    public function handle(User $actor, Student $student): array
    {
        $this->assertCanIssue($actor, $student);

        $plain = Str::random(48);
        $expiresAt = Carbon::now()->addMinutes(AttendanceQrToken::TTL_MINUTES);

        $record = AttendanceQrToken::query()->create([
            'student_id' => $student->id,
            'parish_id' => $student->parish_id,
            'issued_by' => $actor->id,
            'token_hash' => hash('sha256', $plain),
            'expires_at' => $expiresAt,
        ]);

        return [
            'token' => $plain,
            'payload' => AttendanceQrToken::PAYLOAD_PREFIX.$plain,
            'expires_at' => $expiresAt->toIso8601String(),
            'ttl_seconds' => AttendanceQrToken::TTL_MINUTES * 60,
            'student' => $student,
            'record' => $record,
        ];
    }

    private function assertCanIssue(User $actor, Student $student): void
    {
        if (! $student->is_active) {
            throw ValidationException::withMessages([
                'student_id' => 'El estudiante no está activo.',
            ]);
        }

        if ($actor->role === 'padre') {
            $linked = FamilyContact::query()
                ->where('user_id', $actor->id)
                ->where('student_id', $student->id)
                ->where('is_active', true)
                ->exists();

            if (! $linked) {
                throw new HttpException(403, 'No autorizado para emitir QR de este estudiante.');
            }

            return;
        }

        if (! in_array($actor->role, ['admin', 'secretario', 'catequista'], true)) {
            throw new HttpException(403, 'No autorizado para emitir códigos QR de asistencia.');
        }

        if ($actor->role !== 'admin' && $actor->parish_id !== $student->parish_id) {
            throw new HttpException(403, 'No autorizado para esta parroquia.');
        }
    }
}
