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
        Schema::create('meal_plan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meal_plan_id')->constrained('meal_plans')->cascadeOnDelete();
            $table->foreignId('meal_id')->constrained('meals');
            $table->enum('day_of_week', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])->default('monday');
            $table->enum('meal_time', ['breakfast', 'lunch', 'dinner', 'snack_1', 'snack_2', 'pre_workout', 'post_workout'])->default('breakfast');
            $table->decimal('portion_multiplier', 4, 2)->default(1.00);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['meal_plan_id', 'day_of_week']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_plan_items');
    }
};
