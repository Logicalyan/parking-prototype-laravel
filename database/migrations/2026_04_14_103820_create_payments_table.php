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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('parking_sessions')->cascadeOnDelete();
            $table->foreignId('operator_id')->constrained('users');
            $table->string('receipt_number', 30)->unique();
            $table->decimal('amount', 10, 2);
            $table->decimal('change_given', 10, 2)->default(0);
            $table->enum('payment_method', ['cash', 'qris', 'debit', 'member_balance', 'free'])->default('cash');
            $table->dateTime('paid_at');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['session_id']);
            $table->index(['paid_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
