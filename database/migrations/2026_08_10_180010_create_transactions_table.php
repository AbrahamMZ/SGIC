<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->foreignId('concept_id')->constrained('financial_concepts')->restrictOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->foreignId('enrollment_id')->nullable()->constrained('enrollments')->nullOnDelete();
            $table->decimal('amount', 10, 2);
            $table->enum('type', ['income', 'expense']);
            $table->enum('payment_method', ['cash', 'transfer', 'card', 'check', 'other'])->nullable();
            $table->string('payment_reference', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('receipt_number', 100)->nullable()->unique();
            $table->string('receipt_path', 500)->nullable();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('recorded_at')->useCurrent();
            $table->date('transaction_date');
            $table->date('due_date')->nullable();
            $table->date('paid_date')->nullable();
            $table->enum('status', ['pending', 'paid', 'partial', 'cancelled', 'refunded'])->default('paid');
            $table->decimal('balance_remaining', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['parish_id', 'transaction_date']);
            $table->index(['student_id', 'transaction_date']);
            $table->index(['type', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
