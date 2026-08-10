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
        Schema::create('store_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->date('sale_date');
            $table->time('sale_time');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->enum('payment_method', ['cash', 'transfer', 'card', 'other'])->default('cash');
            $table->decimal('payment_received', 10, 2);
            $table->decimal('change_returned', 10, 2)->default(0);
            $table->foreignId('cashier_id')->constrained('users')->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->boolean('is_refunded')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['parish_id', 'sale_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_sales');
    }
};
