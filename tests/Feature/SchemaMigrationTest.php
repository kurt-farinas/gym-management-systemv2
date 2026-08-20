<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

test('all required tables exist in database', function () {
    $expectedTables = [
        'users',
        'user_settings',
        'attendances',
        'membership_payments',
        'products',
        'sales',
        'sale_items',
        'expense_categories',
        'expenses',
        'equipment',
        'equipment_maintenance_logs',
        'facilities',
        'trainer_bookings',
        'exercises',
        'workout_plans',
        'workout_plan_exercises',
        'workout_logs',
        'workout_log_items',
        'meals',
        'meal_plans',
        'meal_plan_items',
        'nutrition_logs',
        'body_progress_logs',
        'chat_threads',
        'chat_messages',
        'audit_logs',
        'announcements',
        'feedbacks',
        'notifications',
    ];

    foreach ($expectedTables as $table) {
        expect(Schema::hasTable($table))->toBeTrue("Expected table [{$table}] to exist in the database.");
    }
});

test('users table has all unified columns including client and trainer fields', function () {
    $expectedColumns = [
        'id',
        'name',
        'email',
        'email_verified_at',
        'password',
        'role',
        'phone',
        'profile_photo_path',
        'status',
        'qr_code_token',
        'membership_type',
        'membership_status',
        'membership_expires_at',
        'assigned_trainer_id',
        'emergency_contact_name',
        'emergency_contact_phone',
        'health_conditions',
        'notes',
        'specialization',
        'bio',
        'remember_token',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    foreach ($expectedColumns as $column) {
        expect(Schema::hasColumn('users', $column))->toBeTrue("Expected column [{$column}] in users table.");
    }
});
