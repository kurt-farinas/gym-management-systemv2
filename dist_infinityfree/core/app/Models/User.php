<?php

declare(strict_types=1);

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'profile_photo_path',
        'status',
        // Client specific
        'qr_code_token',
        'membership_type',
        'membership_status',
        'membership_expires_at',
        'assigned_trainer_id',
        'emergency_contact_name',
        'emergency_contact_phone',
        'health_conditions',
        'notes',
        // Trainer specific
        'specialization',
        'bio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'membership_expires_at' => 'date',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTrainer(): bool
    {
        return $this->role === 'trainer';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    public function settings(): HasOne
    {
        return $this->hasOne(UserSetting::class);
    }

    public function assignedTrainer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_trainer_id');
    }

    public function assignedClients(): HasMany
    {
        return $this->hasMany(User::class, 'assigned_trainer_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function membershipPayments(): HasMany
    {
        return $this->hasMany(MembershipPayment::class);
    }

    public function salesAsCustomer(): HasMany
    {
        return $this->hasMany(Sale::class, 'customer_user_id');
    }

    public function salesAsCashier(): HasMany
    {
        return $this->hasMany(Sale::class, 'cashier_user_id');
    }

    public function clientBookings(): HasMany
    {
        return $this->hasMany(TrainerBooking::class, 'client_user_id');
    }

    public function trainerBookings(): HasMany
    {
        return $this->hasMany(TrainerBooking::class, 'trainer_user_id');
    }

    public function createdWorkoutPlans(): HasMany
    {
        return $this->hasMany(WorkoutPlan::class, 'created_by_user_id');
    }

    public function assignedWorkoutPlans(): HasMany
    {
        return $this->hasMany(WorkoutPlan::class, 'assigned_client_id');
    }

    public function workoutLogs(): HasMany
    {
        return $this->hasMany(WorkoutLog::class);
    }

    public function createdMealPlans(): HasMany
    {
        return $this->hasMany(MealPlan::class, 'created_by_user_id');
    }

    public function assignedMealPlans(): HasMany
    {
        return $this->hasMany(MealPlan::class, 'assigned_client_id');
    }

    public function nutritionLogs(): HasMany
    {
        return $this->hasMany(NutritionLog::class);
    }

    public function bodyProgressLogs(): HasMany
    {
        return $this->hasMany(BodyProgressLog::class);
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
