<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProduct\StoreStoreProductRequest;
use App\Http\Requests\StoreSale\StoreStoreSaleRequest;
use App\Models\FinancialConcept;
use App\Models\Parish;
use App\Models\StoreProduct;
use App\Models\StoreSale;
use App\Models\StoreSaleItem;
use App\Models\Student;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class StoreController extends Controller
{
    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $productsQuery = StoreProduct::query()
            ->with('parish:id,name')
            ->orderBy('product_name');

        $salesQuery = StoreSale::query()
            ->with([
                'cashier:id,name,last_name',
                'student:id,first_name,last_name',
                'parish:id,name',
            ])
            ->active()
            ->latest('sale_date');

        if ($user->role !== 'admin' && $user->parish_id) {
            $productsQuery->where('parish_id', $user->parish_id);
            $salesQuery->where('parish_id', $user->parish_id);
        }

        if ($request->boolean('active_only', true)) {
            $productsQuery->active();
        }

        $products = $productsQuery->paginate(15, ['*'], 'products_page')->withQueryString();
        $sales = $salesQuery->paginate(15, ['*'], 'sales_page')->withQueryString();

        if ($request->wantsJson()) {
            return response()->json([
                'products' => $products,
                'sales' => $sales,
            ]);
        }

        return Inertia::render('Finance/Store/Index', [
            'products' => $products,
            'sales' => $sales,
            'filters' => [
                'active_only' => $request->boolean('active_only', true),
            ],
            'categories' => StoreProduct::CATEGORIES,
        ]);
    }

    public function createProduct(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Finance/Store/CreateProduct', [
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : [],
            'defaultParishId' => $user->parish_id,
            'categories' => StoreProduct::CATEGORIES,
        ]);
    }

    public function storeProduct(StoreStoreProductRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $parishId = (int) ($data['parish_id'] ?? $user->parish_id);

        $product = StoreProduct::query()->create([
            ...$data,
            'parish_id' => $parishId,
            'stock_quantity' => $data['stock_quantity'] ?? 0,
            'is_active' => $data['is_active'] ?? true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Producto creado correctamente.',
                'product' => $product,
            ], 201);
        }

        return redirect()
            ->route('finance.store.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function destroyProduct(Request $request, StoreProduct $product): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $product->parish_id);
        $product->update(['is_active' => false]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Producto desactivado.']);
        }

        return redirect()
            ->route('finance.store.index')
            ->with('success', 'Producto desactivado.');
    }

    public function createSale(Request $request): Response
    {
        $user = $request->user();
        $parishId = $user->role === 'admin' ? $request->integer('parish_id') ?: $user->parish_id : $user->parish_id;

        $products = StoreProduct::query()
            ->active()
            ->when($parishId, fn ($q) => $q->where('parish_id', $parishId))
            ->where('stock_quantity', '>', 0)
            ->orderBy('product_name')
            ->get(['id', 'product_name', 'unit_price', 'cost_price', 'stock_quantity', 'category']);

        $students = Student::query()
            ->active()
            ->when($parishId, fn ($q) => $q->where('parish_id', $parishId))
            ->orderBy('last_name')
            ->limit(100)
            ->get(['id', 'first_name', 'last_name', 'second_last_name']);

        return Inertia::render('Finance/Store/CreateSale', [
            'products' => $products,
            'students' => $students,
            'paymentMethods' => StoreSale::PAYMENT_METHODS,
            'defaultParishId' => $parishId,
        ]);
    }

    public function storeSale(StoreStoreSaleRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $parishId = (int) ($data['parish_id'] ?? $user->parish_id);

        $sale = DB::transaction(function () use ($data, $user, $parishId) {
            $subtotal = 0.0;
            $lineItems = [];

            foreach ($data['items'] as $item) {
                $product = StoreProduct::query()
                    ->where('id', $item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($product->parish_id !== $parishId) {
                    throw ValidationException::withMessages([
                        'items' => 'El producto no pertenece a la parroquia.',
                    ]);
                }

                if ($product->stock_quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente para {$product->product_name}.",
                    ]);
                }

                $lineSubtotal = round((float) $product->unit_price * (int) $item['quantity'], 2);
                $subtotal += $lineSubtotal;
                $lineItems[] = [
                    'product' => $product,
                    'quantity' => (int) $item['quantity'],
                    'unit_price' => (float) $product->unit_price,
                    'subtotal' => $lineSubtotal,
                    'cost_price' => $product->cost_price,
                ];
            }

            $paymentReceived = (float) $data['payment_received'];
            if ($paymentReceived < $subtotal) {
                throw ValidationException::withMessages([
                    'payment_received' => 'El monto recibido es menor al total.',
                ]);
            }

            $concept = FinancialConcept::query()
                ->active()
                ->where('category', 'store')
                ->forParish($parishId)
                ->orderByRaw('parish_id is null desc')
                ->first();

            $transaction = null;
            if ($concept) {
                $transaction = Transaction::query()->create([
                    'parish_id' => $parishId,
                    'concept_id' => $concept->id,
                    'student_id' => $data['student_id'] ?? null,
                    'amount' => $subtotal,
                    'type' => 'income',
                    'payment_method' => $data['payment_method'],
                    'description' => 'Venta de cooperativa',
                    'receipt_number' => Transaction::nextReceiptNumber($parishId, 'INC'),
                    'recorded_by' => $user->id,
                    'recorded_at' => Carbon::now(),
                    'transaction_date' => now()->toDateString(),
                    'paid_date' => now()->toDateString(),
                    'status' => 'paid',
                    'is_active' => true,
                ]);
            }

            $sale = StoreSale::query()->create([
                'parish_id' => $parishId,
                'transaction_id' => $transaction?->id,
                'student_id' => $data['student_id'] ?? null,
                'sale_date' => now()->toDateString(),
                'sale_time' => now()->format('H:i:s'),
                'subtotal' => $subtotal,
                'tax_amount' => 0,
                'total_amount' => $subtotal,
                'payment_method' => $data['payment_method'],
                'payment_received' => $paymentReceived,
                'change_returned' => round($paymentReceived - $subtotal, 2),
                'cashier_id' => $user->id,
                'notes' => $data['notes'] ?? null,
                'is_active' => true,
            ]);

            foreach ($lineItems as $line) {
                StoreSaleItem::query()->create([
                    'sale_id' => $sale->id,
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->product_name,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'subtotal' => $line['subtotal'],
                    'cost_price' => $line['cost_price'],
                ]);

                $line['product']->decrement('stock_quantity', $line['quantity']);
            }

            return $sale->load('items');
        });

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Venta registrada correctamente.',
                'sale' => $sale,
            ], 201);
        }

        return redirect()
            ->route('finance.store.show-sale', $sale)
            ->with('success', 'Venta registrada correctamente.');
    }

    public function showSale(Request $request, StoreSale $sale): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $sale->parish_id);

        $sale->load([
            'items.product',
            'cashier:id,name,last_name',
            'student',
            'transaction',
            'parish:id,name',
        ]);

        if ($request->wantsJson()) {
            return response()->json($sale);
        }

        return Inertia::render('Finance/Store/ShowSale', [
            'sale' => $sale,
        ]);
    }

    private function ensureParishAccess(Request $request, int $parishId): void
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $user->parish_id !== $parishId) {
            abort(403, 'No autorizado.');
        }
    }
}
