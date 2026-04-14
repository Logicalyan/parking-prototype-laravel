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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('member_code', 20)->unique();
            $table->string('vehicle_plate', 20);
            $table->enum('vehicle_type', ['motorcycle', 'car', 'truck'])->default('car');
            $table->string('vehicle_brand', 50)->nullable();
            $table->string('vehicle_color', 30)->nullable();
            $table->decimal('balance', 12, 2)->default(0); // prepaid balance
            $table->date('membership_expires')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('vehicle_plate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
