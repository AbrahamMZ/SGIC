<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceQrController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CashRegisterController;
use App\Http\Controllers\CurriculumScheduleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EligibilityController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\EvaluationCategoryController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\FakePaymentController;
use App\Http\Controllers\FinancialConceptController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\LiturgicalCalendarController;
use App\Http\Controllers\MaintenancePaymentController;
use App\Http\Controllers\ParishController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\RecoveryProcessController;
use App\Http\Controllers\SacramentCertificateVerificationController;
use App\Http\Controllers\SacramentController;
use App\Http\Controllers\SchoolYearController;
use App\Http\Controllers\SpecialReviewProcessController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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

Route::get('/certificates/verify', SacramentCertificateVerificationController::class)
    ->name('certificates.verify');

Route::post('/webhooks/payments/fake', [PaymentWebhookController::class, 'fake'])
    ->name('webhooks.payments.fake');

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
    Route::middleware(['role:admin,secretario,tesorera'])->prefix('enrollments')->name('enrollments.')->group(function () {
        Route::get('/', [EnrollmentController::class, 'index'])->name('index');
        Route::get('/create', [EnrollmentController::class, 'create'])->name('create');
        Route::post('/', [EnrollmentController::class, 'store'])->name('store');
        Route::get('/{enrollment}', [EnrollmentController::class, 'show'])->name('show');
        Route::get('/{enrollment}/edit', [EnrollmentController::class, 'edit'])->name('edit');
        Route::put('/{enrollment}', [EnrollmentController::class, 'update'])->name('update');
        Route::delete('/{enrollment}', [EnrollmentController::class, 'destroy'])->name('destroy');
        Route::post('/{enrollment}/authorize-late', [EnrollmentController::class, 'authorizeLate'])
            ->name('authorize-late');

        Route::get('/api/current-school-year', [EnrollmentController::class, 'getCurrentSchoolYear'])
            ->name('api.current-school-year');
    });

    Route::middleware(['role:admin,tesorera'])->post('/enrollments/{enrollment}/pay/cash', [EnrollmentController::class, 'payCash'])
        ->name('enrollments.pay.cash');
    Route::middleware(['role:admin,secretario,tesorera'])->post('/enrollments/{enrollment}/pay/online', [FakePaymentController::class, 'start'])
        ->name('enrollments.pay.online');
    Route::middleware(['auth'])->get('/payments/fake/{intent}', [FakePaymentController::class, 'show'])
        ->name('payments.fake.show');
    Route::middleware(['auth'])->post('/payments/fake/{intent}/confirm', [FakePaymentController::class, 'confirm'])
        ->name('payments.fake.confirm');

    /*
    |------------------------------------------------------------------
    | Módulo de Años lectivos
    |------------------------------------------------------------------
    | Roles permitidos: admin, secretario
    */
    Route::middleware(['role:admin,secretario'])->prefix('school-years')->name('school-years.')->group(function () {
        Route::get('/', [SchoolYearController::class, 'index'])->name('index');
        Route::get('/create', [SchoolYearController::class, 'create'])->name('create');
        Route::post('/', [SchoolYearController::class, 'store'])->name('store');
        Route::get('/{school_year}', [SchoolYearController::class, 'show'])->name('show');
        Route::get('/{school_year}/edit', [SchoolYearController::class, 'edit'])->name('edit');
        Route::put('/{school_year}', [SchoolYearController::class, 'update'])->name('update');
        Route::post('/{school_year}/activate', [SchoolYearController::class, 'activate'])->name('activate');
        Route::delete('/{school_year}', [SchoolYearController::class, 'destroy'])->name('destroy');
    });

    Route::middleware(['role:admin,secretario,catequista'])->prefix('groups')->name('groups.')->group(function () {
        Route::get('/', [GroupController::class, 'index'])->name('index');
        Route::get('/create', [GroupController::class, 'create'])->name('create');
        Route::post('/', [GroupController::class, 'store'])->name('store');
        Route::get('/{group}', [GroupController::class, 'show'])->name('show');
        Route::get('/{group}/edit', [GroupController::class, 'edit'])->name('edit');
        Route::put('/{group}', [GroupController::class, 'update'])->name('update');
        Route::delete('/{group}', [GroupController::class, 'destroy'])->name('destroy');
        Route::post('/{group}/catechists', [GroupController::class, 'assignCatechist'])->name('catechists.store');
        Route::post('/{group}/students', [GroupController::class, 'assignStudent'])->name('students.store');
    });

    Route::middleware(['role:admin,secretario'])->prefix('curriculum-schedules')->name('curriculum-schedules.')->group(function () {
        Route::get('/', [CurriculumScheduleController::class, 'index'])->name('index');
        Route::get('/create', [CurriculumScheduleController::class, 'create'])->name('create');
        Route::post('/', [CurriculumScheduleController::class, 'store'])->name('store');
        Route::get('/{curriculum_schedule}', [CurriculumScheduleController::class, 'show'])->name('show');
        Route::delete('/{curriculum_schedule}', [CurriculumScheduleController::class, 'destroy'])->name('destroy');
        Route::post('/{curriculum_schedule}/materialize', [CurriculumScheduleController::class, 'materialize'])->name('materialize');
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
    | Recuperación (50–70%)
    |------------------------------------------------------------------
    | Roles: admin, secretario, catequista
    */
    Route::middleware(['role:admin,secretario,catequista'])->prefix('recovery')->name('recovery.')->group(function () {
        Route::get('/', [RecoveryProcessController::class, 'index'])->name('index');
        Route::get('/create', [RecoveryProcessController::class, 'create'])->name('create');
        Route::post('/', [RecoveryProcessController::class, 'store'])->name('store');
        Route::get('/{recovery}', [RecoveryProcessController::class, 'show'])->name('show');
        Route::post('/{recovery}/complete', [RecoveryProcessController::class, 'complete'])->name('complete');
    });

    /*
    |------------------------------------------------------------------
    | Revisión especial (70–90%) — decisión final: admin ≈ párroco
    |------------------------------------------------------------------
    */
    Route::middleware(['role:admin,secretario'])->prefix('special-review')->name('special-review.')->group(function () {
        Route::get('/', [SpecialReviewProcessController::class, 'index'])->name('index');
        Route::get('/create', [SpecialReviewProcessController::class, 'create'])->name('create');
        Route::post('/', [SpecialReviewProcessController::class, 'store'])->name('store');
        Route::get('/{special_review}', [SpecialReviewProcessController::class, 'show'])->name('show');
        Route::post('/{special_review}/decide', [SpecialReviewProcessController::class, 'decide'])->name('decide');
        Route::post('/{special_review}/approve', [SpecialReviewProcessController::class, 'approve'])
            ->name('approve')
            ->middleware(['role:admin']);
        Route::post('/{special_review}/deny', [SpecialReviewProcessController::class, 'deny'])
            ->name('deny')
            ->middleware(['role:admin']);
    });

    /*
    |------------------------------------------------------------------
    | Sacramentos + certificados PDF
    |------------------------------------------------------------------
    | Roles: admin, secretario (registro canónico)
    */
    Route::middleware(['role:admin,secretario'])->prefix('sacraments')->name('sacraments.')->group(function () {
        Route::get('/', [SacramentController::class, 'index'])->name('index');
        Route::get('/create', [SacramentController::class, 'create'])->name('create');
        Route::post('/', [SacramentController::class, 'store'])->name('store');
        Route::get('/{sacrament}', [SacramentController::class, 'show'])->name('show');
        Route::put('/{sacrament}', [SacramentController::class, 'update'])->name('update');
        Route::delete('/{sacrament}', [SacramentController::class, 'destroy'])->name('destroy');
        Route::post('/{sacrament}/certificate', [SacramentController::class, 'generatePdf'])->name('certificate.generate');
        Route::get('/{sacrament}/certificate/download', [SacramentController::class, 'downloadCertificate'])->name('certificate.download');
    });

    /*
    |------------------------------------------------------------------
    | Módulo de Asistencias (QR + GPS)
    |------------------------------------------------------------------
    | Roles permitidos: admin, secretario, catequista
    | Offline sync completo aplazado; attendance_sync_queue es stub.
    */
    Route::middleware(['role:padre'])->get('/attendance/my-qr', [AttendanceQrController::class, 'myQr'])
        ->name('attendance.my-qr');
    Route::middleware(['role:padre,admin,secretario,catequista'])->post('/attendance/qr/issue', [AttendanceQrController::class, 'issue'])
        ->name('attendance.qr.issue');

    Route::middleware(['role:admin,secretario,catequista'])->prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/scan', [AttendanceController::class, 'scan'])->name('scan');
        Route::get('/kiosk', [AttendanceQrController::class, 'kiosk'])->name('kiosk');
        Route::post('/register', [AttendanceController::class, 'register'])->name('register');
        Route::post('/qr/record', [AttendanceQrController::class, 'record'])->name('qr.record');
        Route::post('/bulk', [AttendanceController::class, 'bulk'])->name('bulk');
        Route::get('/{attendance}/justify', [AttendanceController::class, 'justifyForm'])->name('justify');
        Route::post('/{attendance}/justify', [AttendanceController::class, 'justify'])->name('justify.store');
        Route::put('/{attendance}', [AttendanceController::class, 'update'])->name('update');
    });

    /*
    |------------------------------------------------------------------
    | Finanzas MVP (tesorera + admin)
    |------------------------------------------------------------------
    | Padre: lectura de pagos de hijos aplazada (no hay vínculo user↔student).
    */
    Route::middleware(['role:admin,tesorera'])->prefix('finance')->name('finance.')->group(function () {
        Route::prefix('concepts')->name('concepts.')->group(function () {
            Route::get('/', [FinancialConceptController::class, 'index'])->name('index');
            Route::get('/create', [FinancialConceptController::class, 'create'])->name('create');
            Route::post('/', [FinancialConceptController::class, 'store'])->name('store');
            Route::get('/{concept}/edit', [FinancialConceptController::class, 'edit'])->name('edit');
            Route::put('/{concept}', [FinancialConceptController::class, 'update'])->name('update');
            Route::delete('/{concept}', [FinancialConceptController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('transactions')->name('transactions.')->group(function () {
            Route::get('/', [TransactionController::class, 'index'])->name('index');
            Route::get('/create', [TransactionController::class, 'create'])->name('create');
            Route::post('/', [TransactionController::class, 'store'])->name('store');
            Route::get('/{transaction}', [TransactionController::class, 'show'])->name('show');
            Route::put('/{transaction}', [TransactionController::class, 'update'])->name('update');
            Route::delete('/{transaction}', [TransactionController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('maintenance')->name('maintenance.')->group(function () {
            Route::get('/', [MaintenancePaymentController::class, 'index'])->name('index');
            Route::get('/create', [MaintenancePaymentController::class, 'create'])->name('create');
            Route::post('/', [MaintenancePaymentController::class, 'store'])->name('store');
            Route::get('/{maintenance}', [MaintenancePaymentController::class, 'show'])->name('show');
            Route::delete('/{maintenance}', [MaintenancePaymentController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('cash-registers')->name('cash-registers.')->group(function () {
            Route::get('/', [CashRegisterController::class, 'index'])->name('index');
            Route::get('/create', [CashRegisterController::class, 'create'])->name('create');
            Route::post('/', [CashRegisterController::class, 'store'])->name('store');
            Route::get('/{cash_register}', [CashRegisterController::class, 'show'])->name('show');
            Route::post('/{cash_register}/close', [CashRegisterController::class, 'close'])->name('close');
            Route::delete('/{cash_register}', [CashRegisterController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('store')->name('store.')->group(function () {
            Route::get('/', [StoreController::class, 'index'])->name('index');
            Route::get('/products/create', [StoreController::class, 'createProduct'])->name('products.create');
            Route::post('/products', [StoreController::class, 'storeProduct'])->name('products.store');
            Route::delete('/products/{product}', [StoreController::class, 'destroyProduct'])->name('products.destroy');
            Route::get('/sales/create', [StoreController::class, 'createSale'])->name('sales.create');
            Route::post('/sales', [StoreController::class, 'storeSale'])->name('sales.store');
            Route::get('/sales/{sale}', [StoreController::class, 'showSale'])->name('show-sale');
        });
    });

    /*
    |------------------------------------------------------------------
    | Módulo de Administración (Solo Admin)
    |------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return redirect()->route('dashboard');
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
