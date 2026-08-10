<?php

namespace App\Http\Controllers;

use App\Contracts\NotifiesFamily;
use App\Http\Requests\Transaction\StoreTransactionRequest;
use App\Http\Requests\Transaction\UpdateTransactionRequest;
use App\Models\FinancialConcept;
use App\Models\Parish;
use App\Models\Student;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class TransactionController extends Controller
{
    public function __construct(private NotifiesFamily $familyNotifier) {}

    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = Transaction::query()
            ->with([
                'concept:id,name,code,category',
                'student:id,first_name,last_name,second_last_name',
                'recorder:id,name,last_name',
                'parish:id,name',
            ])
            ->active()
            ->latest('transaction_date');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('receipt_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $transactions = $query->paginate(20)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($transactions);
        }

        return Inertia::render('Finance/Transactions/Index', [
            'transactions' => $transactions,
            'filters' => [
                'search' => $request->input('search'),
                'type' => $request->input('type'),
                'status' => $request->input('status'),
            ],
            'types' => Transaction::TYPES,
            'statuses' => Transaction::STATUSES,
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();
        $parishId = $user->role === 'admin' ? $request->integer('parish_id') ?: null : $user->parish_id;

        $concepts = FinancialConcept::query()
            ->active()
            ->when($parishId, fn ($q) => $q->forParish($parishId), fn ($q) => $q->whereNull('parish_id'))
            ->orderBy('sort_order')
            ->get(['id', 'name', 'code', 'type', 'category', 'default_amount', 'requires_student', 'parish_id']);

        $students = Student::query()
            ->active()
            ->when($parishId, fn ($q) => $q->where('parish_id', $parishId))
            ->orderBy('last_name')
            ->limit(200)
            ->get(['id', 'first_name', 'last_name', 'second_last_name', 'parish_id']);

        return Inertia::render('Finance/Transactions/Create', [
            'concepts' => $concepts,
            'students' => $students,
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : [],
            'defaultParishId' => $parishId,
            'paymentMethods' => Transaction::PAYMENT_METHODS,
            'types' => Transaction::TYPES,
            'statuses' => Transaction::STATUSES,
            'defaults' => [
                'inscription_amount' => (float) config('finance.inscription_amount'),
                'maintenance_amount' => (float) config('finance.maintenance_amount'),
            ],
        ]);
    }

    public function store(StoreTransactionRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $parishId = (int) ($data['parish_id'] ?? $user->parish_id);
        if (! $parishId) {
            abort(422, 'La parroquia es obligatoria.');
        }

        $concept = FinancialConcept::query()->findOrFail($data['concept_id']);
        if (! $concept->is_active) {
            return $this->fail($request, 'El concepto no está activo.');
        }

        if ($concept->requires_student && empty($data['student_id'])) {
            return $this->fail($request, 'Este concepto requiere un estudiante asociado.');
        }

        $typePrefix = $data['type'] === 'expense' ? 'EXP' : 'INC';
        $receiptNumber = $concept->requires_receipt
            ? Transaction::nextReceiptNumber($parishId, $typePrefix)
            : null;

        $transaction = Transaction::query()->create([
            ...$data,
            'parish_id' => $parishId,
            'type' => $data['type'] ?? $concept->type,
            'receipt_number' => $receiptNumber,
            'recorded_by' => $user->id,
            'recorded_at' => Carbon::now(),
            'paid_date' => $data['paid_date'] ?? (($data['status'] ?? 'paid') === 'paid' ? ($data['transaction_date'] ?? now()->toDateString()) : null),
            'status' => $data['status'] ?? 'paid',
            'balance_remaining' => $data['balance_remaining'] ?? 0,
            'is_active' => true,
        ]);

        if (! empty($data['student_id'])) {
            $student = Student::query()->with('familyContacts')->find($data['student_id']);
            if ($student) {
                $this->familyNotifier->notify(
                    $student,
                    'Pago registrado — SIGC',
                    "Se registró un pago de \${$transaction->amount} (recibo {$transaction->receipt_number}).",
                    ['transaction_id' => $transaction->id]
                );
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Transacción registrada correctamente.',
                'transaction' => $transaction->load(['concept', 'student', 'parish']),
            ], 201);
        }

        return redirect()
            ->route('finance.transactions.show', $transaction)
            ->with('success', 'Transacción registrada correctamente.');
    }

    public function show(Request $request, Transaction $transaction): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $transaction->parish_id);

        $transaction->load([
            'concept',
            'student',
            'enrollment.academicLevel',
            'recorder:id,name,last_name',
            'parish:id,name',
        ]);

        if ($request->wantsJson()) {
            return response()->json($transaction);
        }

        return Inertia::render('Finance/Transactions/Show', [
            'transaction' => $transaction,
        ]);
    }

    public function update(
        UpdateTransactionRequest $request,
        Transaction $transaction
    ): RedirectResponse|JsonResponse {
        $this->ensureParishAccess($request, $transaction->parish_id);
        $transaction->update($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Transacción actualizada correctamente.',
                'transaction' => $transaction->fresh(['concept', 'student']),
            ]);
        }

        return redirect()
            ->route('finance.transactions.show', $transaction)
            ->with('success', 'Transacción actualizada correctamente.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $transaction->parish_id);
        $transaction->update(['is_active' => false, 'status' => 'cancelled']);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Transacción cancelada correctamente.']);
        }

        return redirect()
            ->route('finance.transactions.index')
            ->with('success', 'Transacción cancelada correctamente.');
    }

    private function ensureParishAccess(Request $request, int $parishId): void
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $user->parish_id !== $parishId) {
            abort(403, 'No autorizado para acceder a esta transacción.');
        }
    }

    private function fail(Request $request, string $message): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return redirect()->back()->withInput()->with('error', $message);
    }
}
