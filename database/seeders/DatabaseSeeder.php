<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\BodyProgressLog;
use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Models\Equipment;
use App\Models\EquipmentMaintenanceLog;
use App\Models\Exercise;
use App\Models\Facility;
use App\Models\Meal;
use App\Models\MealPlan;
use App\Models\MembershipPayment;
use App\Models\NutritionLog;
use App\Models\Product;
use App\Models\Sale;
use App\Models\TrainerBooking;
use App\Models\User;
use App\Models\WorkoutLog;
use App\Models\WorkoutPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Account
        $admin = User::factory()->admin()->create([
            'name' => 'Boiyets Management',
            'email' => 'admin@gym.com',
            'password' => bcrypt('password'),
        ]);

        // 2. Head Coaches / Trainers
        $trainer1 = User::factory()->trainer()->create([
            'name' => 'Coach Alex Mercer',
            'email' => 'alex@gym.com',
            'password' => bcrypt('password'),
            'specialization' => 'Hypertrophy & Strength Conditioning',
            'bio' => 'Head Strength Coach with 8+ years experience in competitive bodybuilding and athletic performance.',
        ]);

        $trainer2 = User::factory()->trainer()->create([
            'name' => 'Coach Sarah Connor',
            'email' => 'sarah@gym.com',
            'password' => bcrypt('password'),
            'specialization' => 'HIIT, Fat Loss & Mobility',
            'bio' => 'Specialized in high-intensity training, cardiovascular endurance, and body recomposition.',
        ]);

        // 3. Gym Members / Clients
        $client1 = User::factory()->client()->create([
            'name' => 'John Doe',
            'email' => 'john@gym.com',
            'password' => bcrypt('password'),
            'assigned_trainer_id' => $trainer1->id,
            'membership_type' => 'premium',
            'membership_status' => 'active',
            'membership_expires_at' => now()->addMonths(3),
            'qr_code_token' => Str::random(64),
            'emergency_contact_name' => 'Mary Doe',
            'emergency_contact_phone' => '+1-555-0199',
            'health_conditions' => 'Mild left shoulder impingement (under management)',
            'notes' => 'Goal: Lean bulk to 82kg while maintaining bench press strength.',
        ]);

        $client2 = User::factory()->client()->create([
            'name' => 'Emma Watson',
            'email' => 'emma@gym.com',
            'password' => bcrypt('password'),
            'assigned_trainer_id' => $trainer1->id,
            'membership_type' => 'vip',
            'membership_status' => 'active',
            'membership_expires_at' => now()->addMonths(6),
            'qr_code_token' => Str::random(64),
            'emergency_contact_name' => 'Chris Watson',
            'emergency_contact_phone' => '+1-555-0245',
            'health_conditions' => 'None',
            'notes' => 'Goal: Half-marathon training and functional posterior chain stability.',
        ]);

        $client3 = User::factory()->client()->create([
            'name' => 'David Miller',
            'email' => 'david@gym.com',
            'password' => bcrypt('password'),
            'assigned_trainer_id' => $trainer2->id,
            'membership_type' => 'standard',
            'membership_status' => 'active',
            'membership_expires_at' => now()->addMonths(1),
            'qr_code_token' => Str::random(64),
        ]);

        $clientExpired = User::factory()->client()->create([
            'name' => 'Mark Spencer',
            'email' => 'mark@gym.com',
            'password' => bcrypt('password'),
            'assigned_trainer_id' => $trainer2->id,
            'membership_type' => 'basic',
            'membership_status' => 'expired',
            'membership_expires_at' => now()->subDays(10),
            'qr_code_token' => Str::random(64),
        ]);

        // 4. Products & POS Inventory
        $protein = Product::factory()->create(['name' => 'Gold Standard 100% Whey 2kg', 'category' => 'Supplements', 'sku' => 'SUP-WHEY-01', 'cost_price' => 45.00, 'selling_price' => 68.00, 'stock_quantity' => 24, 'low_stock_threshold' => 5]);
        $preworkout = Product::factory()->create(['name' => 'C4 Ultimate Pre-Workout 300g', 'category' => 'Supplements', 'sku' => 'SUP-C4-02', 'cost_price' => 24.00, 'selling_price' => 39.50, 'stock_quantity' => 18, 'low_stock_threshold' => 4]);
        $bcaa = Product::factory()->create(['name' => 'Xtend BCAA Electrolytes 400g', 'category' => 'Supplements', 'sku' => 'SUP-BCAA-03', 'cost_price' => 19.00, 'selling_price' => 29.99, 'stock_quantity' => 3, 'low_stock_threshold' => 5]); // Low stock indicator
        $towel = Product::factory()->create(['name' => 'Boiyets Heavyweight Gym Towel', 'category' => 'Apparel', 'sku' => 'APP-TWL-01', 'cost_price' => 6.00, 'selling_price' => 15.00, 'stock_quantity' => 40, 'low_stock_threshold' => 8]);
        $shaker = Product::factory()->create(['name' => 'Stainless Steel Shaker 750ml', 'category' => 'Accessories', 'sku' => 'ACC-SHK-01', 'cost_price' => 8.50, 'selling_price' => 18.00, 'stock_quantity' => 32, 'low_stock_threshold' => 6]);
        $energyDrink = Product::factory()->create(['name' => 'Monster Energy Ultra 500ml', 'category' => 'Beverages', 'sku' => 'BEV-MNST-01', 'cost_price' => 1.75, 'selling_price' => 4.00, 'stock_quantity' => 60, 'low_stock_threshold' => 12]);
        $proteinBar = Product::factory()->create(['name' => 'Quest Protein Bar 60g (Fudge)', 'category' => 'Nutrition', 'sku' => 'NUT-BAR-01', 'cost_price' => 1.80, 'selling_price' => 3.50, 'stock_quantity' => 48, 'low_stock_threshold' => 10]);

        // 5. Equipment & Facilities
        $treadmill1 = Equipment::factory()->create(['name' => 'Matrix T7xi Commercial Treadmill', 'category' => 'Cardio', 'serial_number' => 'MX-T7-0091', 'status' => 'operational', 'purchase_cost' => 4200.00]);
        $treadmill2 = Equipment::factory()->create(['name' => 'Matrix T7xi Commercial Treadmill', 'category' => 'Cardio', 'serial_number' => 'MX-T7-0092', 'status' => 'operational', 'purchase_cost' => 4200.00]);
        $squatRack = Equipment::factory()->create(['name' => 'Hammer Strength Olympic Power Rack', 'category' => 'Free Weights', 'serial_number' => 'HS-PR-0104', 'status' => 'operational', 'purchase_cost' => 2400.00]);
        $cableJungle = Equipment::factory()->create(['name' => 'Life Fitness 8-Stack Cable Jungle', 'category' => 'Machines', 'serial_number' => 'LF-CJ-8821', 'status' => 'under_maintenance', 'purchase_cost' => 8900.00]);
        $dumbbells = Equipment::factory()->create(['name' => 'Rogue Cast Iron Dumbbells (5kg-50kg)', 'category' => 'Free Weights', 'serial_number' => 'RG-DB-SET01', 'status' => 'operational', 'purchase_cost' => 3600.00]);
        $rower = Equipment::factory()->create(['name' => 'Concept2 RowErg PM5', 'category' => 'Cardio', 'serial_number' => 'C2-ROW-4412', 'status' => 'operational', 'purchase_cost' => 1100.00]);

        EquipmentMaintenanceLog::factory()->create([
            'equipment_id' => $cableJungle->id,
            'performed_by_user_id' => $admin->id,
            'maintenance_type' => 'repair',
            'description' => 'Replaced tension steel cable and lubricated pulley assembly on station 4.',
            'cost' => 280.00,
            'performed_at' => now()->subDays(2),
        ]);

        Facility::factory()->create(['name' => 'Main Iron Floor', 'description' => 'Olympic platforms, power racks, heavy dumbbell sector, and calibrated plates', 'capacity' => 120, 'status' => 'open']);
        Facility::factory()->create(['name' => 'Cardio & Conditioning Deck', 'description' => 'Treadmills, rowers, assault bikes, and turf prowler lane', 'capacity' => 45, 'status' => 'open']);
        Facility::factory()->create(['name' => 'Private Recovery & Assessment Suite', 'description' => 'InBody body composition scanner, therapy table, and consultation desk', 'capacity' => 5, 'status' => 'open']);

        // 6. Exercises & Nutrition Database
        $bench = Exercise::factory()->create(['name' => 'Barbell Bench Press', 'category' => 'Chest', 'equipment_needed' => 'Barbell & Bench']);
        $inclineDumbbell = Exercise::factory()->create(['name' => 'Incline Dumbbell Press', 'category' => 'Upper Chest', 'equipment_needed' => 'Dumbbells & Incline Bench']);
        $squat = Exercise::factory()->create(['name' => 'Barbell Back Squat', 'category' => 'Legs', 'equipment_needed' => 'Power Rack & Barbell']);
        $deadlift = Exercise::factory()->create(['name' => 'Conventional Deadlift', 'category' => 'Back', 'equipment_needed' => 'Olympic Barbell & Bumper Plates']);
        $pullup = Exercise::factory()->create(['name' => 'Weighted Pull-Ups', 'category' => 'Lats & Back', 'equipment_needed' => 'Pull-Up Bar & Dip Belt']);
        $overheadPress = Exercise::factory()->create(['name' => 'Overhead Barbell Press', 'category' => 'Shoulders', 'equipment_needed' => 'Barbell']);

        $meal1 = Meal::factory()->create(['name' => 'Power Oatmeal with Whey & Blueberries', 'calories' => 520, 'protein_grams' => 42, 'carbs_grams' => 68, 'fat_grams' => 10]);
        $meal2 = Meal::factory()->create(['name' => 'Flame-Grilled Chicken Breast, Jasmine Rice & Steamed Broccoli', 'calories' => 640, 'protein_grams' => 58, 'carbs_grams' => 74, 'fat_grams' => 12]);
        $meal3 = Meal::factory()->create(['name' => 'Atlantic Salmon Fillet with Baked Sweet Potato & Asparagus', 'calories' => 610, 'protein_grams' => 48, 'carbs_grams' => 46, 'fat_grams' => 24]);
        $meal4 = Meal::factory()->create(['name' => 'Post-Workout Anabolic Shake (Whey, Banana, Peanut Butter, Oats)', 'calories' => 480, 'protein_grams' => 45, 'carbs_grams' => 52, 'fat_grams' => 14]);

        // 7. Assigned Workout & Nutrition Routine for John Doe
        $workoutPlan = WorkoutPlan::create([
            'title' => '4-Day Hypertrophy & Strength Split',
            'created_by_user_id' => $trainer1->id,
            'assigned_client_id' => $client1->id,
            'difficulty_level' => 'intermediate',
            'days_per_week' => 4,
        ]);

        $workoutPlan->exercises()->createMany([
            ['exercise_id' => $bench->id, 'day_of_week' => 'monday', 'sets' => 4, 'reps' => '8-10', 'rest_seconds' => 90, 'order' => 1],
            ['exercise_id' => $inclineDumbbell->id, 'day_of_week' => 'monday', 'sets' => 3, 'reps' => '10-12', 'rest_seconds' => 75, 'order' => 2],
            ['exercise_id' => $pullup->id, 'day_of_week' => 'monday', 'sets' => 4, 'reps' => '8', 'rest_seconds' => 90, 'order' => 3],
            ['exercise_id' => $squat->id, 'day_of_week' => 'tuesday', 'sets' => 4, 'reps' => '6-8', 'rest_seconds' => 120, 'order' => 1],
            ['exercise_id' => $deadlift->id, 'day_of_week' => 'thursday', 'sets' => 4, 'reps' => '5', 'rest_seconds' => 180, 'order' => 1],
            ['exercise_id' => $overheadPress->id, 'day_of_week' => 'friday', 'sets' => 4, 'reps' => '8-10', 'rest_seconds' => 90, 'order' => 1],
        ]);

        $mealPlan = MealPlan::create([
            'title' => 'Lean Muscle Mass 2800 kcal',
            'created_by_user_id' => $trainer1->id,
            'assigned_client_id' => $client1->id,
            'target_daily_calories' => 2800,
            'target_protein_grams' => 200,
            'target_carbs_grams' => 310,
            'target_fat_grams' => 75,
        ]);

        $mealPlan->items()->createMany([
            ['meal_id' => $meal1->id, 'day_of_week' => 'monday', 'meal_time' => 'breakfast', 'portion_multiplier' => 1.0],
            ['meal_id' => $meal2->id, 'day_of_week' => 'monday', 'meal_time' => 'lunch', 'portion_multiplier' => 1.2],
            ['meal_id' => $meal4->id, 'day_of_week' => 'monday', 'meal_time' => 'post_workout', 'portion_multiplier' => 1.0],
            ['meal_id' => $meal3->id, 'day_of_week' => 'monday', 'meal_time' => 'dinner', 'portion_multiplier' => 1.0],
        ]);

        // 8. Past Attendance Logs
        Attendance::create([
            'user_id' => $client1->id,
            'checked_in_at' => now()->subHours(1)->subMinutes(15),
            'checked_out_at' => null, // Active in gym
            'duration_minutes' => null,
            'check_in_method' => 'qr',
        ]);

        Attendance::create([
            'user_id' => $client2->id,
            'checked_in_at' => now()->subHours(3),
            'checked_out_at' => now()->subHours(1)->subMinutes(40),
            'duration_minutes' => 80,
            'check_in_method' => 'qr',
        ]);

        Attendance::create([
            'user_id' => $client3->id,
            'checked_in_at' => now()->subDays(1)->setHour(17)->setMinute(30),
            'checked_out_at' => now()->subDays(1)->setHour(18)->setMinute(45),
            'duration_minutes' => 75,
            'check_in_method' => 'qr',
        ]);

        // 9. Client Progress Logs
        WorkoutLog::create([
            'user_id' => $client1->id,
            'title' => 'Heavy Upper Body & Press Focus',
            'duration_minutes' => 65,
            'performed_at' => now()->subDays(1)->format('Y-m-d H:i:s'),
        ]);

        NutritionLog::create([
            'user_id' => $client1->id,
            'meal_name' => 'Grilled Chicken, Jasmine Rice & Avocado',
            'calories' => 680,
            'protein_grams' => 56.0,
            'consumed_at' => now()->subHours(4)->format('Y-m-d H:i:s'),
        ]);

        BodyProgressLog::create([
            'user_id' => $client1->id,
            'weight_kg' => 79.8,
            'body_fat_percentage' => 14.2,
            'recorded_date' => now()->subDays(3)->toDateString(),
        ]);

        BodyProgressLog::create([
            'user_id' => $client1->id,
            'weight_kg' => 80.4,
            'body_fat_percentage' => 13.9,
            'recorded_date' => now()->toDateString(),
        ]);

        // 10. Sample Coaching Bookings
        TrainerBooking::create([
            'trainer_user_id' => $trainer1->id,
            'client_user_id' => $client1->id,
            'starts_at' => now()->addDays(1)->setHour(10)->setMinute(0)->setSecond(0),
            'ends_at' => now()->addDays(1)->setHour(11)->setMinute(0)->setSecond(0),
            'status' => 'confirmed',
            'notes' => 'Personal Training: Focus on Barbell Bench Press bar path and progressive overload.',
        ]);

        TrainerBooking::create([
            'trainer_user_id' => $trainer1->id,
            'client_user_id' => $client2->id,
            'starts_at' => now()->addDays(2)->setHour(14)->setMinute(0)->setSecond(0),
            'ends_at' => now()->addDays(2)->setHour(15)->setMinute(0)->setSecond(0),
            'status' => 'pending',
            'notes' => 'Assessment: Quarterly fitness assessment and VO2 max conditioning test.',
        ]);

        // 11. Sample Direct Chat Thread
        $thread = ChatThread::getOrCreateBetween($client1->id, $trainer1->id);
        ChatMessage::create([
            'chat_thread_id' => $thread->id,
            'sender_user_id' => $client1->id,
            'message' => 'Hey Coach Alex! Ready for our 10 AM session tomorrow. Should I warm up on the rower first?',
            'is_read' => true,
            'read_at' => now()->subHours(2),
        ]);
        ChatMessage::create([
            'chat_thread_id' => $thread->id,
            'sender_user_id' => $trainer1->id,
            'message' => 'Hey John! Yes, 5 mins on the Concept2 rower followed by shoulder dislocates with the PVC pipe. See you on the platform!',
            'is_read' => false,
        ]);
        $thread->update(['last_message_at' => now()]);

        // 12. Financials: Membership Invoices & Cash POS Sales
        MembershipPayment::create([
            'user_id' => $client1->id,
            'amount' => 150.00,
            'payment_method' => 'cash',
            'plan_type' => 'premium',
            'start_date' => now()->subDays(5)->toDateString(),
            'end_date' => now()->addMonths(3)->toDateString(),
            'invoice_number' => 'INV-MEM-2026-001',
            'received_by_user_id' => $admin->id,
        ]);

        MembershipPayment::create([
            'user_id' => $client2->id,
            'amount' => 280.00,
            'payment_method' => 'cash',
            'plan_type' => 'vip',
            'start_date' => now()->subDays(3)->toDateString(),
            'end_date' => now()->addMonths(6)->toDateString(),
            'invoice_number' => 'INV-MEM-2026-002',
            'received_by_user_id' => $admin->id,
        ]);

        $sale1 = Sale::create([
            'cashier_user_id' => $admin->id,
            'customer_user_id' => $client1->id,
            'invoice_number' => 'INV-POS-2026-001',
            'subtotal' => 107.50,
            'tax_amount' => 0.00,
            'discount_amount' => 0.00,
            'total_amount' => 107.50,
            'payment_method' => 'cash',
            'status' => 'completed',
        ]);
        $sale1->items()->createMany([
            ['product_id' => $protein->id, 'quantity' => 1, 'unit_price' => 68.00, 'subtotal' => 68.00],
            ['product_id' => $preworkout->id, 'quantity' => 1, 'unit_price' => 39.50, 'subtotal' => 39.50],
        ]);

        $sale2 = Sale::create([
            'cashier_user_id' => $admin->id,
            'customer_user_id' => $client2->id,
            'invoice_number' => 'INV-POS-2026-002',
            'subtotal' => 19.00,
            'tax_amount' => 0.00,
            'discount_amount' => 0.00,
            'total_amount' => 19.00,
            'payment_method' => 'cash',
            'status' => 'completed',
        ]);
        $sale2->items()->createMany([
            ['product_id' => $towel->id, 'quantity' => 1, 'unit_price' => 15.00, 'subtotal' => 15.00],
            ['product_id' => $energyDrink->id, 'quantity' => 1, 'unit_price' => 4.00, 'subtotal' => 4.00],
        ]);
    }
}
