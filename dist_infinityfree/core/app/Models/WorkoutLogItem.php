<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutLogItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'workout_log_id',
        'exercise_id',
        'set_number',
        'reps_completed',
        'weight_kg',
        'rpe',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'set_number' => 'integer',
            'reps_completed' => 'integer',
            'weight_kg' => 'decimal:2',
            'rpe' => 'decimal:1',
        ];
    }

    public function workoutLog(): BelongsTo
    {
        return $this->belongsTo(WorkoutLog::class);
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}
