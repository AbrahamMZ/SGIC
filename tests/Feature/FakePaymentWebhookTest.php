<?php

namespace Tests\Feature;

use App\Models\AcademicLevel;
use App\Models\Enrollment;
use App\Models\FinancialConcept;
use App\Models\OnlinePaymentIntent;
use App\Models\Parish;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FakePaymentWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
    }

    public function test_invalid_webhook_signature_returns_403(): void
    {
        $intent = $this->pendingIntent();
        $payload = json_encode([
            'external_id' => $intent->external_id,
            'status' => 'paid',
        ], JSON_THROW_ON_ERROR);

        $this->call(
            'POST',
            route('webhooks.payments.fake'),
            [],
            [],
            [],
            [
                'HTTP_ACCEPT' => 'application/json',
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X_FAKE_SIGNATURE' => 'invalid',
            ],
            $payload
        )->assertForbidden();

        $this->assertSame(OnlinePaymentIntent::STATUS_PENDING, $intent->fresh()->status);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_duplicate_webhook_does_not_duplicate_charge(): void
    {
        $intent = $this->pendingIntent();
        $payload = json_encode([
            'external_id' => $intent->external_id,
            'status' => 'paid',
        ], JSON_THROW_ON_ERROR);
        $signature = hash_hmac('sha256', $payload, (string) config('payments.fake_secret'));

        $headers = [
            'HTTP_ACCEPT' => 'application/json',
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_FAKE_SIGNATURE' => $signature,
        ];

        $this->call('POST', route('webhooks.payments.fake'), [], [], [], $headers, $payload)
            ->assertOk();
        $this->call('POST', route('webhooks.payments.fake'), [], [], [], $headers, $payload)
            ->assertOk();

        $this->assertSame(1, Transaction::query()->count());
        $this->assertSame(OnlinePaymentIntent::STATUS_PAID, $intent->fresh()->status);
        $this->assertSame(Enrollment::STATUS_ACTIVE, $intent->enrollment->fresh()->status);
    }

    private function pendingIntent(): OnlinePaymentIntent
    {
        $parish = Parish::factory()->active()->create();
        $actor = User::factory()->tesorera()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $level = AcademicLevel::factory()->create(['parish_id' => $parish->id]);
        $year = SchoolYear::factory()->current()->openWindow()->create(['parish_id' => $parish->id]);
        $concept = FinancialConcept::factory()->inscription()->create(['parish_id' => null, 'code' => 'INS001']);

        $enrollment = Enrollment::factory()->create([
            'student_id' => $student->id,
            'academic_level_id' => $level->id,
            'parish_id' => $parish->id,
            'school_year_id' => $year->id,
            'school_year' => $year->name,
            'status' => Enrollment::STATUS_PENDING_PAYMENT,
        ]);

        return OnlinePaymentIntent::factory()->create([
            'enrollment_id' => $enrollment->id,
            'parish_id' => $parish->id,
            'amount' => 150,
            'request_payload' => [
                'actor_id' => $actor->id,
                'concept_id' => $concept->id,
            ],
        ]);
    }
}
