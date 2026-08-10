<?php

namespace App\Http\Controllers;

use App\Contracts\NotifiesFamily;
use App\Http\Requests\MaintenancePayment\StoreMaintenancePaymentRequest;
use App\Models\Enrollment;
use App\Models\FinancialConcept;
use App\Models\MaintenancePayment;
use App\Models\Student;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class MaintenancePaymentController extends Controller
{
    public function __construct(private NotifiesFamily $familyNotifier) {}

    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = MaintenancePayment::query()
            ->with([
                'student:id,first_name,last_name,second_last_name',
                'enrollment:id,school_year,status',
                'parish:id,name',
            ])
            ->active()
            ->orderByDesc('payment_year')
            ->orderByDesc('payment_month');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_month')) {
            $query->where('payment_month', (int) $request->payment_month);
        }

        if ($request->filled('payment_year')) {
            $query->where('payment_year', (int) $request->payment_year);
        }

        $payments = $query->paginate(20)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($payments);
        }

        return Inertia::render('Finance/Maintenance/Index', [
            'payments' => $payments,
            'filters' => [
                'status' => $request->input('status'),
                'payment_month' => $request->input('payment_month'),
                'payment_year' => $request->input('payment_year', now()->year),
            ],
            'statuses' => MaintenancePayment::STATUSES,
            'defaultAmount' => (float) config('finance.maintenance_amount', 10),
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();
        $parishId = $user->role === 'admin' ? null : $user->parish_id;

        $students = Student::query()
            ->active()
            ->with(['enrollments' => fn ($q) => $q->where('is_active', true)->where('status', 'active')])
            ->when($parishId, fn ($q) => $q->where('parish_id', $parishId))
            ->orderBy('last_name')
            ->limit(200)
            ->get(['id', 'first_name', 'last_name', 'second_last_name', 'parish_id']);

        return Inertia::render('Finance/Maintenance/Create', [
            'students' => $students,
            'defaultAmount' => (float) config('finance.maintenance_amount', 10),
            'defaultMonth' => (int) now()->month,
            'defaultYear' => (int) now()->year,
            'paymentMethods' => MaintenancePayment::PAYMENT_METHODS,
        ]);
    }

    public function store(StoreMaintenancePaymentRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $student = Student::query()->findOrFail($data['student_id']);
        $enrollment = Enrollment::query()->findOrFail($data['enrollment_id']);

        $parishId = (int) ($data['parish_id'] ?? $student->parish_id);
        if ($user->role !== 'admin' && $user->parish_id !== $parishId) {
            abort(403);
        }

        if ($enrollment->student_id !== $student->id) {
            throw ValidationException::withMessages([
                'enrollment_id' => 'La inscripción no pertenece al estudiante.',
            ]);
        }

        $exists = MaintenancePayment::query()
            ->where('student_id', $student->id)
            ->where('payment_month', $data['payment_month'])
            ->where('payment_year', $data['payment_year'])
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'payment_month' => 'Ya existe un pago de mantenimiento para este mes y año.',
            ]);
        }

        $dueDay = (int) config('finance.maintenance_due_day', 5);
        $dueDate = $data['due_date'] ?? sprintf(
            '%04d-%02d-%02d',
            $data['payment_year'],
            $data['payment_month'],
            min($dueDay, 28)
        );

        $amount = (float) ($data['amount'] ?? config('finance.maintenance_amount', 10));
        $markPaid = (bool) ($data['mark_as_paid'] ?? false);

        $transactionId = null;
        if ($markPaid) {
            $concept = FinancialConcept::query()
                ->active()
                ->where('category', 'maintenance')
                ->forParish($parishId)
                ->orderByRaw('parish_id is null desc')
                ->first();

            if (! $concept) {
                throw ValidationException::withMessages([
                    'mark_as_paid' => 'No hay concepto de mantenimiento configurado.',
                ]);
            }

            $transaction = Transaction::query()->create([
                'parish_id' => $parishId,
                'concept_id' => $concept->id,
                'student_id' => $student->id,
                'enrollment_id' => $enrollment->id,
                'amount' => $amount,
                'type' => 'income',
                'payment_method' => $data['payment_method'] ?? 'cash',
                'description' => "Mantenimiento {$data['payment_month']}/{$data['payment_year']}",
                'receipt_number' => Transaction::nextReceiptNumber($parishId, 'INC'),
                'recorded_by' => $user->id,
                'recorded_at' => Carbon::now(),
                'transaction_date' => now()->toDateString(),
                'paid_date' => now()->toDateString(),
                'status' => 'paid',
                'is_active' => true,
            ]);
            $transactionId = $transaction->id;
        }

        $payment = MaintenancePayment::query()->create([
            'parish_id' => $parishId,
            'student_id' => $student->id,
            'enrollment_id' => $enrollment->id,
            'amount' => $amount,
            'payment_month' => $data['payment_month'],
            'payment_year' => $data['payment_year'],
            'due_date' => $dueDate,
            'paid_date' => $markPaid ? now()->toDateString() : null,
            'status' => $markPaid ? 'paid' : ($data['status'] ?? 'pending'),
            'payment_method' => $data['payment_method'] ?? null,
            'transaction_id' => $transactionId,
            'recorded_by' => $user->id,
            'is_active' => true,
        ]);

        if ($markPaid) {
            $this->familyNotifier->notify(
                $student->load('familyContacts'),
                'Mantenimiento pagado — SIGC',
                "Se registró el pago de mantenimiento de {$data['payment_month']}/{$data['payment_year']} por \${$amount}.",
                ['maintenance_payment_id' => $payment->id]
            );
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Pago de mantenimiento registrado.',
                'payment' => $payment->load(['student', 'enrollment']),
            ], 201);
        }

        return redirect()
            ->route('finance.maintenance.show', $payment)
            ->with('success', 'Pago de mantenimiento registrado.');
    }

    public function show(Request $request, MaintenancePayment $maintenance): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $maintenance->parish_id);

        $maintenance->load([
            'student',
            'enrollment.academicLevel',
            'transaction',
            'recorder:id,name,last_name',
            'parish:id,name',
        ]);

        if ($request->wantsJson()) {
            return response()->json($maintenance);
        }

        return Inertia::render('Finance/Maintenance/Show', [
            'payment' => $maintenance,
        ]);
    }

    public function destroy(Request $request, MaintenancePayment $maintenance): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $maintenance->parish_id);
        $maintenance->update(['is_active' => false, 'status' => 'cancelled']);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Pago de mantenimiento cancelado.']);
        }

        return redirect()
            ->route('finance.maintenance.index')
            ->with('success', 'Pago de mantenimiento cancelado.');
    }

    private function ensureParishAccess(Request $request, int $parishId): void
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $user->parish_id !== $parishId) {
            abort(403, 'No autorizado.');
        }
    }
}
