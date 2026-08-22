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
        Schema::create('meal_plans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('created_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_client_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_template')->default(false);
            $table->unsignedInteger('target_daily_calories')->nullable();
            $table->decimal('target_protein_grams', 8, 2)->nullable();
            $table->decimal('target_carbs_grams', 8, 2)->nullable();
            $table->decimal('target_fat_grams', 8, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('created_by_user_id');
            $table->index('assigned_client_id');
            $table->index('is_template');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_plans');
    }
};
