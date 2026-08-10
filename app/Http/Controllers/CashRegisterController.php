<?php

namespace App\Http\Controllers;

use App\Http\Requests\CashRegister\CloseCashRegisterRequest;
use App\Http\Requests\CashRegister\StoreCashRegisterRequest;
use App\Models\CashRegister;
use App\Models\Parish;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CashRegisterController extends Controller
{
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = CashRegister::query()
            ->with(['user:id,name,last_name', 'parish:id,name', 'verifier:id,name,last_name'])
            ->active()
            ->orderByDesc('register_date');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        if ($request->filled('is_closed')) {
            $query->where('is_closed', $request->boolean('is_closed'));
        }

        $registers = $query->paginate(20)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($registers);
        }

        return Inertia::render('Finance/CashRegisters/Index', [
            'registers' => $registers,
            'filters' => [
                'is_closed' => $request->input('is_closed'),
            ],
            'maxVariance' => (float) config('finance.max_cash_variance', 50),
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Finance/CashRegisters/Create', [
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : [],
            'defaultParishId' => $user->parish_id,
            'defaultDate' => now()->toDateString(),
        ]);
    }

    public function store(StoreCashRegisterRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $parishId = (int) ($data['parish_id'] ?? $user->parish_id);

        if (! $parishId) {
            abort(422, 'La parroquia es obligatoria.');
        }

        $exists = CashRegister::query()
            ->where('parish_id', $parishId)
            ->whereDate('register_date', $data['register_date'])
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'register_date' => 'Ya existe una caja para esta fecha en la parroquia.',
            ]);
        }

        $opening = (float) $data['opening_balance'];

        $register = CashRegister::query()->create([
            'parish_id' => $parishId,
            'user_id' => $user->id,
            'register_date' => $data['register_date'],
            'opening_balance' => $opening,
            'expected_balance' => $opening,
            'notes' => $data['notes'] ?? null,
            'is_active' => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Caja abierta correctamente.',
                'register' => $register,
            ], 201);
        }

        return redirect()
            ->route('finance.cash-registers.show', $register)
            ->with('success', 'Caja abierta correctamente.');
    }

    public function show(Request $request, CashRegister $cash_register): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $cash_register->parish_id);

        $cash_register->load(['user:id,name,last_name', 'parish:id,name', 'verifier:id,name,last_name']);

        $dayTransactions = Transaction::query()
            ->with('concept:id,name')
            ->where('parish_id', $cash_register->parish_id)
            ->whereDate('transaction_date', $cash_register->register_date)
            ->active()
            ->orderBy('recorded_at')
            ->get();

        if ($request->wantsJson()) {
            return response()->json([
                'register' => $cash_register,
                'transactions' => $dayTransactions,
            ]);
        }

        return Inertia::render('Finance/CashRegisters/Show', [
            'register' => $cash_register,
            'dayTransactions' => $dayTransactions,
            'maxVariance' => (float) config('finance.max_cash_variance', 50),
        ]);
    }

    public function close(
        CloseCashRegisterRequest $request,
        CashRegister $cash_register
    ): RedirectResponse|JsonResponse {
        $this->ensureParishAccess($request, $cash_register->parish_id);

        if ($cash_register->is_closed) {
            throw ValidationException::withMessages([
                'actual_balance' => 'Esta caja ya está cerrada.',
            ]);
        }

        $data = $request->validated();

        $totals = Transaction::query()
            ->where('parish_id', $cash_register->parish_id)
            ->whereDate('transaction_date', $cash_register->register_date)
            ->where('status', 'paid')
            ->active()
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as income_total,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as expense_total,
                COUNT(*) as txn_count
            ")
            ->first();

        $cash_register->total_income = (float) ($totals->income_total ?? 0);
        $cash_register->total_expense = (float) ($totals->expense_total ?? 0);
        $cash_register->transaction_count = (int) ($totals->txn_count ?? 0);
        $cash_register->recalculateExpected();
        $cash_register->actual_balance = (float) $data['actual_balance'];
        $cash_register->recalculateDifference();

        $maxVariance = (float) config('finance.max_cash_variance', 50);
        if (abs((float) $cash_register->balance_difference) > $maxVariance
            && blank($data['variance_reason'] ?? null)
        ) {
            throw ValidationException::withMessages([
                'variance_reason' => "La diferencia supera \${$maxVariance}. Debe indicar el motivo.",
            ]);
        }

        $cash_register->variance_reason = $data['variance_reason'] ?? null;
        $cash_register->notes = $data['notes'] ?? $cash_register->notes;
        $cash_register->closing_balance = $cash_register->actual_balance;
        $cash_register->is_closed = true;
        $cash_register->closed_at = Carbon::now();
        $cash_register->save();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Caja cerrada correctamente.',
                'register' => $cash_register->fresh(),
            ]);
        }

        return redirect()
            ->route('finance.cash-registers.show', $cash_register)
            ->with('success', 'Caja cerrada correctamente.');
    }

    public function destroy(Request $request, CashRegister $cash_register): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $cash_register->parish_id);

        if ($cash_register->is_closed) {
            abort(422, 'No se puede desactivar una caja cerrada.');
        }

        $cash_register->update(['is_active' => false]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Caja desactivada.']);
        }

        return redirect()
            ->route('finance.cash-registers.index')
            ->with('success', 'Caja desactivada.');
    }

    private function ensureParishAccess(Request $request, int $parishId): void
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $user->parish_id !== $parishId) {
            abort(403, 'No autorizado.');
        }
    }
}
