<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-8">
        <!-- Header with Logo -->
        <div class="flex flex-col items-center gap-3 text-center">
            <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-emerald-500 to-teal-500 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('Join the Adventure') }}</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('Create your account to get started') }}</p>
            </div>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-5">
            @csrf
            
            <!-- Name -->
            <div class="space-y-2">
                <flux:input
                    name="name"
                    :label="__('Full Name')"
                    :value="old('name')"
                    type="text"
                    required
                    autofocus
                    autocomplete="name"
                    :placeholder="__('Enter your full name')"
                    :error="$errors->has('name') ? $errors->first('name') : null"
                    class="font-medium"
                />
            </div>

            <!-- Username -->
            <div class="space-y-2">
                <flux:input
                    name="username"
                    :label="__('Username')"
                    :value="old('username')"
                    type="text"
                    required
                    autocomplete="username"
                    :placeholder="__('Choose a unique username')"
                    :error="$errors->has('username') ? $errors->first('username') : null"
                    description="{{ __('Letters, numbers, hyphens, and underscores only') }}"
                    class="font-medium"
                />
            </div>

            <!-- Email Address -->
            <div class="space-y-2">
                <flux:input
                    name="email"
                    :label="__('Email Address')"
                    :value="old('email')"
                    type="email"
                    required
                    autocomplete="email"
                    placeholder="you@example.com"
                    :error="$errors->has('email') ? $errors->first('email') : null"
                    class="font-medium"
                />
            </div>

            <!-- Password -->
            <div class="space-y-2">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Create a strong password')"
                    :error="$errors->has('password') ? $errors->first('password') : null"
                    description="{{ __('Minimum 8 characters with at least one number') }}"
                    viewable
                    class="font-medium"
                />
            </div>

            <!-- Confirm Password -->
            <div class="space-y-2">
                <flux:input
                    name="password_confirmation"
                    :label="__('Confirm Password')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Confirm your password')"
                    :error="$errors->has('password_confirmation') ? $errors->first('password_confirmation') : null"
                    viewable
                    class="font-medium"
                />
            </div>

            <!-- Submit Button -->
            <flux:button 
                type="submit" 
                variant="primary" 
                class="w-full mt-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white shadow-lg hover:shadow-xl transition-shadow font-semibold py-3"
                data-test="register-user-button"
            >
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
                {{ __('Create Account') }}
            </flux:button>
        </form>

        <!-- Divider -->
        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-200 dark:border-gray-700"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-white dark:bg-neutral-900 text-gray-500 dark:text-gray-400">{{ __('or') }}</span>
            </div>
        </div>

        <!-- Login Link -->
        <div class="text-center">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ __('Already have an account?') }}
                <flux:link :href="route('login')" wire:navigate class="text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300 font-semibold">
                    {{ __('Sign in here') }}
                </flux:link>
            </p>
        </div>

        <!-- Terms -->
        <p class="text-xs text-gray-500 dark:text-gray-400 text-center">
            {{ __('By creating an account, you agree to our Terms of Service and Privacy Policy') }}
        </p>
    </div>
</x-layouts::auth>
