<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Enrollment;
use App\Models\LiturgicalCalendar;
use App\Models\Parish;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard based on user role.
     *
     * @param Request $request
     * @return View|JsonResponse
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = $request->user();
        $role = $user->role;
        $parishId = $user->parish_id;

        // Estadísticas básicas
        $stats = [];

        if ($role === 'admin') {
            // Admin ve todas las estadísticas globales
            $stats['total_students'] = Student::count();
            $stats['total_enrollments'] = Enrollment::where('school_year', $this->getCurrentSchoolYear())->count();
            $stats['total_parishes'] = Parish::where('is_active', true)->count();
            
            // Próximos eventos litúrgicos (globales)
            $stats['upcoming_events'] = LiturgicalCalendar::where('is_active', true)
                ->where('event_date', '>=', Carbon::today())
                ->orderBy('event_date', 'asc')
                ->limit(5)
                ->get(['id', 'event_name', 'event_type', 'event_date', 'parish_id']);
                
        } else {
            // Secretario y Catequista ven solo datos de su parroquia
            if ($parishId) {
                $stats['total_students'] = Student::where('parish_id', $parishId)->count();
                $stats['total_enrollments'] = Enrollment::where('parish_id', $parishId)
                    ->where('school_year', $this->getCurrentSchoolYear())
                    ->count();
                
                // Próximos eventos litúrgicos de su parroquia
                $stats['upcoming_events'] = LiturgicalCalendar::where('parish_id', $parishId)
                    ->where('is_active', true)
                    ->where('event_date', '>=', Carbon::today())
                    ->orderBy('event_date', 'asc')
                    ->limit(5)
                    ->get(['id', 'event_name', 'event_type', 'event_date', 'parish_id']);
            } else {
                // Si no tiene parroquia asignada, muestra ceros
                $stats['total_students'] = 0;
                $stats['total_enrollments'] = 0;
                $stats['upcoming_events'] = collect();
            }
        }

        // Agregar información de la parroquia del usuario si existe
        if ($parishId) {
            $stats['user_parish'] = Parish::find($parishId);
        }

        $stats['current_school_year'] = $this->getCurrentSchoolYear();
        $stats['user_role'] = $role;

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

        return view('dashboard', compact('stats', 'user'));
    }

    /**
     * Get current active school year.
     *
     * @return string
     */
    private function getCurrentSchoolYear(): string
    {
        $currentYear = date('Y');
        $month = (int)date('n');
        
        // Si estamos entre agosto y diciembre, el año lectivo es currentYear-(currentYear+1)
        // Si estamos entre enero y julio, el año lectivo es (currentYear-1)-currentYear
        if ($month >= 8) {
            return "{$currentYear}-" . ($currentYear + 1);
        } else {
            return ($currentYear - 1) . "-{$currentYear}";
        }
    }
}
