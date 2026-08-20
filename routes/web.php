<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\EquipmentController;
use App\Http\Controllers\Admin\ExportReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\ClientLogController;
use App\Http\Controllers\Api\FacilityController;
use App\Http\Controllers\Api\MealPlanController;
use App\Http\Controllers\Api\MembershipController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PosController;
use App\Http\Controllers\Api\TrainerBookingController;
use App\Http\Controllers\Api\WorkoutPlanController;
use App\Http\Controllers\Chat\ChatViewController;
use App\Http\Controllers\Client\ProgressController;
use App\Http\Controllers\Client\QrCodeController;
use App\Http\Controllers\Client\WorkoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Trainer\BookingController;
use App\Http\Controllers\Trainer\ClientController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    Route::get('pos', [App\Http\Controllers\Admin\PosController::class, 'index'])->name('pos.index');
    Route::get('pos/export-csv', [ExportReportController::class, 'exportSales'])->name('pos.export');
    Route::get('attendance', [App\Http\Controllers\Admin\AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('attendance/export-csv', [ExportReportController::class, 'exportAttendance'])->name('attendance.export');
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('analytics/export-csv', [ExportReportController::class, 'exportRevenue'])->name('analytics.export');
    Route::get('equipment', [EquipmentController::class, 'index'])->name('equipment.index');
});

// Trainer Routes
Route::middleware(['auth', 'role:trainer'])->prefix('trainer')->name('trainer.')->group(function () {
    Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    Route::patch('clients/{client}/notes', [ClientController::class, 'updateNotes'])->name('clients.notes');
    Route::get('workout-plans', [App\Http\Controllers\Trainer\WorkoutPlanController::class, 'index'])->name('workout-plans.index');
    Route::get('meal-plans', [App\Http\Controllers\Trainer\MealPlanController::class, 'index'])->name('meal-plans.index');
    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
});

// Client Routes
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('qr-pass', [QrCodeController::class, 'show'])->name('qr-pass');
    Route::get('workouts', [WorkoutController::class, 'index'])->name('workouts.index');
    Route::get('progress', [ProgressController::class, 'index'])->name('progress.index');
    Route::get('bookings', [App\Http\Controllers\Client\BookingController::class, 'index'])->name('bookings.index');
});

// Phase 3 Core Operations API Routes
Route::post('/api/attendance/scan', [AttendanceController::class, 'scan'])->name('api.attendance.scan');

Route::middleware(['auth'])->prefix('api/pos')->name('api.pos.')->group(function () {
    Route::post('sales', [PosController::class, 'storeSale'])->name('sales.store');
    Route::post('sales/{sale}/void', [PosController::class, 'voidSale'])->name('sales.void');
});

Route::middleware(['auth', 'role:admin'])->prefix('api/memberships')->name('api.memberships.')->group(function () {
    Route::post('{client}/renew', [MembershipController::class, 'renew'])->name('renew');
});

// Phase 4 Equipment, Facilities & Analytics API Routes
Route::middleware(['auth'])->prefix('api/equipment')->name('api.equipment.')->group(function () {
    Route::get('/', [App\Http\Controllers\Api\EquipmentController::class, 'index'])->name('index');
    Route::post('/', [App\Http\Controllers\Api\EquipmentController::class, 'store'])->name('store');
    Route::get('/{equipment}', [App\Http\Controllers\Api\EquipmentController::class, 'show'])->name('show');
    Route::put('/{equipment}', [App\Http\Controllers\Api\EquipmentController::class, 'update'])->name('update');
    Route::delete('/{equipment}', [App\Http\Controllers\Api\EquipmentController::class, 'destroy'])->name('destroy');
    Route::post('/{equipment}/maintenance', [App\Http\Controllers\Api\EquipmentController::class, 'storeMaintenance'])->name('maintenance.store');
});

Route::middleware(['auth'])->prefix('api/facilities')->name('api.facilities.')->group(function () {
    Route::get('/', [FacilityController::class, 'index'])->name('index');
    Route::post('/', [FacilityController::class, 'store'])->name('store');
    Route::get('/{facility}', [FacilityController::class, 'show'])->name('show');
    Route::put('/{facility}', [FacilityController::class, 'update'])->name('update');
    Route::delete('/{facility}', [FacilityController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('api/analytics')->name('api.analytics.')->group(function () {
    Route::get('revenue', [App\Http\Controllers\Api\AnalyticsController::class, 'revenue'])->name('revenue');
    Route::get('attendance', [App\Http\Controllers\Api\AnalyticsController::class, 'attendance'])->name('attendance');
    Route::get('maintenance', [App\Http\Controllers\Api\AnalyticsController::class, 'maintenance'])->name('maintenance');
});

// Phase 5 Fitness Subsystems API Routes
Route::middleware(['auth'])->prefix('api/workout-plans')->name('api.workout-plans.')->group(function () {
    Route::get('/', [WorkoutPlanController::class, 'index'])->name('index');
    Route::post('/', [WorkoutPlanController::class, 'store'])->name('store');
    Route::get('/{workoutPlan}', [WorkoutPlanController::class, 'show'])->name('show');
    Route::put('/{workoutPlan}', [WorkoutPlanController::class, 'update'])->name('update');
    Route::delete('/{workoutPlan}', [WorkoutPlanController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('api/meal-plans')->name('api.meal-plans.')->group(function () {
    Route::get('/', [MealPlanController::class, 'index'])->name('index');
    Route::post('/', [MealPlanController::class, 'store'])->name('store');
    Route::get('/{mealPlan}', [MealPlanController::class, 'show'])->name('show');
    Route::put('/{mealPlan}', [MealPlanController::class, 'update'])->name('update');
    Route::delete('/{mealPlan}', [MealPlanController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('api/trainer-bookings')->name('api.trainer-bookings.')->group(function () {
    Route::post('/', [TrainerBookingController::class, 'store'])->name('store');
});

Route::middleware(['auth'])->get('/api/trainers/{trainer}/availability', [TrainerBookingController::class, 'availability'])->name('api.trainers.availability');

Route::middleware(['auth'])->prefix('api/logs')->name('api.logs.')->group(function () {
    Route::post('workouts', [ClientLogController::class, 'storeWorkoutLog'])->name('workouts');
    Route::post('nutrition', [ClientLogController::class, 'storeNutritionLog'])->name('nutrition');
    Route::post('body-progress', [ClientLogController::class, 'storeBodyProgressLog'])->name('body-progress');
});

Route::middleware(['auth'])->get('/api/clients/{client}/logs', [ClientLogController::class, 'getClientLogs'])->name('api.clients.logs');

// Phase 6 Real-Time & Communications
Route::middleware('auth')->get('/chat', [ChatViewController::class, 'index'])->name('chat.index');
Route::middleware('auth')->get('/chat/attachments/{message}', [ChatController::class, 'downloadAttachment'])->name('chat.attachments.show');

Route::middleware(['auth'])->prefix('api/chat')->name('api.chat.')->group(function () {
    Route::get('threads', [ChatController::class, 'threads'])->name('threads');
    Route::get('threads/{thread}/messages', [ChatController::class, 'messages'])->name('messages');
    Route::post('messages', [ChatController::class, 'sendMessage'])->name('send');
    Route::post('threads/{thread}/read', [ChatController::class, 'markAsRead'])->name('read');
});

Route::middleware(['auth'])->prefix('api/notifications')->name('api.notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
    Route::post('read-all', [NotificationController::class, 'markAllAsRead'])->name('read-all');
});

require __DIR__.'/auth.php';
