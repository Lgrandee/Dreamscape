<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
            {{ __('Items Catalog') }}
        </h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">
            {{ __('Explore available weapons, armor, and accessories') }}
        </p>
    </div>

    <!-- Filters Section -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
            {{ __('Filters') }}
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    {{ __('Search') }}
                </label>
                <input
                    type="text"
                    wire:model.live="search"
                    placeholder="{{ __('Search items...') }}"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
            </div>

            <!-- Type Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    {{ __('Type') }}
                </label>
                <select
                    wire:model.live="selectedType"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">{{ __('All Types') }}</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}">
                            {{ $this->getTypeIcon($type) }} {{ __($type) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Rarity Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    {{ __('Rarity') }}
                </label>
                <select
                    wire:model.live="selectedRarity"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">{{ __('All Rarities') }}</option>
                    @foreach($rarities as $rarity)
                        <option value="{{ $rarity }}">{{ __($rarity) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Reset Button -->
            <div class="flex items-end">
                <button
                    wire:click="resetFilters"
                    class="w-full px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition font-medium"
                >
                    {{ __('Reset Filters') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Items Grid -->
    @if($items->count() > 0)
        <div>
            <div class="mb-4">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Showing') }} <strong>{{ $items->count() }}</strong> {{ __('item(s)') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($items as $item)
                    <div class="border-2 rounded-lg p-6 {{ $this->getTypeColor($item->type) }} transition hover:shadow-lg">
                        <!-- Item Header -->
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                                    {{ $this->getTypeIcon($item->type) }} {{ $item->name }}
                                </h3>
                                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                    {{ __('ID') }}: #{{ $item->id }}
                                </p>
                            </div>
                        </div>

                        <!-- Rarity Badge -->
                        <div class="mb-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $this->getRarityColor($item->rarity) }}">
                                {{ __($item->rarity) }}
                            </span>
                        </div>

                        <!-- Description -->
                        <p class="text-sm text-gray-700 dark:text-gray-300 mb-4">
                            {{ $item->description ?: __('No description available') }}
                        </p>

                        <!-- Stats -->
                        <div class="grid grid-cols-2 gap-3 mb-4 p-3 bg-black/5 dark:bg-white/5 rounded">
                            @if($item->power > 0)
                                <div class="flex items-center gap-2">
                                    <span class="text-xs text-gray-600 dark:text-gray-400">{{ __('Power') }}:</span>
                                    <span class="font-bold text-red-600 dark:text-red-400">{{ $item->power }}</span>
                                </div>
                            @endif

                            @if($item->speed > 0)
                                <div class="flex items-center gap-2">
                                    <span class="text-xs text-gray-600 dark:text-gray-400">{{ __('Speed') }}:</span>
                                    <span class="font-bold text-blue-600 dark:text-blue-400">{{ $item->speed }}</span>
                                </div>
                            @endif

                            @if($item->durability > 0)
                                <div class="flex items-center gap-2">
                                    <span class="text-xs text-gray-600 dark:text-gray-400">{{ __('Durability') }}:</span>
                                    <span class="font-bold text-green-600 dark:text-green-400">{{ $item->durability }}</span>
                                </div>
                            @endif

                            @if($item->required_level > 1)
                                <div class="flex items-center gap-2">
                                    <span class="text-xs text-gray-600 dark:text-gray-400">{{ __('Required Level') }}:</span>
                                    <span class="font-bold text-purple-600 dark:text-purple-400">{{ $item->required_level }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Magic Property -->
                        @if($item->magic_property)
                            <div class="p-3 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded mb-4">
                                <p class="text-xs text-yellow-800 dark:text-yellow-200">
                                    <strong>{{ __('Magic Property') }}:</strong> {{ $item->magic_property }}
                                </p>
                            </div>
                        @endif

                        <!-- Type Info -->
                        <div class="flex justify-between items-center pt-4 border-t border-gray-300 dark:border-gray-600">
                            <span class="text-xs font-medium text-gray-600 dark:text-gray-400">
                                {{ __('Type') }}: <strong>{{ __($item->type) }}</strong>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <!-- No Items Message -->
        <div class="text-center py-12 bg-white dark:bg-gray-800 rounded-lg shadow">
            <div class="text-4xl mb-4">📦</div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                {{ __('No items found') }}
            </h3>
            <p class="text-gray-600 dark:text-gray-400">
                {{ __('Try adjusting your filters or search terms') }}
            </p>
            <button
                wire:click="resetFilters"
                class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
            >
                {{ __('Reset Filters') }}
            </button>
        </div>
    @endif

    <!-- Info Box -->
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
        <div class="flex gap-3">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0zM8 7a1 1 0 000 2h6a1 1 0 000-2H8zm0 3a1 1 0 000 2h4a1 1 0 000-2h-4z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-medium text-blue-900 dark:text-blue-200">
                    {{ __('Tip') }}
                </h3>
                <p class="text-sm text-blue-800 dark:text-blue-300 mt-1">
                    {{ __('Items are categorized by type and rarity. Use filters to find the perfect equipment for your character!') }}
                </p>
            </div>
        </div>
    </div>
</div>
