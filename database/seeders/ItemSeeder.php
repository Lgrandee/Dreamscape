<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Weapons
        Item::create([
            'name' => 'Iron Sword',
            'description' => 'A basic iron sword, suitable for beginners',
            'type' => 'Wapen',
            'rarity' => 'Algemeen',
            'power' => 12,
            'speed' => 8,
            'durability' => 50,
            'magic_property' => null,
            'required_level' => 1,
        ]);

        Item::create([
            'name' => 'Enchanted Longsword',
            'description' => 'A finely crafted longsword with mystical properties',
            'type' => 'Wapen',
            'rarity' => 'Zeldzaam',
            'power' => 25,
            'speed' => 15,
            'durability' => 80,
            'magic_property' => 'Lightning Damage',
            'required_level' => 10,
        ]);

        Item::create([
            'name' => 'Dragon Slayer',
            'description' => 'A legendary blade forged to slay dragons',
            'type' => 'Wapen',
            'rarity' => 'Legendarisch',
            'power' => 60,
            'speed' => 20,
            'durability' => 150,
            'magic_property' => 'Dragon Bane',
            'required_level' => 40,
        ]);

        Item::create([
            'name' => 'Dagger',
            'description' => 'A quick and deadly dagger',
            'type' => 'Wapen',
            'rarity' => 'Algemeen',
            'power' => 8,
            'speed' => 20,
            'durability' => 30,
            'magic_property' => null,
            'required_level' => 1,
        ]);

        Item::create([
            'name' => 'Crossbow of Precision',
            'description' => 'An accurate ranged weapon',
            'type' => 'Wapen',
            'rarity' => 'Zeldzaam',
            'power' => 22,
            'speed' => 18,
            'durability' => 60,
            'magic_property' => 'Piercing Shot',
            'required_level' => 15,
        ]);

        // Armor
        Item::create([
            'name' => 'Leather Armor',
            'description' => 'Basic leather protection for beginners',
            'type' => 'Armor',
            'rarity' => 'Algemeen',
            'power' => 0,
            'speed' => 5,
            'durability' => 40,
            'magic_property' => null,
            'required_level' => 1,
        ]);

        Item::create([
            'name' => 'Steel Breastplate',
            'description' => 'Heavy steel armor for maximum protection',
            'type' => 'Armor',
            'rarity' => 'Zeldzaam',
            'power' => 0,
            'speed' => 0,
            'durability' => 120,
            'magic_property' => 'Fortitude',
            'required_level' => 15,
        ]);

        Item::create([
            'name' => 'Dragon Scale Armor',
            'description' => 'Crafted from the scales of a defeated dragon',
            'type' => 'Armor',
            'rarity' => 'Legendarisch',
            'power' => 5,
            'speed' => 8,
            'durability' => 200,
            'magic_property' => 'Dragon Resistance',
            'required_level' => 45,
        ]);

        Item::create([
            'name' => 'Iron Helmet',
            'description' => 'Standard iron helmet for head protection',
            'type' => 'Armor',
            'rarity' => 'Algemeen',
            'power' => 0,
            'speed' => 2,
            'durability' => 35,
            'magic_property' => null,
            'required_level' => 1,
        ]);

        Item::create([
            'name' => 'Mithril Gauntlets',
            'description' => 'Enchanted gauntlets made from mithril',
            'type' => 'Armor',
            'rarity' => 'Episch',
            'power' => 8,
            'speed' => 3,
            'durability' => 110,
            'magic_property' => 'Strength Boost',
            'required_level' => 25,
        ]);

        // Accessories
        Item::create([
            'name' => 'Mystic Ring',
            'description' => 'A ring imbued with magical energy',
            'type' => 'Accessoire',
            'rarity' => 'Zeldzaam',
            'power' => 5,
            'speed' => 3,
            'durability' => 60,
            'magic_property' => 'Magic Amplification',
            'required_level' => 10,
        ]);

        Item::create([
            'name' => 'Amulet of Wisdom',
            'description' => 'Grants increased wisdom to the wearer',
            'type' => 'Accessoire',
            'rarity' => 'Zeldzaam',
            'power' => 0,
            'speed' => 0,
            'durability' => 50,
            'magic_property' => 'Wisdom +5',
            'required_level' => 8,
        ]);

        Item::create([
            'name' => 'Golden Necklace',
            'description' => 'A beautiful golden necklace with a sapphire',
            'type' => 'Accessoire',
            'rarity' => 'Algemeen',
            'power' => 2,
            'speed' => 0,
            'durability' => 40,
            'magic_property' => null,
            'required_level' => 1,
        ]);

        Item::create([
            'name' => 'Crown of the Kings',
            'description' => 'A legendary crown worn by ancient monarchs',
            'type' => 'Accessoire',
            'rarity' => 'Legendarisch',
            'power' => 15,
            'speed' => 10,
            'durability' => 180,
            'magic_property' => 'Royal Presence',
            'required_level' => 50,
        ]);

        Item::create([
            'name' => 'Boots of Speed',
            'description' => 'Enchanted boots that increase your movement speed',
            'type' => 'Accessoire',
            'rarity' => 'Episch',
            'power' => 0,
            'speed' => 25,
            'durability' => 70,
            'magic_property' => 'Haste',
            'required_level' => 20,
        ]);
    }
}
