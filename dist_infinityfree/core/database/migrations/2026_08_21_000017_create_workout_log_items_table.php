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
        Schema::create('workout_log_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workout_log_id')->constrained('workout_logs')->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained('exercises');
            $table->unsignedSmallInteger('set_number');
            $table->unsignedSmallInteger('reps_completed');
            $table->decimal('weight_kg', 8, 2)->nullable();
            $table->decimal('rpe', 3, 1)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['workout_log_id', 'exercise_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workout_log_items');
    }
};
