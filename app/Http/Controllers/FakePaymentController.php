<?php

namespace App\Http\Controllers;

use App\Contracts\EnrollmentPaymentGateway;
use App\Http\Requests\Enrollment\PayEnrollmentOnlineRequest;
use App\Models\Enrollment;
use App\Models\OnlinePaymentIntent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class FakePaymentController extends Controller
{
    public function __construct(private EnrollmentPaymentGateway $gateway) {}

    /**
     * Start an online payment intent and redirect to the fake checkout.
     */
    public function start(PayEnrollmentOnlineRequest $request, Enrollment $enrollment): RedirectResponse|JsonResponse
    {
        $user = $request->user();

        if (! $user->hasPermission('payments.online.manage') && ! $user->hasPermission('enrollments.create')) {
            throw new HttpException(403, 'No autorizado para iniciar un pago en línea.');
        }

        if ($user->role !== 'admin' && $user->parish_id !== $enrollment->parish_id) {
            abort(403, 'No autorizado para esta parroquia.');
        }

        $intent = $this->gateway->createIntent($enrollment, $user);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Intento de pago creado.',
                'intent' => $intent,
                'checkout_url' => $intent->checkout_url,
            ], 201);
        }

        return redirect()->away($intent->checkout_url);
    }

    /**
     * Sandbox checkout page for the fake provider.
     */
    public function show(OnlinePaymentIntent $intent): Response
    {
        $intent->load(['enrollment.student', 'enrollment.academicLevel']);

        return Inertia::render('Payments/FakeCheckout', [
            'intent' => $intent,
        ]);
    }

    /**
     * Simulate a successful payment from the sandbox page.
     */
    public function confirm(Request $request, OnlinePaymentIntent $intent): RedirectResponse|JsonResponse
    {
        $payload = [
            'external_id' => $intent->external_id,
            'status' => 'paid',
            'provider' => 'fake',
        ];

        $intent = $this->gateway->settlePaidIntent($intent, $payload);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Pago simulado confirmado.',
                'intent' => $intent,
            ]);
        }

        return redirect()
            ->route('enrollments.show', $intent->enrollment_id)
            ->with('success', 'Pago simulado confirmado. La inscripción está activa.');
    }
}
