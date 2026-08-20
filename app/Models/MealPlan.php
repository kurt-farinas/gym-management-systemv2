<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MealPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'created_by_user_id',
        'assigned_client_id',
        'is_template',
        'target_daily_calories',
        'target_protein_grams',
        'target_carbs_grams',
        'target_fat_grams',
    ];

    protected function casts(): array
    {
        return [
            'is_template' => 'boolean',
            'target_daily_calories' => 'integer',
            'target_protein_grams' => 'decimal:2',
            'target_carbs_grams' => 'decimal:2',
            'target_fat_grams' => 'decimal:2',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function assignedClient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_client_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(MealPlanItem::class);
    }
}
