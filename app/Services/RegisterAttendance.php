<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\LiturgicalCalendar;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class RegisterAttendance
{
    public const DEFAULT_GPS_RADIUS_METERS = 50;

    /**
     * Register attendance for a student at an event with optional GPS validation.
     *
     * @param  array{
     *     event_id: int,
     *     qr_code?: string|null,
     *     student_id?: int|null,
     *     attendance_status?: string,
     *     gps_lat?: float|string|null,
     *     gps_lng?: float|string|null,
     *     device_id?: string|null,
     *     skip_gps_validation?: bool,
     * }  $data
     */
    public function handle(User $recorder, array $data): Attendance
    {
        $event = LiturgicalCalendar::query()->findOrFail($data['event_id']);

        if (! $event->is_active) {
            throw ValidationException::withMessages([
                'event_id' => 'El evento no está activo.',
            ]);
        }

        if ($recorder->role !== 'admin' && $recorder->parish_id !== $event->parish_id) {
            throw ValidationException::withMessages([
                'event_id' => 'No autorizado para registrar asistencia en esta parroquia.',
            ]);
        }

        $student = $this->resolveStudent($data, $event);

        if ($recorder->role !== 'admin' && $recorder->parish_id !== $student->parish_id) {
            throw ValidationException::withMessages([
                'student_id' => 'El estudiante no pertenece a su parroquia.',
            ]);
        }

        if ($student->parish_id !== $event->parish_id) {
            throw ValidationException::withMessages([
                'student_id' => 'El estudiante no pertenece a la parroquia del evento.',
            ]);
        }

        $existing = Attendance::query()
            ->where('event_id', $event->id)
            ->where('student_id', $student->id)
            ->where('is_active', true)
            ->first();

        if ($existing) {
            throw ValidationException::withMessages([
                'student_id' => 'La asistencia de este estudiante para el evento ya está registrada.',
            ]);
        }

        $gpsLat = isset($data['gps_lat']) ? (float) $data['gps_lat'] : null;
        $gpsLng = isset($data['gps_lng']) ? (float) $data['gps_lng'] : null;
        $skipGps = (bool) ($data['skip_gps_validation'] ?? false);

        if (! $skipGps) {
            $this->assertWithinGpsRadius($event, $gpsLat, $gpsLng);
        }

        $status = $data['attendance_status'] ?? 'present';
        $maxPoints = (float) ($event->max_attendance_points ?? 10);
        $pointsEarned = in_array($status, ['present', 'late', 'justified', 'excused'], true)
            ? $maxPoints
            : 0.0;

        $enrollmentId = Enrollment::query()
            ->where('student_id', $student->id)
            ->where('parish_id', $student->parish_id)
            ->where('is_active', true)
            ->where('status', 'active')
            ->orderByDesc('enrollment_date')
            ->value('id');

        return Attendance::query()->create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'enrollment_id' => $enrollmentId,
            'parish_id' => $event->parish_id,
            'attendance_status' => $status,
            'check_in_time' => Carbon::now(),
            'points_earned' => $pointsEarned,
            'max_points' => $maxPoints,
            'recorded_by' => $recorder->id,
            'recorded_at' => Carbon::now(),
            'gps_lat' => $gpsLat,
            'gps_lng' => $gpsLng,
            'device_id' => $data['device_id'] ?? null,
            'is_verified' => ! $skipGps && $gpsLat !== null && $gpsLng !== null,
            'is_synced' => true,
            'is_active' => true,
        ]);
    }

    /**
     * @param  array{qr_code?: string|null, student_id?: int|null}  $data
     */
    private function resolveStudent(array $data, LiturgicalCalendar $event): Student
    {
        if (! empty($data['qr_code'])) {
            $student = Student::query()
                ->where('qr_code', $data['qr_code'])
                ->where('is_active', true)
                ->first();

            if (! $student) {
                throw ValidationException::withMessages([
                    'qr_code' => 'Código QR inválido o estudiante inactivo.',
                ]);
            }

            return $student;
        }

        if (! empty($data['student_id'])) {
            $student = Student::query()
                ->where('id', $data['student_id'])
                ->where('is_active', true)
                ->first();

            if (! $student) {
                throw ValidationException::withMessages([
                    'student_id' => 'Estudiante no encontrado o inactivo.',
                ]);
            }

            return $student;
        }

        throw ValidationException::withMessages([
            'qr_code' => 'Debe proporcionar un código QR o un estudiante.',
        ]);
    }

    private function assertWithinGpsRadius(LiturgicalCalendar $event, ?float $gpsLat, ?float $gpsLng): void
    {
        if ($event->gps_lat === null || $event->gps_lng === null) {
            return;
        }

        if ($gpsLat === null || $gpsLng === null) {
            throw ValidationException::withMessages([
                'gps_lat' => 'La geolocalización es obligatoria para este evento.',
            ]);
        }

        $radius = (int) ($event->gps_radius_meters ?: self::DEFAULT_GPS_RADIUS_METERS);
        $distance = $this->haversineMeters(
            (float) $event->gps_lat,
            (float) $event->gps_lng,
            $gpsLat,
            $gpsLng
        );

        if ($distance > $radius) {
            throw ValidationException::withMessages([
                'gps_lat' => "Fuera del radio permitido ({$radius} m). Distancia aproximada: ".round($distance).' m.',
            ]);
        }
    }

    /**
     * Distance in meters between two WGS84 coordinates (Haversine).
     */
    public function haversineMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $earthRadius * asin(min(1, sqrt($a)));
    }
}
