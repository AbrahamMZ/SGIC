<?php

namespace Database\Factories;

use App\Models\Enrollment;
use App\Models\OnlinePaymentIntent;
use App\Models\Parish;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<OnlinePaymentIntent>
 */
class OnlinePaymentIntentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'enrollment_id' => Enrollment::factory(),
            'parish_id' => Parish::factory(),
            'transaction_id' => null,
            'provider' => 'fake',
            'external_id' => (string) Str::uuid(),
            'status' => OnlinePaymentIntent::STATUS_PENDING,
            'checkout_url' => null,
            'amount' => 150,
            'request_payload' => [],
            'webhook_payload' => null,
        ];
    }
}
