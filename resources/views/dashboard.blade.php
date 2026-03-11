<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <!-- Role-based greeting -->
        <div class="mb-2">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                {{ __('Welcome, ') . auth()->user()->name }}
                @if(auth()->user()->isAdmin())
                    <span class="ml-2 inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                        {{ __('Administrator') }}
                    </span>
                @else
                    <span class="ml-2 inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                        {{ __('Player') }}
                    </span>
                @endif
            </h1>
        </div>

        <!-- Admin-only section -->
        @if(auth()->user()->isAdmin())
            <div class="mb-4 p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-purple-900 dark:text-purple-200">
                            {{ __('You have administrative privileges') }}
                        </p>
                        <p class="text-sm text-purple-700 dark:text-purple-300 mt-1">
                            <a href="{{ route('admin.dashboard') }}" class="underline hover:no-underline font-semibold">
                                {{ __('Access the admin panel') }}
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Player features -->
        @if(auth()->user()->isPlayer())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Inventory Items') }}</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-white">
                                {{ auth()->user()->inventories()->count() }}
                            </p>
                        </div>
                        <svg class="w-10 h-10 text-blue-600 dark:text-blue-400 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path>
                        </svg>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Active Trades') }}</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-white">
                                {{ auth()->user()->sentTrades()->where('status', 'pending')->count() + auth()->user()->receivedTrades()->where('status', 'pending')->count() }}
                            </p>
                        </div>
                        <svg class="w-10 h-10 text-green-600 dark:text-green-400 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V9.414l-4.293 4.293a1 1 0 01-1.414-1.414L13.586 8H12z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Notifications') }}</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-white">
                                {{ auth()->user()->notifications()->where('is_read', false)->count() }}
                            </p>
                        </div>
                        <svg class="w-10 h-10 text-orange-600 dark:text-orange-400 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a6 6 0 100 12A6 6 0 0010 2zM9 9a1 1 0 100-2 1 1 0 000 2zm0 4a1 1 0 11-2 0 1 1 0 012 0zm4-4a1 1 0 100-2 1 1 0 000 2zm0 4a1 1 0 11-2 0 1 1 0 012 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        @endif

        <!-- Admin statistics -->
        @if(auth()->user()->isAdmin())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Total Users') }}</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-white">
                                {{ \App\Models\User::count() }}
                            </p>
                        </div>
                        <svg class="w-10 h-10 text-purple-600 dark:text-purple-400 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM16.7 12.5a6 6 0 11-9.4 0M9 13a3 3 0 100-6 3 3 0 000 6z"></path>
                        </svg>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Active Players') }}</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-white">
                                {{ \App\Models\User::where('role', 'Speler')->count() }}
                            </p>
                        </div>
                        <svg class="w-10 h-10 text-blue-600 dark:text-blue-400 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('System Status') }}</p>
                            <p class="text-lg font-bold text-green-600 dark:text-green-400 mt-2">
                                {{ __('All Systems Online') }}
                            </p>
                        </div>
                        <svg class="w-10 h-10 text-green-600 dark:text-green-400 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
            </div>
        @endif

        <!-- Main content area -->
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
        </div>
    </div>
</x-layouts::app>
