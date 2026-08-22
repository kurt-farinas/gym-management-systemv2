<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BodyProgressLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'recorded_date',
        'weight_kg',
        'body_fat_percentage',
        'chest_cm',
        'waist_cm',
        'hips_cm',
        'arms_cm',
        'thighs_cm',
        'front_photo_path',
        'side_photo_path',
        'back_photo_path',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'recorded_date' => 'date',
            'weight_kg' => 'decimal:2',
            'body_fat_percentage' => 'decimal:2',
            'chest_cm' => 'decimal:2',
            'waist_cm' => 'decimal:2',
            'hips_cm' => 'decimal:2',
            'arms_cm' => 'decimal:2',
            'thighs_cm' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
