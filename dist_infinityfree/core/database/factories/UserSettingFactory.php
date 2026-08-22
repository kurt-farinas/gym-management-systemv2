<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserSetting>
 */
class UserSettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'dark_mode' => fake()->boolean(20),
            'email_notifications' => true,
            'sms_notifications' => false,
            'app_notifications' => true,
        ];
    }
}
