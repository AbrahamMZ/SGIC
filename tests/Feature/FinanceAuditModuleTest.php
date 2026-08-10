<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\CashRegister;
use App\Models\Enrollment;
use App\Models\FinancialConcept;
use App\Models\MaintenancePayment;
use App\Models\Parish;
use App\Models\Student;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceAuditModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_generates_unique_consecutive_receipt(): void
    {
        $parish = Parish::factory()->create();
        $tesorera = User::factory()->tesorera()->create(['parish_id' => $parish->id]);
        $concept = FinancialConcept::factory()->create([
            'parish_id' => null,
            'code' => 'INC_TEST',
            'type' => 'income',
            'requires_student' => false,
            'requires_receipt' => true,
        ]);

        $this->actingAs($tesorera)->post(route('finance.transactions.store'), [
            'parish_id' => $parish->id,
            'concept_id' => $concept->id,
            'amount' => 150,
            'type' => 'income',
            'payment_method' => 'cash',
            'transaction_date' => now()->toDateString(),
            'status' => 'paid',
        ])->assertRedirect();

        $this->actingAs($tesorera)->post(route('finance.transactions.store'), [
            'parish_id' => $parish->id,
            'concept_id' => $concept->id,
            'amount' => 150,
            'type' => 'income',
            'payment_method' => 'cash',
            'transaction_date' => now()->toDateString(),
            'status' => 'paid',
        ])->assertRedirect();

        $receipts = Transaction::query()
            ->where('parish_id', $parish->id)
            ->orderBy('id')
            ->pluck('receipt_number')
            ->all();

        $this->assertCount(2, $receipts);
        $this->assertNotSame($receipts[0], $receipts[1]);
        $this->assertMatchesRegularExpression('/^INC-\d{4}-00001$/', $receipts[0]);
        $this->assertMatchesRegularExpression('/^INC-\d{4}-00002$/', $receipts[1]);
    }

    public function test_cash_register_close_calculates_balance_difference(): void
    {
        $parish = Parish::factory()->create();
        $tesorera = User::factory()->tesorera()->create(['parish_id' => $parish->id]);
        $concept = FinancialConcept::factory()->create([
            'parish_id' => null,
            'type' => 'income',
            'requires_receipt' => true,
        ]);

        $register = CashRegister::factory()->create([
            'parish_id' => $parish->id,
            'user_id' => $tesorera->id,
            'register_date' => now()->toDateString(),
            'opening_balance' => 100,
            'expected_balance' => 100,
            'is_closed' => false,
        ]);

        Transaction::factory()->create([
            'parish_id' => $parish->id,
            'concept_id' => $concept->id,
            'amount' => 50,
            'type' => 'income',
            'status' => 'paid',
            'transaction_date' => now()->toDateString(),
            'recorded_by' => $tesorera->id,
            'receipt_number' => 'INC-'.now()->year.'-00001',
        ]);

        $this->actingAs($tesorera)->post(route('finance.cash-registers.close', $register), [
            'actual_balance' => 140,
            'variance_reason' => 'Faltante menor documentado',
        ])->assertRedirect();

        $register->refresh();

        $this->assertTrue($register->is_closed);
        $this->assertEquals(150.0, (float) $register->expected_balance);
        $this->assertEquals(140.0, (float) $register->actual_balance);
        $this->assertEquals(-10.0, (float) $register->balance_difference);
    }

    public function test_maintenance_payment_unique_per_student_month_year(): void
    {
        $parish = Parish::factory()->create();
        $tesorera = User::factory()->tesorera()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $enrollment = Enrollment::factory()->create([
            'student_id' => $student->id,
            'parish_id' => $parish->id,
        ]);

        FinancialConcept::factory()->maintenance()->create([
            'parish_id' => null,
            'code' => 'MNT001',
        ]);

        $payload = [
            'student_id' => $student->id,
            'enrollment_id' => $enrollment->id,
            'amount' => 10,
            'payment_month' => 8,
            'payment_year' => 2026,
            'mark_as_paid' => false,
        ];

        $this->actingAs($tesorera)->post(route('finance.maintenance.store'), $payload)
            ->assertRedirect();

        $this->actingAs($tesorera)
            ->from(route('finance.maintenance.create'))
            ->post(route('finance.maintenance.store'), $payload)
            ->assertRedirect()
            ->assertSessionHasErrors('payment_month');

        $this->assertSame(1, MaintenancePayment::query()->count());
    }

    public function test_creating_transaction_writes_audit_log_row(): void
    {
        $parish = Parish::factory()->create();
        $admin = User::factory()->admin()->create(['parish_id' => $parish->id]);
        $concept = FinancialConcept::factory()->create([
            'parish_id' => null,
            'type' => 'income',
            'requires_receipt' => true,
        ]);

        $this->actingAs($admin)->post(route('finance.transactions.store'), [
            'parish_id' => $parish->id,
            'concept_id' => $concept->id,
            'amount' => 75,
            'type' => 'income',
            'payment_method' => 'cash',
            'transaction_date' => now()->toDateString(),
            'status' => 'paid',
        ])->assertRedirect();

        $transaction = Transaction::query()->first();
        $this->assertNotNull($transaction);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'transaction_created',
            'table_name' => 'transactions',
            'record_id' => $transaction->id,
            'user_id' => $admin->id,
        ]);

        $this->assertSame(1, AuditLog::query()->where('action', 'transaction_created')->count());
    }

    public function test_catequista_cannot_access_finance_routes(): void
    {
        $parish = Parish::factory()->create();
        $catequista = User::factory()->catequista()->create(['parish_id' => $parish->id]);

        $this->actingAs($catequista)
            ->get(route('finance.transactions.index'))
            ->assertForbidden();
    }
}
