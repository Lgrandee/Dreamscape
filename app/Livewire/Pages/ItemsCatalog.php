<?php

namespace App\Livewire\Pages;

use App\Models\Item;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class ItemsCatalog extends Component
{
    /**
     * The selected type filter
     */
    public string $selectedType = '';

    /**
     * The selected rarity filter
     */
    public string $selectedRarity = '';

    /**
     * The search query
     */
    public string $search = '';

    /**
     * Get filtered items
     */
    public function getFilteredItems()
    {
        $query = Item::query();

        // Filter by type
        if ($this->selectedType) {
            $query->where('type', $this->selectedType);
        }

        // Filter by rarity
        if ($this->selectedRarity) {
            $query->where('rarity', $this->selectedRarity);
        }

        // Search by name or description
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('name')->get();
    }

    /**
     * Get available types
     */
    public function getTypes()
    {
        return ['Wapen', 'Armor', 'Accessoire'];
    }

    /**
     * Get available rarities
     */
    public function getRarities()
    {
        return ['Algemeen', 'Zeldzaam', 'Episch', 'Legendarisch'];
    }

    /**
     * Reset filters
     */
    public function resetFilters()
    {
        $this->reset(['selectedType', 'selectedRarity', 'search']);
    }

    /**
     * Get rarity color class
     */
    public function getRarityColor(string $rarity): string
    {
        return match($rarity) {
            'Algemeen' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
            'Zeldzaam' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
            'Episch' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
            'Legendarisch' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'
        };
    }

    /**
     * Get type color class
     */
    public function getTypeColor(string $type): string
    {
        return match($type) {
            'Wapen' => 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800',
            'Armor' => 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800',
            'Accessoire' => 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800',
            default => 'bg-gray-50 dark:bg-gray-900/20 border-gray-200 dark:border-gray-800'
        };
    }

    /**
     * Get type icon
     */
    public function getTypeIcon(string $type): string
    {
        return match($type) {
            'Wapen' => '⚔️',
            'Armor' => '🛡️',
            'Accessoire' => '✨',
            default => '📦'
        };
    }

    public function render()
    {
        return view('livewire.pages.items-catalog', [
            'items' => $this->getFilteredItems(),
            'types' => $this->getTypes(),
            'rarities' => $this->getRarities(),
        ]);
    }
}
