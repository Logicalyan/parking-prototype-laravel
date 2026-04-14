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
        Schema::create('parking_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 30)->unique();
            $table->string('vehicle_plate', 20);
            $table->enum('vehicle_type', ['motorcycle', 'car', 'truck'])->default('car');

            // Gate references
            $table->foreignId('gate_in_id')->constrained('gates');
            $table->unsignedBigInteger('gate_out_id')->nullable();
            $table->foreign('gate_out_id')->references('id')->on('gates');

            // Operator references
            $table->foreignId('operator_in_id')->constrained('users');
            $table->unsignedBigInteger('operator_out_id')->nullable();
            $table->foreign('operator_out_id')->references('id')->on('users');

            // Optional references
            $table->foreignId('tariff_id')->nullable()->constrained('tariffs')->nullOnDelete();
            $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->foreignId('parking_slot_id')->nullable()->constrained('parking_slots')->nullOnDelete();

            // Timing
            $table->dateTime('entry_time');
            $table->dateTime('exit_time')->nullable();
            $table->integer('duration_minutes')->nullable();

            // Payment
            $table->decimal('amount_due', 10, 2)->default(0);
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->enum('payment_status', ['unpaid', 'prepaid', 'paid', 'exempt'])->default('unpaid');
            $table->enum('session_status', ['active', 'completed', 'overstay', 'cancelled'])->default('active');

            // Prepaid window
            $table->dateTime('prepaid_at')->nullable();
            $table->dateTime('prepaid_expires_at')->nullable();

            // Ticket image (printed ticket)
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('vehicle_plate');
            $table->index('ticket_number');
            $table->index(['session_status', 'entry_time']);
            $table->index('entry_time');
        });

        // Add FK for current_session_id in parking_slots after parking_sessions exists
        Schema::table('parking_slots', function (Blueprint $table) {
            $table->foreign('current_session_id')->references('id')->on('parking_sessions')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_sessions');
    }
};
