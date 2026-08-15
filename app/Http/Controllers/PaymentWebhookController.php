<?php

namespace App\Http\Controllers;

use App\Contracts\EnrollmentPaymentGateway;
use App\Models\OnlinePaymentIntent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __construct(private EnrollmentPaymentGateway $gateway) {}

    /**
     * Fake payment provider webhook (HMAC, idempotent, no session auth).
     */
    public function fake(Request $request): JsonResponse
    {
        $raw = $request->getContent();
        $signature = $request->header('X-Fake-Signature');

        if (! $this->gateway->verifySignature($raw, $signature)) {
            abort(403, 'Firma de webhook inválida.');
        }

        $payload = $request->json()->all();
        $externalId = $payload['external_id'] ?? null;

        $intent = OnlinePaymentIntent::query()->where('external_id', $externalId)->first();

        if (! $intent) {
            abort(404, 'Intento de pago no encontrado.');
        }

        if (($payload['status'] ?? null) === 'paid') {
            $this->gateway->settlePaidIntent($intent, $payload);
        }

        return response()->json(['ok' => true]);
    }
}
