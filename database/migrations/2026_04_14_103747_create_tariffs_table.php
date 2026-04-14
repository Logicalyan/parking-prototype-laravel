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
        Schema::create('tariffs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('vehicle_type', ['motorcycle', 'car', 'truck', 'all'])->default('all');
            $table->enum('duration_type', ['hourly', 'daily', 'both'])->default('hourly');
            $table->decimal('first_hour_rate', 10, 2)->default(0);   // rate for first hour
            $table->decimal('next_hour_rate', 10, 2)->default(0);    // rate for subsequent hours
            $table->decimal('daily_max_rate', 10, 2)->default(0);    // maximum cap per day
            $table->integer('grace_period_minutes')->default(15);    // free grace period
            $table->integer('prepaid_grace_minutes')->default(10);   // prepaid exit window
            $table->date('valid_from');
            $table->date('valid_until')->nullable();                  // null = no expiry
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['location_id', 'is_active', 'valid_from']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tariffs');
    }
};
