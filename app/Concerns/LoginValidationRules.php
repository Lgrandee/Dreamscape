<?php

namespace App\Concerns;

trait LoginValidationRules
{
    /**
     * Get the validation rules used to validate login attempts.
     *
     * @return array<string, array<int, \Illuminate\Contracts\Validation\Rule|array<mixed>|string>>
     */
    protected function loginRules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Get custom validation messages for login.
     *
     * @return array<string, string>
     */
    protected function loginMessages(): array
    {
        return [
            'username.required' => __('Please enter your username'),
            'username.string' => __('Username must be a valid string'),
            'password.required' => __('Please enter your password'),
            'password.string' => __('Password must be a valid string'),
        ];
    }
}
