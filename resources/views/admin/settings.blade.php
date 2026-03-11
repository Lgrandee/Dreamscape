<x-layouts::app :title="__('Admin Settings')">
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                {{ __('Admin Settings') }}
            </h1>
            <p class="mt-2 text-gray-600 dark:text-gray-400">
                {{ __('Configure platform settings and preferences') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- System Settings -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    {{ __('System Settings') }}
                </h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('Platform Status') }}</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            {{ __('Active') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('Database Connection') }}</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            {{ __('Connected') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('PHP Version') }}</span>
                        <span class="text-gray-900 dark:text-white text-sm font-mono">{{ phpversion() }}</span>
                    </div>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    {{ __('Security Settings') }}
                </h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('Two-Factor Authentication') }}</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            {{ __('Enabled') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('Login Rate Limiting') }}</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            {{ __('Enabled') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('HTTPS') }}</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            {{ __('Enforced') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- User Statistics -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    {{ __('User Statistics') }}
                </h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('Total Users') }}</span>
                        <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ \App\Models\User::count() }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('Administrators') }}</span>
                        <span class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ \App\Models\User::where('role', 'Beheerder')->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('Players') }}</span>
                        <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ \App\Models\User::where('role', 'Speler')->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Platform Info -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    {{ __('Platform Information') }}
                </h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('Application') }}</span>
                        <span class="text-gray-900 dark:text-white text-sm font-mono">Dreamscape</span>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('Framework') }}</span>
                        <span class="text-gray-900 dark:text-white text-sm font-mono">Laravel 11</span>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-700 dark:text-gray-300">{{ __('Environment') }}</span>
                        <span class="text-gray-900 dark:text-white text-sm font-mono">{{ config('app.env') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                {{ __('Back to Dashboard') }}
            </a>
        </div>
    </div>
</x-layouts::app>
