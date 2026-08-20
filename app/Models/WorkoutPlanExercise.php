<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutPlanExercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'workout_plan_id',
        'exercise_id',
        'day_of_week',
        'order',
        'sets',
        'reps',
        'target_weight_kg',
        'rest_seconds',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'sets' => 'integer',
            'target_weight_kg' => 'decimal:2',
            'rest_seconds' => 'integer',
        ];
    }

    public function workoutPlan(): BelongsTo
    {
        return $this->belongsTo(WorkoutPlan::class);
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}
