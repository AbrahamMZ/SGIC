<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the dashboard based on user role.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();
        $role = $user->role;
        $parishId = $user->parish_id;

        $stats = [
            'total_students' => 0,
            'total_enrollments' => 0,
            'total_parishes' => null,
            'upcoming_events' => [],
            'user_parish' => null,
            'current_school_year' => $this->getCurrentSchoolYear(),
            'user_role' => $role,
        ];

        if ($role === 'admin') {
            $stats['total_students'] = Student::query()->active()->count();
            $stats['total_enrollments'] = Enrollment::query()
                ->where('school_year', $stats['current_school_year'])
                ->count();
            $stats['total_parishes'] = Parish::query()->where('is_active', true)->count();
            $stats['upcoming_events'] = LiturgicalCalendar::query()
                ->where('is_active', true)
                ->where('event_date', '>=', Carbon::today())
                ->orderBy('event_date')
                ->limit(5)
                ->get(['id', 'event_name', 'event_type', 'event_date', 'parish_id']);
        } elseif ($parishId) {
            $stats['total_students'] = Student::query()
                ->where('parish_id', $parishId)
                ->active()
                ->count();
            $stats['total_enrollments'] = Enrollment::query()
                ->where('parish_id', $parishId)
                ->where('school_year', $stats['current_school_year'])
                ->count();
            $stats['upcoming_events'] = LiturgicalCalendar::query()
                ->where('parish_id', $parishId)
                ->where('is_active', true)
                ->where('event_date', '>=', Carbon::today())
                ->orderBy('event_date')
                ->limit(5)
                ->get(['id', 'event_name', 'event_type', 'event_date', 'parish_id']);
        }

        if ($parishId) {
            $parish = Parish::query()->find($parishId);
            $stats['user_parish'] = $parish ? [
                'id' => $parish->id,
                'name' => $parish->name,
                'address' => $parish->address,
            ] : null;
        }

        if ($request->wantsJson()) {
            return response()->json([
                'user' => [
                    'name' => $user->full_name,
                    'email' => $user->email,
                    'role' => $role,
                    'parish' => $user->parish?->name,
                ],
                'stats' => $stats,
            ]);
        }

        return Inertia::render('Dashboard/Index', [
            'stats' => $stats,
        ]);
    }

    /**
     * Get current active school year.
     */
    private function getCurrentSchoolYear(): string
    {
        $currentYear = (int) date('Y');
        $month = (int) date('n');

        if ($month >= 8) {
            return "{$currentYear}-".($currentYear + 1);
        }

        return ($currentYear - 1)."-{$currentYear}";
    }
}
