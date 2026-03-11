<?php

use App\Livewire\Pages\ItemsCatalog;
use App\Models\Item;
use App\Models\User;

describe('Items Catalog', function () {
    describe('Catalog Access', function () {
        it('guests cannot access the items catalog', function () {
            $response = $this->get('/catalog');

            $response->assertRedirectToRoute('login');
        });

        it('authenticated users can access the items catalog', function () {
            $user = User::factory()->create();

            $response = $this->actingAs($user)->get('/catalog');

            $response->assertOk();
        });

        it('catalog page displays correct title', function () {
            $user = User::factory()->create();

            $response = $this->actingAs($user)->get('/catalog');

            $response->assertSeeText('Items Catalog');
        });
    });

    describe('Items Display', function () {
        it('catalog displays all available items', function () {
            $user = User::factory()->create();
            $items = Item::factory()->count(5)->create();

            $response = $this->actingAs($user)->get('/catalog');

            foreach ($items as $item) {
                $response->assertSeeText($item->name);
            }
        });

        it('items are displayed with their type', function () {
            $user = User::factory()->create();
            $weapon = Item::factory()->create(['name' => 'Legendary Sword', 'type' => 'Wapen']);
            $armor = Item::factory()->create(['name' => 'Steel Armor', 'type' => 'Armor']);

            $response = $this->actingAs($user)->get('/catalog');

            $response->assertSeeText('Legendary Sword');
            $response->assertSeeText('Steel Armor');
        });

        it('items are displayed with their rarity badge', function () {
            $user = User::factory()->create();
            $rare = Item::factory()->create(['name' => 'Rare Item', 'rarity' => 'Zeldzaam']);

            $response = $this->actingAs($user)->get('/catalog');

            $response->assertSeeText('Rare Item');
            $response->assertSeeText('Zeldzaam');
        });

        it('items display their rarity correctly', function () {
            $user = User::factory()->create();
            Item::factory()->create(['rarity' => 'Algemeen']);
            Item::factory()->create(['rarity' => 'Zeldzaam']);
            Item::factory()->create(['rarity' => 'Episch']);
            Item::factory()->create(['rarity' => 'Legendarisch']);

            $response = $this->actingAs($user)->get('/catalog');

            $response->assertSeeText('Algemeen');
            $response->assertSeeText('Zeldzaam');
            $response->assertSeeText('Episch');
            $response->assertSeeText('Legendarisch');
        });

        it('items display their stats when available', function () {
            $user = User::factory()->create();
            Item::factory()->create([
                'name' => 'Powerful Weapon',
                'power' => 50,
                'speed' => 30,
                'durability' => 100,
            ]);

            $response = $this->actingAs($user)->get('/catalog');

            $response->assertSeeText('Powerful Weapon');
            $response->assertSeeText('50'); // power
            $response->assertSeeText('30'); // speed
            $response->assertSeeText('100'); // durability
        });

        it('items display description when available', function () {
            $user = User::factory()->create();
            Item::factory()->create([
                'name' => 'Mystic Ring',
                'description' => 'A powerful ring that grants wisdom',
            ]);

            $response = $this->actingAs($user)->get('/catalog');

            $response->assertSeeText('A powerful ring that grants wisdom');
        });

        it('items display magic property when available', function () {
            $user = User::factory()->create();
            Item::factory()->create([
                'name' => 'Enchanted Amulet',
                'magic_property' => 'Fire Resistance',
            ]);

            $response = $this->actingAs($user)->get('/catalog');

            $response->assertSeeText('Fire Resistance');
        });

        it('items display required level', function () {
            $user = User::factory()->create();
            Item::factory()->create([
                'name' => 'Advanced Weapon',
                'required_level' => 30,
            ]);

            $response = $this->actingAs($user)->get('/catalog');

            $response->assertSeeText('Advanced Weapon');
            $response->assertSeeText('30');
        });
    });

    describe('Item Filtering', function () {
        it('can filter items by type', function () {
            $user = User::factory()->create();
            $weapon = Item::factory()->create(['name' => 'Iron Sword', 'type' => 'Wapen']);
            $armor = Item::factory()->create(['name' => 'Leather Armor', 'type' => 'Armor']);

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->set('selectedType', 'Wapen')
                ->assertSeeText('Iron Sword')
                ->assertDontSeeText('Leather Armor');
        });

        it('can filter items by rarity', function () {
            $user = User::factory()->create();
            $common = Item::factory()->create(['name' => 'Common Sword', 'rarity' => 'Algemeen']);
            $rare = Item::factory()->create(['name' => 'Rare Sword', 'rarity' => 'Zeldzaam']);

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->set('selectedRarity', 'Zeldzaam')
                ->assertSeeText('Rare Sword')
                ->assertDontSeeText('Common Sword');
        });

        it('can search for items by name', function () {
            $user = User::factory()->create();
            Item::factory()->create(['name' => 'Dragon Slayer Sword']);
            Item::factory()->create(['name' => 'Iron Helmet']);

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->set('search', 'Dragon')
                ->assertSeeText('Dragon Slayer Sword')
                ->assertDontSeeText('Iron Helmet');
        });

        it('can search for items by description', function () {
            $user = User::factory()->create();
            Item::factory()->create([
                'name' => 'Ancient Relic',
                'description' => 'A powerful artifact with ancient magic',
            ]);
            Item::factory()->create([
                'name' => 'Common Dagger',
                'description' => 'Simple iron dagger',
            ]);

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->set('search', 'ancient')
                ->assertSeeText('Ancient Relic')
                ->assertDontSeeText('Common Dagger');
        });

        it('can combine multiple filters', function () {
            $user = User::factory()->create();
            Item::factory()->create([
                'name' => 'Legendary Sword',
                'type' => 'Wapen',
                'rarity' => 'Legendarisch',
            ]);
            Item::factory()->create([
                'name' => 'Common Sword',
                'type' => 'Wapen',
                'rarity' => 'Algemeen',
            ]);

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->set('selectedType', 'Wapen')
                ->set('selectedRarity', 'Legendarisch')
                ->assertSeeText('Legendary Sword')
                ->assertDontSeeText('Common Sword');
        });

        it('can reset filters', function () {
            $user = User::factory()->create();
            $item1 = Item::factory()->create(['name' => 'Golden Sword', 'type' => 'Wapen']);
            $item2 = Item::factory()->create(['name' => 'Iron Gauntlets', 'type' => 'Armor']);

            $component = Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->set('selectedType', 'Wapen');

            // After filtering, only weapon items should show
            $component->assertSeeText('Golden Sword')
                ->assertDontSeeText('Iron Gauntlets');

            // Reset filters
            $component->call('resetFilters')
                ->assertSeeText('Golden Sword')
                ->assertSeeText('Iron Gauntlets');
        });
    });

    describe('Empty State', function () {
        it('displays message when no items match filters', function () {
            $user = User::factory()->create();
            Item::factory()->create(['name' => 'Sword', 'type' => 'Wapen']);

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->set('selectedType', 'Accessoire')
                ->assertSeeText('No items found');
        });

        it('displays empty state when no items exist in database', function () {
            $user = User::factory()->create();

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->assertSeeText('No items found');
        });
    });

    describe('Item Count Display', function () {
        it('displays correct count of items', function () {
            $user = User::factory()->create();
            Item::factory()->count(5)->create();

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->assertSeeText('Showing')
                ->assertSeeText('5');
        });

        it('updates count when filters are applied', function () {
            $user = User::factory()->create();
            Item::factory()->count(3)->create(['type' => 'Wapen']);
            Item::factory()->count(2)->create(['type' => 'Armor']);

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->assertSeeText('5')
                ->set('selectedType', 'Wapen')
                ->assertSeeText('3');
        });
    });

    describe('Item Categories', function () {
        it('displays all weapon items when filter is applied', function () {
            $user = User::factory()->create();
            Item::factory()->create(['name' => 'Iron Sword', 'type' => 'Wapen']);
            Item::factory()->create(['name' => 'Steel Axe', 'type' => 'Wapen']);
            Item::factory()->create(['name' => 'Leather Armor', 'type' => 'Armor']);

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->set('selectedType', 'Wapen')
                ->assertSeeText('Iron Sword')
                ->assertSeeText('Steel Axe')
                ->assertDontSeeText('Leather Armor');
        });

        it('displays all armor items when filter is applied', function () {
            $user = User::factory()->create();
            Item::factory()->create(['name' => 'Steel Armor', 'type' => 'Armor']);
            Item::factory()->create(['name' => 'Iron Helmet', 'type' => 'Armor']);
            Item::factory()->create(['name' => 'Iron Sword', 'type' => 'Wapen']);

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->set('selectedType', 'Armor')
                ->assertSeeText('Steel Armor')
                ->assertSeeText('Iron Helmet')
                ->assertDontSeeText('Iron Sword');
        });

        it('displays all accessory items when filter is applied', function () {
            $user = User::factory()->create();
            Item::factory()->create(['name' => 'Mystic Ring', 'type' => 'Accessoire']);
            Item::factory()->create(['name' => 'Golden Necklace', 'type' => 'Accessoire']);
            Item::factory()->create(['name' => 'Iron Sword', 'type' => 'Wapen']);

            Livewire::actingAs($user)
                ->test(ItemsCatalog::class)
                ->set('selectedType', 'Accessoire')
                ->assertSeeText('Mystic Ring')
                ->assertSeeText('Golden Necklace')
                ->assertDontSeeText('Iron Sword');
        });
    });
});
