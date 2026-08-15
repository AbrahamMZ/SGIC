<?php

namespace App\Contracts;

use App\Models\Enrollment;
use App\Models\OnlinePaymentIntent;
use App\Models\User;

interface EnrollmentPaymentGateway
{
    /**
     * Create a checkout intent for an enrollment.
     */
    public function createIntent(Enrollment $enrollment, User $actor): OnlinePaymentIntent;

    /**
     * Verify a webhook HMAC signature against the raw payload.
     */
    public function verifySignature(string $payload, ?string $signature): bool;

    /**
     * Settle a paid intent (idempotent).
     *
     * @param  array<string, mixed>  $payload
     */
    public function settlePaidIntent(OnlinePaymentIntent $intent, array $payload): OnlinePaymentIntent;
}
