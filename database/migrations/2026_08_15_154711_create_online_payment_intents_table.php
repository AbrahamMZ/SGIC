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
        Schema::create('online_payment_intents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->cascadeOnDelete();
            $table->foreignId('parish_id')->constrained('parishes')->cascadeOnDelete();
            $table->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->string('provider', 50)->default('fake');
            $table->string('external_id')->unique();
            $table->string('status', 30)->default('pending');
            $table->string('checkout_url', 500)->nullable();
            $table->decimal('amount', 10, 2);
            $table->json('request_payload')->nullable();
            $table->json('webhook_payload')->nullable();
            $table->timestamps();

            $table->index(['enrollment_id', 'status']);
            $table->index('provider');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('online_payment_intents');
    }
};
