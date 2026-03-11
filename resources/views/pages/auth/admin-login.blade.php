<x-layouts::auth :title="__('Administrator Login')">
    <div class="flex flex-col gap-8">
        <!-- Admin Badge Header -->
        <div class="relative">
            <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl blur-lg opacity-20 group-hover/item:opacity-30 transition"></div>
            <div class="relative flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-purple-950 dark:to-indigo-950 rounded-2xl border border-purple-200 dark:border-purple-800">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-purple-600 to-indigo-600 shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <div class="text-center">
                    <h2 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">
                        {{ __('Administrator Login') }}
                    </h2>
                    <p class="text-sm text-purple-700 dark:text-purple-300 mt-1">
                        {{ __('Secure access for administrators only') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Security Notice -->
        <div class="flex gap-3 p-4 rounded-lg bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800">
            <div class="flex-shrink-0 mt-0.5">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-amber-900 dark:text-amber-200">
                    {{ __('Restricted Access') }}
                </p>
                <p class="text-xs text-amber-800 dark:text-amber-300 mt-0.5">
                    {{ __('This login is restricted to administrators only. Unauthorized access is prohibited.') }}
                </p>
            </div>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <!-- Error Alert -->
        @if ($errors->any())
            <div class="rounded-lg bg-gradient-to-r from-red-50 to-rose-50 dark:from-red-950 dark:to-rose-950 border border-red-200 dark:border-red-800 p-4 shadow-sm">
                <div class="flex gap-4">
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="h-5 w-5 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-red-800 dark:text-red-200">
                            {{ __('Login Failed') }}
                        </h3>
                        <div class="mt-3 text-sm text-red-700 dark:text-red-300 space-y-1">
                            @foreach ($errors->all() as $error)
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $error }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Username Input -->
            <div class="relative">
                <flux:input
                    name="username"
                    :label="__('Administrator Username')"
                    :value="old('username')"
                    type="text"
                    required
                    autofocus
                    autocomplete="username"
                    :placeholder="__('Enter your admin username')"
                    :error="$errors->has('username') ? $errors->first('username') : null"
                    data-test="username-input"
                    class="font-medium"
                />
            </div>

            <!-- Password Input -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Administrator Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Enter your admin password')"
                    viewable
                    :error="$errors->has('password') ? $errors->first('password') : null"
                    data-test="password-input"
                    class="font-medium"
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-xs font-semibold end-0 text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300" :href="route('password.request')" wire:navigate>
                        {{ __('Forgot password?') }}
                    </flux:link>
                @endif
            </div>

            <!-- Remember Me & Submit -->
            <div class="space-y-4">
                <flux:checkbox 
                    name="remember" 
                    :label="__('Remember this device')"
                    :checked="old('remember')"
                    class="accent-purple-600"
                />

                <flux:button 
                    variant="primary" 
                    type="submit" 
                    class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white shadow-lg hover:shadow-xl transition-shadow font-semibold py-3" 
                    data-test="login-button"
                >
                    <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    {{ __('Access Admin Panel') }}
                </flux:button>
            </div>
        </form>

        <!-- Features Grid -->
        <div class="grid grid-cols-3 gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <div class="text-center text-xs">
                <div class="flex justify-center mb-2">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                </div>
                <p class="font-semibold text-gray-900 dark:text-white">Secure</p>
                <p class="text-gray-600 dark:text-gray-400 text-xs mt-1">Full encryption</p>
            </div>
            <div class="text-center text-xs">
                <div class="flex justify-center mb-2">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.083 9h1.946c.089-1.546.383-2.97.837-4.118A6.004 6.004 0 004.083 9zM12 9a8 8 0 100-16 8 8 0 000 16zm0-7a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
                    </svg>
                </div>
                <p class="font-semibold text-gray-900 dark:text-white">Monitored</p>
                <p class="text-gray-600 dark:text-gray-400 text-xs mt-1">All access logged</p>
            </div>
            <div class="text-center text-xs">
                <div class="flex justify-center mb-2">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                    </svg>
                </div>
                <p class="font-semibold text-gray-900 dark:text-white">Exclusive</p>
                <p class="text-gray-600 dark:text-gray-400 text-xs mt-1">Admins only</p>
            </div>
        </div>

        <!-- Back to Normal Login -->
        <div class="text-center pt-2 border-t border-gray-200 dark:border-gray-700">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ __('Not an administrator?') }}
                <flux:link :href="route('login')" wire:navigate class="text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300 font-semibold">
                    {{ __('User Login') }}
                </flux:link>
            </p>
        </div>
    </div>
</x-layouts::auth>
