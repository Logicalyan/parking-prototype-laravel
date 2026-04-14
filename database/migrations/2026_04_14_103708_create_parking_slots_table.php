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
        Schema::create('parking_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zone_id')->constrained()->cascadeOnDelete();
            $table->string('slot_number', 20); // e.g. A-001, B-012
            $table->enum('vehicle_type', ['motorcycle', 'car', 'truck', 'all'])->default('all');
            $table->enum('status', ['available', 'occupied', 'reserved', 'maintenance'])->default('available');
            $table->unsignedBigInteger('current_session_id')->nullable(); // FK added after parking_sessions
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['zone_id', 'slot_number']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_slots');
    }
};
