<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LiturgicalCalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParishController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EvaluationCategoryController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\EligibilityController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes - SIGC (Sistema de Gestión Parroquial)
|--------------------------------------------------------------------------
|
| Aquí es donde se registran las rutas para la aplicación. Estas rutas
| son cargadas por RouteServiceProvider en un grupo que contiene el
| middleware "web" y "auth".
|
*/

// Ruta de inicio
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

// Rutas de autenticación (requieren paquete laravel/ui o Breeze/Jetstream)
// Route::auth();

/*
|--------------------------------------------------------------------------
| Rutas Públicas (sin autenticación)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Rutas Protegidas (requieren autenticación)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // Dashboard - Accesible para todos los usuarios autenticados
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |------------------------------------------------------------------
    | Módulo de Estudiantes
    |------------------------------------------------------------------
    | Roles permitidos: admin, secretario, catequista
    */
    Route::middleware(['role:admin,secretario,catequista'])->prefix('students')->name('students.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/create', [StudentController::class, 'create'])->name('create');
        Route::post('/', [StudentController::class, 'store'])->name('store');
        Route::get('/{student}', [StudentController::class, 'show'])->name('show');
        Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('edit');
        Route::put('/{student}', [StudentController::class, 'update'])->name('update');
        Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');
        
        // Solo admin puede eliminar permanentemente
        Route::delete('/{student}/force', [StudentController::class, 'forceDelete'])
            ->name('force-delete')
            ->middleware(['role:admin']);
    });

    /*
    |------------------------------------------------------------------
    | Módulo de Inscripciones
    |------------------------------------------------------------------
    | Roles permitidos: admin, secretario
    */
    Route::middleware(['role:admin,secretario'])->prefix('enrollments')->name('enrollments.')->group(function () {
        Route::get('/', [EnrollmentController::class, 'index'])->name('index');
        Route::get('/create', [EnrollmentController::class, 'create'])->name('create');
        Route::post('/', [EnrollmentController::class, 'store'])->name('store');
        Route::get('/{enrollment}', [EnrollmentController::class, 'show'])->name('show');
        Route::get('/{enrollment}/edit', [EnrollmentController::class, 'edit'])->name('edit');
        Route::put('/{enrollment}', [EnrollmentController::class, 'update'])->name('update');
        Route::delete('/{enrollment}', [EnrollmentController::class, 'destroy'])->name('destroy');
        
        // API: Obtener año lectivo actual
        Route::get('/api/current-school-year', [EnrollmentController::class, 'getCurrentSchoolYear'])
            ->name('api.current-school-year');
    });

    /*
    |------------------------------------------------------------------
    | Módulo de Calendario Litúrgico
    |------------------------------------------------------------------
    | Roles permitidos: admin, secretario, catequista
    */
    Route::middleware(['role:admin,secretario,catequista'])->prefix('liturgical-calendar')->name('liturgical-calendar.')->group(function () {
        Route::get('/', [LiturgicalCalendarController::class, 'index'])->name('index');
        Route::get('/create', [LiturgicalCalendarController::class, 'create'])->name('create');
        Route::post('/', [LiturgicalCalendarController::class, 'store'])->name('store');
        Route::get('/{liturgicalCalendar}', [LiturgicalCalendarController::class, 'show'])->name('show');
        Route::get('/{liturgicalCalendar}/edit', [LiturgicalCalendarController::class, 'edit'])->name('edit');
        Route::put('/{liturgicalCalendar}', [LiturgicalCalendarController::class, 'update'])->name('update');
        Route::delete('/{liturgicalCalendar}', [LiturgicalCalendarController::class, 'destroy'])->name('destroy');
        
        // API: Eventos para calendario (FullCalendar, etc.)
        Route::get('/api/events', [LiturgicalCalendarController::class, 'getEventsForCalendar'])
            ->name('api.events');
    });

    /*
    |------------------------------------------------------------------
    | Módulo de Parroquias (Solo Admin)
    |------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('parishes')->name('parishes.')->group(function () {
        Route::get('/', [ParishController::class, 'index'])->name('index');
        Route::get('/create', [ParishController::class, 'create'])->name('create');
        Route::post('/', [ParishController::class, 'store'])->name('store');
        Route::get('/{parish}', [ParishController::class, 'show'])->name('show');
        Route::get('/{parish}/edit', [ParishController::class, 'edit'])->name('edit');
        Route::put('/{parish}', [ParishController::class, 'update'])->name('update');
        Route::delete('/{parish}', [ParishController::class, 'destroy'])->name('destroy');
        Route::delete('/{parish}/force', [ParishController::class, 'forceDelete'])
            ->name('force-delete');
    });

    /*
    |------------------------------------------------------------------
    | Módulo de Usuarios (Solo Admin)
    |------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::delete('/{user}/force', [UserController::class, 'forceDelete'])
            ->name('force-delete');
    });

    /*
    |------------------------------------------------------------------
    | Módulo de Categorías de Evaluación
    |------------------------------------------------------------------
    | Roles permitidos: admin, secretario
    */
    Route::middleware(['role:admin,secretario'])->prefix('evaluation-categories')->name('evaluation-categories.')->group(function () {
        Route::get('/', [EvaluationCategoryController::class, 'index'])->name('index');
        Route::get('/create', [EvaluationCategoryController::class, 'create'])->name('create');
        Route::post('/', [EvaluationCategoryController::class, 'store'])->name('store');
        Route::get('/{evaluation_category}/edit', [EvaluationCategoryController::class, 'edit'])->name('edit');
        Route::put('/{evaluation_category}', [EvaluationCategoryController::class, 'update'])->name('update');
        Route::delete('/{evaluation_category}', [EvaluationCategoryController::class, 'destroy'])->name('destroy');
    });

    /*
    |------------------------------------------------------------------
    | Módulo de Evaluaciones
    |------------------------------------------------------------------
    | Roles permitidos: admin, secretario, catequista
    */
    Route::middleware(['role:admin,secretario,catequista'])->prefix('evaluations')->name('evaluations.')->group(function () {
        Route::get('/', [EvaluationController::class, 'index'])->name('index');
        Route::get('/create', [EvaluationController::class, 'create'])->name('create');
        Route::post('/', [EvaluationController::class, 'store'])->name('store');
        Route::get('/{evaluation}', [EvaluationController::class, 'show'])->name('show');
        Route::get('/{evaluation}/edit', [EvaluationController::class, 'edit'])->name('edit');
        Route::put('/{evaluation}', [EvaluationController::class, 'update'])->name('update');
        Route::delete('/{evaluation}', [EvaluationController::class, 'destroy'])->name('destroy');
    });

    /*
    |------------------------------------------------------------------
    | Módulo de Elegibilidad Sacramental
    |------------------------------------------------------------------
    | Roles permitidos: admin, secretario (párroco ≈ admin)
    */
    Route::middleware(['role:admin,secretario'])->prefix('eligibility')->name('eligibility.')->group(function () {
        Route::get('/', [EligibilityController::class, 'index'])->name('index');
        Route::post('/recompute', [EligibilityController::class, 'recompute'])->name('recompute');
        Route::get('/{eligibility}', [EligibilityController::class, 'show'])->name('show');
    });

    /*
    |------------------------------------------------------------------
    | Módulo de Administración (Solo Admin)
    |------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');
    });
});

/*
|--------------------------------------------------------------------------
| API Routes (opcional, para integraciones externas)
|--------------------------------------------------------------------------
*/
Route::prefix('api')->middleware(['auth:sanctum'])->group(function () {
    // Students API
    Route::get('/students', [StudentController::class, 'index']);
    Route::post('/students', [StudentController::class, 'store']);
    Route::get('/students/{student}', [StudentController::class, 'show']);
    Route::put('/students/{student}', [StudentController::class, 'update']);
    Route::delete('/students/{student}', [StudentController::class, 'destroy']);

    // Enrollments API
    Route::get('/enrollments', [EnrollmentController::class, 'index']);
    Route::post('/enrollments', [EnrollmentController::class, 'store']);
    Route::get('/enrollments/{enrollment}', [EnrollmentController::class, 'show']);
    Route::put('/enrollments/{enrollment}', [EnrollmentController::class, 'update']);
    Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy']);

    // Liturgical Calendar API
    Route::get('/liturgical-calendar', [LiturgicalCalendarController::class, 'index']);
    Route::post('/liturgical-calendar', [LiturgicalCalendarController::class, 'store']);
    Route::get('/liturgical-calendar/{liturgicalCalendar}', [LiturgicalCalendarController::class, 'show']);
    Route::put('/liturgical-calendar/{liturgicalCalendar}', [LiturgicalCalendarController::class, 'update']);
    Route::delete('/liturgical-calendar/{liturgicalCalendar}', [LiturgicalCalendarController::class, 'destroy']);
});
