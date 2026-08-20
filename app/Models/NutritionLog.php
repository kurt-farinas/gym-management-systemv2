<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class NutritionLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'meal_id',
        'meal_name',
        'consumed_at',
        'calories',
        'protein_grams',
        'carbs_grams',
        'fat_grams',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'consumed_at' => 'datetime',
            'calories' => 'integer',
            'protein_grams' => 'decimal:2',
            'carbs_grams' => 'decimal:2',
            'fat_grams' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function meal(): BelongsTo
    {
        return $this->belongsTo(Meal::class);
    }
}
