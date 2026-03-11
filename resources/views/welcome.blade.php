<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('Welcome') }} - {{ config('app.name', 'Dreamscape') }}</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/app.css'])
        @fluxStyles
    </head>
    <body class="bg-gradient-to-b from-slate-50 via-white to-slate-50 dark:from-slate-950 dark:via-slate-950 dark:to-slate-900 antialiased dark:text-white text-slate-900">
        <!-- Navigation -->
        <nav class="sticky top-0 z-50 backdrop-blur-md bg-white/80 dark:bg-slate-950/80 border-b border-slate-200 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-gradient-to-br from-purple-600 to-indigo-600">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold">{{ config('app.name', 'Dreamscape') }}</span>
                    </div>

                    <div class="flex items-center gap-4">
                        @auth
                            <flux:link :href="route('dashboard')" wire:navigate class="px-4 py-2 rounded-lg font-semibold text-sm bg-gradient-to-r from-blue-600 to-cyan-600 text-white hover:from-blue-700 hover:to-cyan-700 transition">
                                {{ __('Dashboard') }}
                            </flux:link>
                        @else
                            <flux:link :href="route('admin.login')" wire:navigate class="px-4 py-2 rounded-lg font-semibold text-sm text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300">
                                {{ __('Admin') }}
                            </flux:link>
                            <flux:link :href="route('login')" wire:navigate class="px-4 py-2 rounded-lg font-semibold text-sm bg-gradient-to-r from-blue-600 to-cyan-600 text-white hover:from-blue-700 hover:to-cyan-700 transition">
                                {{ __('Sign In') }}
                            </flux:link>
                            @if (Route::has('register'))
                                <flux:link :href="route('register')" wire:navigate class="px-4 py-2 rounded-lg font-semibold text-sm border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                                    {{ __('Register') }}
                                </flux:link>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative overflow-hidden py-20 sm:py-32">
            <!-- Background Decorations -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-purple-400 to-indigo-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
                <div class="absolute -bottom-40 left-40 w-80 h-80 bg-gradient-to-br from-blue-400 to-cyan-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse delay-7000"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="text-center space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-100 dark:bg-purple-900/30 border border-purple-200 dark:border-purple-800">
                        <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-semibold text-purple-700 dark:text-purple-300">{{ __('Welcome to Dreamscape') }}</span>
                    </div>

                    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold tracking-tight">
                        {{ __('Your Virtual') }}
                        <br />
                        <span class="bg-gradient-to-r from-purple-600 via-blue-600 to-cyan-600 bg-clip-text text-transparent">
                            {{ __('Adventures Await') }}
                        </span>
                    </h1>

                    <p class="text-lg sm:text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                        {{ __('Explore an immersive world of items, trades, and adventures. Build your inventory, manage your character, and connect with other players.') }}
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center pt-4">
                        @auth
                            <flux:button :href="route('items.catalog')" wire:navigate class="px-8 py-4 rounded-lg font-semibold text-lg bg-gradient-to-r from-blue-600 to-cyan-600 text-white hover:from-blue-700 hover:to-cyan-700 shadow-xl hover:shadow-2xl transition">
                                {{ __('Explore Catalog') }}
                            </flux:button>
                        @else
                            <flux:button :href="route('register')" wire:navigate class="px-8 py-4 rounded-lg font-semibold text-lg bg-gradient-to-r from-purple-600 to-indigo-600 text-white hover:from-purple-700 hover:to-indigo-700 shadow-xl hover:shadow-2xl transition">
                                {{ __('Get Started') }}
                            </flux:button>
                            <flux:button :href="route('login')" wire:navigate class="px-8 py-4 rounded-lg font-semibold text-lg border-2 border-slate-300 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                {{ __('Sign In') }}
                            </flux:button>
                        @endauth
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-20 sm:py-32 bg-white dark:bg-slate-950/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl sm:text-5xl font-bold mb-4">{{ __('Powerful Features') }}</h2>
                    <p class="text-lg text-slate-600 dark:text-slate-400">{{ __('Everything you need for an epic adventure') }}</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Item Catalog -->
                    <div class="group p-8 rounded-2xl bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-950/20 dark:to-cyan-950/20 border border-blue-200 dark:border-blue-800 hover:shadow-xl hover:scale-105 transition">
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-600 to-cyan-600 flex items-center justify-center mb-6 group-hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2">{{ __('Extensive Catalog') }}</h3>
                        <p class="text-slate-600 dark:text-slate-400">{{ __('Browse thousands of items across weapons, armor, and accessories. Find exactly what you need.') }}</p>
                    </div>

                    <!-- Trading System -->
                    <div class="group p-8 rounded-2xl bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-purple-950/20 dark:to-indigo-950/20 border border-purple-200 dark:border-purple-800 hover:shadow-xl hover:scale-105 transition">
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-purple-600 to-indigo-600 flex items-center justify-center mb-6 group-hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2">{{ __('Player Trading') }}</h3>
                        <p class="text-slate-600 dark:text-slate-400">{{ __('Trade items with other players, negotiate deals, and build your collection through smart exchanges.') }}</p>
                    </div>

                    <!-- Inventory Management -->
                    <div class="group p-8 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 dark:from-emerald-950/20 dark:to-teal-950/20 border border-emerald-200 dark:border-emerald-800 hover:shadow-xl hover:scale-105 transition">
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-emerald-600 to-teal-600 flex items-center justify-center mb-6 group-hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2">{{ __('Smart Inventory') }}</h3>
                        <p class="text-slate-600 dark:text-slate-400">{{ __('Organize and filter your items by type, rarity, and properties. Keep your gear organized and ready.') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Admin Section -->
        <section class="py-20 sm:py-32 bg-gradient-to-br from-purple-900 via-indigo-900 to-blue-900">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-500/20 border border-purple-400">
                        <svg class="w-4 h-4 text-purple-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                        </svg>
                        <span class="text-sm font-semibold text-purple-300">{{ __('Administrator Access') }}</span>
                    </div>

                    <h2 class="text-4xl sm:text-5xl font-bold text-white">
                        {{ __('Manage Your World') }}
                    </h2>

                    <p class="text-lg text-purple-200 max-w-2xl mx-auto">
                        {{ __('Admins have full control over the game world. Manage users, configure settings, and oversee the entire ecosystem.') }}
                    </p>

                    @if (Route::has('login'))
                        @auth
                            @if (auth()->user()->isAdmin())
                                <flux:button :href="route('admin.dashboard')" wire:navigate class="px-8 py-4 rounded-lg font-semibold text-lg bg-white text-purple-900 hover:bg-slate-100 shadow-2xl transition">
                                    {{ __('Access Admin Panel') }}
                                </flux:button>
                            @endif
                        @else
                            <flux:button :href="route('admin.login')" wire:navigate class="px-8 py-4 rounded-lg font-semibold text-lg bg-white text-purple-900 hover:bg-slate-100 shadow-2xl transition">
                                {{ __('Admin Login') }}
                            </flux:button>
                        @endauth
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-8">
                        <div class="p-4 rounded-lg bg-white/10 backdrop-blur border border-white/20">
                            <p class="text-sm font-semibold text-white">{{ __('User Management') }}</p>
                            <p class="text-xs text-purple-200 mt-1">{{ __('Create, edit, and manage player accounts') }}</p>
                        </div>
                        <div class="p-4 rounded-lg bg-white/10 backdrop-blur border border-white/20">
                            <p class="text-sm font-semibold text-white">{{ __('Content Control') }}</p>
                            <p class="text-xs text-purple-200 mt-1">{{ __('Manage items, prices, and availability') }}</p>
                        </div>
                        <div class="p-4 rounded-lg bg-white/10 backdrop-blur border border-white/20">
                            <p class="text-sm font-semibold text-white">{{ __('System Settings') }}</p>
                            <p class="text-xs text-purple-200 mt-1">{{ __('Configure game rules and parameters') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 sm:py-32">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-8">
                <h2 class="text-4xl sm:text-5xl font-bold">{{ __('Ready to Begin?') }}</h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    {{ __('Join thousands of players exploring Dreamscape. Create your account today and start your adventure.') }}
                </p>

                @auth
                    <flux:button :href="route('dashboard')" wire:navigate class="px-8 py-4 rounded-lg font-semibold text-lg bg-gradient-to-r from-blue-600 to-cyan-600 text-white hover:from-blue-700 hover:to-cyan-700 shadow-xl hover:shadow-2xl transition">
                        {{ __('Go to Dashboard') }}
                    </flux:button>
                @else
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <flux:button :href="route('register')" wire:navigate class="px-8 py-4 rounded-lg font-semibold text-lg bg-gradient-to-r from-purple-600 to-indigo-600 text-white hover:from-purple-700 hover:to-indigo-700 shadow-xl hover:shadow-2xl transition">
                            {{ __('Create Account') }}
                        </flux:button>
                        <flux:button :href="route('login')" wire:navigate class="px-8 py-4 rounded-lg font-semibold text-lg border-2 border-slate-300 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                            {{ __('Sign In') }}
                        </flux:button>
                    </div>
                @endauth
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                    <div>
                        <p class="text-slate-600 dark:text-slate-400 text-sm">
                            © {{ date('Y') }} {{ config('app.name', 'Dreamscape') }}. {{ __('All rights reserved.') }}
                        </p>
                    </div>
                    <div class="flex gap-6 text-sm">
                        <a href="#" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition">
                            {{ __('Privacy Policy') }}
                        </a>
                        <a href="#" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition">
                            {{ __('Terms of Service') }}
                        </a>
                        <a href="#" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition">
                            {{ __('Contact Us') }}
                        </a>
                    </div>
                </div>
            </div>
        </footer>

        @fluxScripts
    </body>
</html>
