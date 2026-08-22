<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($userId)],
            'password' => ['nullable', 'string', Password::defaults()],
            'role' => ['required', Rule::in(['admin', 'trainer', 'client'])],
            'phone' => ['nullable', 'string', 'max:25'],
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended'])],

            // Client fields
            'membership_type' => ['nullable', 'string', 'max:50'],
            'membership_status' => ['nullable', Rule::in(['active', 'expired', 'none'])],
            'membership_expires_at' => ['nullable', 'date'],
            'assigned_trainer_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'trainer')),
            ],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:25'],
            'health_conditions' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],

            // Trainer fields
            'specialization' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
        ];
    }
}
