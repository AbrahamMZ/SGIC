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
        Schema::create('financial_concepts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parish_id')->nullable()->constrained('parishes')->cascadeOnDelete();
            $table->string('name');
            $table->string('code', 50);
            $table->enum('type', ['income', 'expense']);
            $table->string('category', 100)->nullable();
            $table->decimal('default_amount', 10, 2)->nullable();
            $table->boolean('requires_student')->default(false);
            $table->boolean('requires_receipt')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['parish_id', 'code']);
            $table->index(['type', 'is_active']);
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_concepts');
    }
};
